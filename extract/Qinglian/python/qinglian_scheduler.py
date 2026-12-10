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
from typing import Any, Dict, List, Optional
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

    def wait(self, source_id: int, interval: float) -> None:
        interval = max(0.0, float(interval))
        lock = self._lock_for(source_id)
        with lock:
            now = time.monotonic()
            last = self._last.get(source_id, 0.0)
            delay = interval - (now - last)
            if last > 0 and delay > 0:
                time.sleep(delay)
            self._last[source_id] = time.monotonic()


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
            self.window_hours: Optional[int] = window_arg if window_arg > 0 else None
        elif "window_hours" in config:
            raw = config.get("window_hours")
            self.window_hours = None if raw in (None, "", 0, "0") else max(1, min(168, int(raw)))
        elif str(config.get("mode", "incr")).lower() == "full":
            self.window_hours = None
        else:
            raw = int(config.get("hours", 24) or 0)
            self.window_hours = raw if raw > 0 else None
        self.max_items = max(1, min(20000, int(getattr(args, "max_items", 0) or config.get("max_items", 500))))
        if self.window_hours is not None:
            self.max_items = 0
        self.batch_size = max(10, min(50, int(getattr(args, "batch_size", 0) or config.get("batch_size", 20))))
        self.batch_interval = max(0.0, min(5.0, float(getattr(args, "batch_interval", 0.0) or config.get("batch_interval", 1))))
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
            raise ValueError(f"资源站地址不是 http/https：{base}")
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
        interval = float(task.source.get("request_interval", task.source.get("interval_seconds", self.default_interval)) or self.default_interval)
        interval = max(1.0, min(10.0, interval))
        self.limiter.wait(task.source_id, interval)
        url = self.provide_url(task.source, task.remote_type_id, task.page)
        last_error: Optional[Exception] = None
        for attempt in range(1, 3):
            try:
                response = self.session().get(url, timeout=self.timeout)
                if response.status_code >= 400:
                    raise requests.HTTPError(f"HTTP {response.status_code}")
                encoding = (response.encoding or "").lower()
                if encoding in ("", "iso-8859-1", "ascii"):
                    response.encoding = response.apparent_encoding or "utf-8"
                if not response.text or not response.text.strip():
                    raise ValueError("响应为空")
                return response
            except Exception as exc:  # noqa: BLE001 - 网络异常统一重试
                last_error = exc
                if attempt < 2:
                    time.sleep(1.0)
        raise RuntimeError(f"抓取失败：{last_error}")

    def post(self, task: Task, payload: str) -> Dict[str, Any]:
        if not self.ingest_url:
            raise ValueError("config.ingest_url 为空")
        token = str(task.source.get("ingest_token", "")).strip()
        if not token:
            raise ValueError("资源站 %s 缺少 ingest_token，请重新下载配置" % task.source_id)
        body = {
            "source_id": task.source_id,
            "remote_type_id": task.remote_type_id,
            "page": task.page,
            "format": "auto",
            "h": self.window_hours or 0,
            "window_hours": "" if self.window_hours is None else self.window_hours,
            "max_items": self.max_items if self.window_hours is None else 0,
            "batch_size": self.batch_size,
            "payload": payload,
        }
        headers = {
            "Content-Type": "application/json; charset=utf-8",
            "X-Qinglian-Token": token,
        }
        response = self.session().post(self.ingest_url, json=body, headers=headers, timeout=max(10.0, self.timeout + 5))
        try:
            data = response.json()
        except ValueError as exc:
            raise RuntimeError(f"入库接口返回非 JSON：HTTP {response.status_code}") from exc
        if response.status_code != 200 or int(data.get("code", 0)) != 1:
            raise RuntimeError(f"入库失败：HTTP {response.status_code} {data.get('msg', '')}")
        return data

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
                        errors.append(result.get("error", ""))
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
        processed = 0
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
                data = self.post(task, payload)
                stats = data.get("data", {})
                pages += 1
                fetched = int(stats.get("fetched", 0) or 0)
                page_processed = int(stats.get("processed", fetched) or 0)
                inserted += int(stats.get("inserted", 0) or 0)
                skipped += int(stats.get("skipped", 0) or 0)
                failed += int(stats.get("failed", 0) or 0)
                processed += page_processed

                LOG.info(
                    "%s 分类 %s 第 %s 页入库：抓取 %s，新增 %s，跳过 %s，失败 %s（累计 %s）",
                    task.source_name, task.remote_type_name or task.remote_type_id, task.page,
                    fetched, stats.get("inserted", 0), stats.get("skipped", 0),
                    stats.get("failed", 0), processed,
                )

                skipped_page = int(stats.get("skipped", 0) or 0)
                if fetched == 0:
                    stop_reason = "empty_response"
                    break
                if skipped_page == fetched and fetched < self.batch_size:
                    stop_reason = "all_duplicate"
                    break
                if self.max_items > 0 and processed >= self.max_items:
                    stop_reason = "max_items_reached"
                    break
                if page_processed == 0:
                    stop_reason = "empty_response"
                    break

                if self.batch_interval > 0:
                    time.sleep(self.batch_interval)
                task.page += 1
            else:
                stop_reason = "page_limit"

            return {
                "ok": True,
                "task": task.key,
                "pages": pages,
                "processed": processed,
                "inserted": inserted,
                "skipped": skipped,
                "failed": failed,
                "stop_reason": stop_reason,
            }
        except Exception as exc:  # noqa: BLE001
            return {"ok": False, "task": task.key, "error": str(exc), "pages": pages}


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
    parser.add_argument("--window-hours", type=int, default=-1, help="更新窗口小时；0 表示不按时间过滤（必须配 max-items）")
    parser.add_argument("--max-items", type=int, default=0, help="不按时间过滤时的最大采集条数，默认读配置或 500")
    parser.add_argument("--batch-size", type=int, default=0, help="单批处理条数 10-50，默认读配置或 20")
    parser.add_argument("--batch-interval", type=float, default=0, help="批次间隔秒 0-5，默认读配置或 1")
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
