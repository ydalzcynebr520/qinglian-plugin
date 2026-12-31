#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Qinglian Python 调度器（可选组件）。

职责边界：
  - 只负责定时/并发抓取资源站 Provide 接口的原始响应；
  - 不连接 MySQL、不解析字段、不映射、不入库；
  - 原始 JSON/XML 文本通过 HTTP POST 回 PHP 入库接口，由 PHP 统一处理。

用法：
  python3 qinglian_scheduler.py --config config.json --once --dry-run
  python3 qinglian_scheduler.py --config config.json --once
  python3 qinglian_scheduler.py --config config.json --loop --sleep 600

依赖：requests（pip install requests）
"""

import argparse
import json
import logging
import sys
import threading
import time
from concurrent.futures import ThreadPoolExecutor, as_completed
from contextlib import contextmanager
from typing import Any, Dict, Iterator, List, Optional
from urllib.parse import urlencode, urlparse

try:
    import requests
except ImportError:  # pragma: no cover - 运行环境提示
    print("缺少 requests：请先执行 pip install requests", file=sys.stderr)
    sys.exit(2)


LOG = logging.getLogger("qinglian")


class Task:
    """一个“资源站 + 远端分类”的抓取任务；页码在自然终止循环内部递增。"""

    def __init__(self, source: Dict[str, Any], remote_type_id: str, remote_type_name: str) -> None:
        self.source = source
        self.remote_type_id = remote_type_id
        self.remote_type_name = remote_type_name
        self.page = 1
        self.processed = 0

    @property
    def source_id(self) -> int:
        return int(self.source.get("id", 0))

    @property
    def source_name(self) -> str:
        return str(self.source.get("name", "")) or "source#%s" % self.source_id

    @property
    def key(self) -> str:
        return "%s:%s" % (self.source_id, self.remote_type_id)


class SourceRateLimiter:
    """按资源站串行限速，避免同一站点被并发打爆。"""

    def __init__(self) -> None:
        self._locks: Dict[int, threading.Lock] = {}
        self._last: Dict[int, float] = {}
        self._guard = threading.Lock()

    def _lock_for(self, source_id: int) -> threading.Lock:
        with self._guard:
            if source_id not in self._locks:
                self._locks[source_id] = threading.Lock()
            return self._locks[source_id]

    @contextmanager
    def request(self, source_id: int, interval: float) -> Iterator[None]:
        """按两次请求的开始时间限速，直到本次 GET 完成才释放单站锁。"""
        with self._lock_for(source_id):
            last = self._last.get(source_id)
            if last is not None:
                delay = interval - (time.monotonic() - last)
                if delay > 0:
                    time.sleep(delay)
            self._last[source_id] = time.monotonic()
            yield


class Scheduler:
    def __init__(self, config: Dict[str, Any], args: argparse.Namespace) -> None:
        self.config = config
        self.args = args
        self.ingest_url = str(config.get("ingest_url", "")).strip()
        self.token = ""  # 兼容旧配置的只读属性；实际令牌按资源站读取
        self.timeout = float(args.timeout or config.get("request_timeout", 10))
        self.timeout = max(3.0, min(30.0, self.timeout))
        self.default_interval = float(args.interval or config.get("request_interval", config.get("default_interval", 2)))
        self.default_interval = max(1.0, min(10.0, self.default_interval))
        window_arg = int(getattr(args, "window_hours", -1))
        if window_arg >= 0:
            self.window_hours: Optional[int] = min(168, window_arg) if window_arg > 0 else None
        elif "window_hours" in config:
            raw = config.get("window_hours")
            self.window_hours = None if raw in (None, "", 0, "0") else max(1, min(168, int(raw)))
        elif str(config.get("mode", "incr")).lower() == "full":
            self.window_hours = None
        else:
            raw = int(config.get("hours", 24) or 0)
            self.window_hours = min(168, raw) if raw > 0 else None
        self.max_items = max(1, min(20000, int(getattr(args, "max_items", 0) or config.get("max_items", 500))))
        if self.window_hours is not None:
            self.max_items = 0
        self.batch_size = max(10, min(50, int(getattr(args, "batch_size", 0) or config.get("batch_size", 20))))
        batch_interval = getattr(args, "batch_interval", None)
        if batch_interval is None:
            batch_interval = config.get("batch_interval", 1)
        self.batch_interval = max(0.0, min(5.0, float(batch_interval)))
        self.limiter = SourceRateLimiter()
        self._session_local = threading.local()

    def session(self) -> requests.Session:
        if not hasattr(self._session_local, "session"):
            session = requests.Session()
            session.headers.update({
                "User-Agent": "Qinglian-Scheduler/1.0 (+MacCMS V10)",
                "Accept": "application/json, application/xml, text/xml, */*",
            })
            self._session_local.session = session
        return self._session_local.session

    def build_tasks(self) -> List[Task]:
        sources = self.config.get("sources", [])
        if not isinstance(sources, list):
            raise ValueError("config.sources 必须是数组")
        only_source = self.args.source
        only_type = self.args.type
        tasks: List[Task] = []
        for source in sources:
            if not isinstance(source, dict):
                continue
            try:
                source_id = int(source.get("id", 0))
            except (TypeError, ValueError):
                continue
            if source_id <= 0:
                continue
            if only_source and only_source not in ("all", str(source_id)):
                continue
            remote_types = source.get("remote_types", [])
            if not isinstance(remote_types, list):
                continue
            for remote in remote_types:
                if not isinstance(remote, dict):
                    continue
                remote_type_id = str(remote.get("remote_type_id", "")).strip()
                if not remote_type_id:
                    continue
                if only_type and only_type != remote_type_id:
                    continue
                remote_type_name = str(remote.get("remote_type_name", ""))
                tasks.append(Task(source, remote_type_id, remote_type_name))
        return tasks

    def provide_url(self, source: Dict[str, Any], remote_type_id: str, page: int) -> str:
        # 1.5.0：优先使用资源站的主链接字段；PHP 后台负责主备降级与鉴权。
        # Python 可选调度器只读取主链接，不在此处保存/回传 auth_key。
        base = str(source.get("primary_url") or source.get("api_base", "")).strip().rstrip("/")
        if not base:
            raise ValueError("资源站 primary_url/api_base 为空")
        parsed = urlparse(base)
        if parsed.scheme not in ("http", "https") or not parsed.netloc:
            raise ValueError("资源站地址必须是完整的 http/https 地址")
        if "/api.php/provide/vod" not in base:
            base = base + "/api.php/provide/vod/"
        query: Dict[str, Any] = {
            "ac": "videolist",
            "t": remote_type_id,
            "pg": page,
        }
        if self.window_hours is not None:
            query["h"] = self.window_hours
        fmt = str(source.get("primary_format", "")).lower()
        if fmt not in ("json", "xml"):
            fmt = "xml" if int(source.get("xml_enabled", 0) or 0) == 1 else "auto"
        if fmt == "xml":
            query["at"] = "xml"
        separator = "&" if "?" in base else "?"
        return base + separator + urlencode(query)

    def fetch(self, task: Task) -> requests.Response:
        source_interval = task.source.get("request_interval", task.source.get("interval_seconds"))
        interval = float(self.args.interval or source_interval or self.default_interval)
        interval = max(1.0, min(10.0, interval))
        url = self.provide_url(task.source, task.remote_type_id, task.page)
        for attempt in (1, 2):
            try:
                with self.limiter.request(task.source_id, interval):
                    response = self.session().get(url, timeout=self.timeout)
            except requests.exceptions.SSLError as exc:
                raise RuntimeError("抓取失败：TLS 连接错误") from exc
            except (requests.Timeout, requests.ConnectionError, requests.exceptions.ChunkedEncodingError) as exc:
                reason = type(exc).__name__
            else:
                if response.status_code in (408, 429, 500, 502, 503, 504):
                    reason = f"HTTP {response.status_code}"
                elif not 200 <= response.status_code < 300:
                    raise RuntimeError(f"抓取失败：HTTP {response.status_code}")
                else:
                    if (response.encoding or "").lower() in ("", "iso-8859-1", "ascii"):
                        response.encoding = response.apparent_encoding or "utf-8"
                    if response.text.strip():
                        return response
                    reason = "响应为空"
            if attempt == 1:
                LOG.warning("任务 %s 第 %s 页抓取失败（%s），将重试一次", task.key, task.page, reason)
                time.sleep(1.0)
        raise RuntimeError(f"抓取失败：{reason}")

    def post(self, task: Task, payload: str) -> Dict[str, Any]:
        if not self.ingest_url:
            raise ValueError("config.ingest_url 为空")
        token = str(task.source.get("ingest_token", "")).strip()
        if not token:
            raise ValueError("资源站 %s 缺少 ingest_token，请重新下载配置" % task.source_id)
        # PHP 按单次 POST 计数。全量任务每页只允许处理该分类的剩余额度。
        remaining = self.max_items - task.processed if self.max_items else 0
        if self.max_items and remaining <= 0:
            raise ValueError("已达最大采集条数")
        body = {
            "source_id": task.source_id,
            "remote_type_id": task.remote_type_id,
            "page": task.page,
            "format": "auto",
            "h": self.window_hours or 0,
            "window_hours": "" if self.window_hours is None else self.window_hours,
            "max_items": remaining,
            "batch_size": self.batch_size,
            "payload": payload,
        }
        headers = {
            "Content-Type": "application/json; charset=utf-8",
            "X-Qinglian-Token": token,
        }
        try:
            response = self.session().post(self.ingest_url, json=body, headers=headers, timeout=max(10.0, self.timeout + 5))
        except requests.RequestException as exc:
            # PHP 可能已经写入，不能把响应超时当作未执行而重放。
            raise RuntimeError(f"入库请求失败（{type(exc).__name__}），请核对入库记录") from exc
        try:
            data = response.json()
        except ValueError as exc:
            raise RuntimeError(f"入库接口返回非 JSON：HTTP {response.status_code}") from exc
        if not isinstance(data, dict):
            raise RuntimeError("入库接口未返回 JSON 对象")
        if response.status_code != 200 or str(data.get("code")) != "1":
            raise RuntimeError(f"入库失败：HTTP {response.status_code} {data.get('msg', '')}")
        return data

    def _page_counts(self, task: Task, data: Dict[str, Any]) -> Dict[str, int]:
        """兼容旧接口的数字字符串和缺省 processed，避免把异常回执当成空页。"""
        stats = data.get("data")
        if not isinstance(stats, dict) or "fetched" not in stats:
            raise RuntimeError("入库接口缺少本页统计")
        counts: Dict[str, int] = {}
        for key in ("fetched", "processed", "inserted", "updated", "skipped", "failed"):
            value = stats.get(key, stats["fetched"] if key == "processed" else 0)
            if not str(value).isdecimal():
                raise RuntimeError(f"入库统计 {key} 必须是非负整数")
            counts[key] = int(value)
        processed = counts["processed"]
        counted = sum(counts[key] for key in ("inserted", "updated", "skipped", "failed"))
        if counted > processed or processed > counts["fetched"] or (counts["fetched"] and not processed):
            raise RuntimeError("入库统计与抓取条数不符")
        if self.max_items and task.processed + processed > self.max_items:
            raise RuntimeError("入库统计与抓取条数或本页限额不符")
        return counts

    def run_once(self) -> Dict[str, Any]:
        tasks = self.build_tasks()
        if not tasks:
            return {"tasks": 0, "ok": 0, "failed": 0, "dry_run": bool(self.args.dry_run), "errors": []}
        threads = int(self.args.threads or self.config.get("threads", 2))
        # 2 核 2G 的默认上限就是 2；再高只会让 PHP 入库和 MySQL 排队。
        threads = max(1, min(2, threads))
        started = time.monotonic()
        ok = 0
        failed = 0
        errors: List[str] = []
        LOG.info("开始抓取：%s 个任务，线程 %s，窗口 %s，批次 %s 条", len(tasks), threads, self.window_hours if self.window_hours is not None else "不限", self.batch_size)

        with ThreadPoolExecutor(max_workers=threads, thread_name_prefix="qinglian") as pool:
            futures = {pool.submit(self._run_task, task): task for task in tasks}
            for future in as_completed(futures):
                task = futures[future]
                try:
                    result = future.result()
                    if result.get("ok"):
                        ok += 1
                    else:
                        failed += 1
                        error = f"{task.key}: {result['error']}"
                        errors.append(error)
                        LOG.error("任务失败 %s", error)
                except Exception as exc:  # noqa: BLE001
                    failed += 1
                    errors.append(f"{task.key}: {exc}")
                    LOG.error("任务失败 %s：%s", task.key, exc)

        elapsed = round(time.monotonic() - started, 2)
        LOG.info("本轮结束：成功 %s，失败 %s，耗时 %ss", ok, failed, elapsed)
        return {
            "tasks": len(tasks),
            "ok": ok,
            "failed": failed,
            "dry_run": bool(self.args.dry_run),
            "errors": errors[:20],
            "elapsed_seconds": elapsed,
        }

    def _run_task(self, task: Task) -> Dict[str, Any]:
        inserted = 0
        skipped = 0
        failed = 0
        pages = 0
        stop_reason = "completed"
        try:
            while task.page <= 200:
                response = self.fetch(task)
                payload = response.text
                if len(payload.encode("utf-8")) > 8 * 1024 * 1024:
                    raise ValueError("响应超过 8MB，PHP 入库接口会拒绝")
                if self.args.dry_run:
                    LOG.info(
                        "[dry-run] %s 分类 %s（%s）第 %s 页：HTTP %s，%s 字节",
                        task.source_name, task.remote_type_name or "-", task.remote_type_id,
                        task.page, response.status_code, len(payload),
                    )
                    return {"ok": True, "task": task.key, "bytes": len(payload), "pages": 1, "stop_reason": "dry_run"}
                stats = self._page_counts(task, self.post(task, payload))
                pages += 1
                fetched = stats["fetched"]
                inserted += stats["inserted"]
                skipped += stats["skipped"]
                failed += stats["failed"]
                task.processed += stats["processed"]

                LOG.info(
                    "%s 分类 %s 第 %s 页入库：抓取 %s，新增 %s，跳过 %s，失败 %s（累计 %s）",
                    task.source_name, task.remote_type_name or task.remote_type_id, task.page,
                    fetched, stats["inserted"], stats["skipped"], stats["failed"], task.processed,
                )

                if fetched == 0:
                    stop_reason = "empty_response"
                    break
                if stats["skipped"] == fetched and fetched < self.batch_size:
                    stop_reason = "all_duplicate"
                    break
                if self.max_items > 0 and task.processed >= self.max_items:
                    stop_reason = "max_items_reached"
                    break
                if self.batch_interval > 0:
                    time.sleep(self.batch_interval)
                task.page += 1
            else:
                stop_reason = "page_limit"

            result = {
                "ok": failed == 0,
                "task": task.key,
                "pages": pages,
                "processed": task.processed,
                "inserted": inserted,
                "skipped": skipped,
                "failed": failed,
                "stop_reason": stop_reason,
            }
            if failed:
                result["error"] = f"共 {failed} 条入库失败，请查看插件运行记录"
            return result
        except Exception as exc:  # noqa: BLE001
            message = type(exc).__name__ if isinstance(exc, requests.RequestException) else str(exc)
            return {"ok": False, "task": task.key, "error": f"第 {task.page} 页：{message}", "pages": pages}


def load_config(path: str) -> Dict[str, Any]:
    with open(path, "r", encoding="utf-8") as fh:
        data = json.load(fh)
    if not isinstance(data, dict):
        raise ValueError("配置文件必须是 JSON 对象")
    return data


def configure_logging(verbose: bool, logfile: Optional[str]) -> None:
    handlers: List[logging.Handler] = [logging.StreamHandler(sys.stdout)]
    if logfile:
        handlers.append(logging.FileHandler(logfile, encoding="utf-8"))
    logging.basicConfig(
        level=logging.DEBUG if verbose else logging.INFO,
        format="%(asctime)s %(levelname)s %(message)s",
        datefmt="%Y-%m-%d %H:%M:%S",
        handlers=handlers,
    )


def parse_args(argv: Optional[List[str]] = None) -> argparse.Namespace:
    parser = argparse.ArgumentParser(description="Qinglian 采集调度器（只抓取 + POST，不入库）")
    parser.add_argument("--config", default="config.json", help="后台下载的配置 JSON")
    parser.add_argument("--once", action="store_true", help="执行一轮后退出（默认）")
    parser.add_argument("--loop", action="store_true", help="循环执行")
    parser.add_argument("--sleep", type=int, default=600, help="循环间隔秒数，默认 600")
    parser.add_argument("--dry-run", action="store_true", help="只抓取并打印，不 POST 入库")
    parser.add_argument("--threads", type=int, default=0, help="并发线程 1-2，默认读配置或 2")
    parser.add_argument("--interval", type=float, default=0, help="单站请求间隔秒，默认读配置或 2")
    parser.add_argument("--window-hours", type=int, default=-1, help="更新窗口 1-168 小时，0 表示不按时间过滤")
    parser.add_argument("--max-items", type=int, default=0, help="不限时间时每个资源站各分类的处理上限，默认读配置或 500")
    parser.add_argument("--batch-size", type=int, default=0, help="单批处理条数 10-50，默认读配置或 20")
    parser.add_argument("--batch-interval", type=float, default=None, help="批次间隔秒 0-5，默认读配置或 1")
    parser.add_argument("--source", default="", help="只跑某个资源站 ID")
    parser.add_argument("--type", default="", help="只跑某个远端分类 ID")
    parser.add_argument("--timeout", type=float, default=0, help="单请求超时秒，默认读配置或 10")
    parser.add_argument("--log", default="", help="同时写日志文件")
    parser.add_argument("--verbose", action="store_true", help="输出调试日志")
    return parser.parse_args(argv)


def main(argv: Optional[List[str]] = None) -> int:
    args = parse_args(argv)
    configure_logging(args.verbose, args.log or None)
    try:
        config = load_config(args.config)
    except Exception as exc:  # noqa: BLE001
        LOG.error("读取配置失败：%s", exc)
        return 2

    scheduler = Scheduler(config, args)
    if not args.dry_run and not scheduler.ingest_url:
        LOG.error("config.ingest_url 为空")
        return 2
    if not args.dry_run:
        missing = [
            str(source.get("id", "?"))
            for source in config.get("sources", [])
            if isinstance(source, dict) and not str(source.get("ingest_token", "")).strip()
        ]
        if missing:
            LOG.error("以下资源站缺少 ingest_token，请重新下载配置：%s", ", ".join(missing))
            return 2

    try:
        if args.loop:
            LOG.info("循环模式：每 %s 秒执行一轮，Ctrl+C 退出", max(60, args.sleep))
            while True:
                result = scheduler.run_once()
                LOG.info("本轮结果：%s", json.dumps(result, ensure_ascii=False))
                time.sleep(max(60, int(args.sleep)))
        else:
            result = scheduler.run_once()
            print(json.dumps(result, ensure_ascii=False, indent=2))
            return 0 if result["failed"] == 0 else 1
    except KeyboardInterrupt:
        LOG.info("收到中断，退出")
        return 130


if __name__ == "__main__":
    raise SystemExit(main())
