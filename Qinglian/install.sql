-- Qinglian 1.0.0 数据表结构
-- 目标：MySQL 5.7 严格模式（STRICT_TRANS_TABLES）下可直接建表、直接写入。
-- 规则：除 AUTO_INCREMENT 主键外，每个字段必须有 DEFAULT 或允许 NULL；
--       TEXT/MEDIUMTEXT 一律允许 NULL；字符集显式 utf8mb4 / utf8mb4_general_ci。
-- 前缀占位符：安装器会把 __PREFIX__ 替换为实际表前缀，不要写死 mac_。

-- 1. 资源站
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_source` (
  `id`                   int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name`                 varchar(80)      NOT NULL DEFAULT '' COMMENT '资源站名称',
  `api_base`             varchar(500)     NOT NULL DEFAULT '' COMMENT '主链接兼容字段（旧逻辑读取，等同 primary_url）',
  `primary_url`          varchar(255)     NOT NULL DEFAULT '' COMMENT '主链接基础地址',
  `backup_url`           varchar(255)     DEFAULT NULL COMMENT '备链接基础地址，NULL=未配置',
  `primary_format`       enum('json','xml','auto') NOT NULL DEFAULT 'auto' COMMENT '主链接返回格式',
  `backup_format`        enum('json','xml','auto') NOT NULL DEFAULT 'auto' COMMENT '备链接返回格式',
  `link_strategy`        enum('primary_only','fallback','round_robin') NOT NULL DEFAULT 'fallback' COMMENT '链接使用策略',
  `auth_type`            enum('none','key','sign','header') NOT NULL DEFAULT 'none' COMMENT '鉴权类型',
  `auth_key`             text             NULL COMMENT '密钥/签名/Token，后台默认脱敏',
  `auth_header_name`     varchar(64)      DEFAULT NULL COMMENT 'header 鉴权的请求头名称',
  `auth_help_url`        varchar(255)     DEFAULT NULL COMMENT '资源站获取密钥帮助页',
  `origin`               varchar(16)      NOT NULL DEFAULT 'custom' COMMENT 'custom=自定义 official=控制端下发',
  `is_custom`            tinyint(1)       GENERATED ALWAYS AS (CASE WHEN `origin` = 'custom' THEN 1 ELSE 0 END) STORED COMMENT '是否站长自定义资源站，SQL 筛选专用',
  `remote_id`            varchar(64)      NOT NULL DEFAULT '' COMMENT '控制端资源站标识',
  `force_enabled`        tinyint(1)       NOT NULL DEFAULT '0' COMMENT '控制端强制启用：1 时本地不可关闭',
  `recommend`            tinyint(1)       NOT NULL DEFAULT '0' COMMENT '控制端推荐位：1 时顶部推荐卡片展示',
  `ad_code`              text             NULL COMMENT '控制端为该资源站下发的专属广告',
  `availability`         varchar(16)      NOT NULL DEFAULT 'unknown' COMMENT '可用状态：active/need_auth/unreachable/unknown',
  `availability_note`    varchar(500)     NOT NULL DEFAULT '' COMMENT '给站长看的状态说明',
  `catalog_key`          varchar(64)      NOT NULL DEFAULT '' COMMENT '内置目录标识',
  `tags_json`            varchar(255)     NOT NULL DEFAULT '[]' COMMENT '资源站特色标签 JSON',
  `website`              varchar(255)     NOT NULL DEFAULT '' COMMENT '资源站官网',
  `chat_group`           varchar(255)     NOT NULL DEFAULT '' COMMENT '资源站交流群链接',
  `status`               tinyint(1)       NOT NULL DEFAULT '0' COMMENT '0停用 1启用',
  `sort`                 int(11)          NOT NULL DEFAULT '0' COMMENT '优先级，数字大的先采集',
  `interval_seconds`     smallint(5) unsigned NOT NULL DEFAULT '2' COMMENT '单站请求间隔（秒）',
  `xml_enabled`          tinyint(1)       NOT NULL DEFAULT '0' COMMENT '兼容字段：1=旧逻辑请求带 at=xml',
  `remark`               varchar(255)     NOT NULL DEFAULT '' COMMENT '备注/授权说明',
  `remote_types_json`    mediumtext       NULL COMMENT '最近一次探测的远端分类 JSON',
  `remote_players_json`  text             NULL COMMENT '最近一次探测的播放源标识 JSON',
  `last_verify_at`       int(10) unsigned NOT NULL DEFAULT '0',
  `last_verify_status`   varchar(16)      NOT NULL DEFAULT '' COMMENT 'ok/fail/pending',
  `last_verify_message`  varchar(500)     NOT NULL DEFAULT '',
  `created_at`           int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at`           int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`, `sort`),
  KEY `idx_availability` (`availability`),
  KEY `idx_is_custom` (`is_custom`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 资源站';


-- 2. 远端分类到本地 mac_type 的绑定
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_bind` (
  `id`               int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`        int(10) unsigned NOT NULL DEFAULT '0',
  `remote_type_id`   varchar(64)      NOT NULL DEFAULT '',
  `remote_type_name` varchar(120)     NOT NULL DEFAULT '',
  `local_type_id`    int(10) unsigned NOT NULL DEFAULT '0' COMMENT '本地 mac_type.type_id，0=未绑定',
  `match_level`      tinyint(1)       NOT NULL DEFAULT '0' COMMENT '0未匹配 1后缀精确 2同义词 3手动',
  `is_manual`        tinyint(1)       NOT NULL DEFAULT '0' COMMENT '1=管理员手动绑定，不自动覆盖',
  `created_at`       int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at`       int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_source_remote` (`source_id`, `remote_type_id`),
  KEY `idx_local` (`local_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 分类绑定';

-- 3. 采集运行记录（一次手动/定时/Python 入库任务一行）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_run` (
  `id`           int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`    int(10) unsigned NOT NULL DEFAULT '0',
  `trigger_type` varchar(16)      NOT NULL DEFAULT 'manual' COMMENT 'manual/cron/ingest',
  `mode`         varchar(8)       NOT NULL DEFAULT 'full' COMMENT 'full/incr',
  `status`       varchar(16)      NOT NULL DEFAULT 'running' COMMENT 'running/done/partial/failed/cancelled/circuit_broken',
  `stats_json`   mediumtext       NULL COMMENT '本次统计 JSON',
  `message`      varchar(500)     NOT NULL DEFAULT '',
  `operator`     varchar(64)      NOT NULL DEFAULT '',
  `ip`           varchar(45)      NOT NULL DEFAULT '',
  `started_at`   int(10) unsigned NOT NULL DEFAULT '0',
  `finished_at`  int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_source` (`source_id`),
  KEY `idx_started` (`started_at`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 采集运行记录';

-- 4. 采集日志（页面、条目、截断、播放器警告都写这里）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_log` (
  `id`             int(10) unsigned NOT NULL AUTO_INCREMENT,
  `run_id`         int(10) unsigned NOT NULL DEFAULT '0',
  `source_id`      int(10) unsigned NOT NULL DEFAULT '0',
  `remote_type_id` varchar(64)      NOT NULL DEFAULT '',
  `page`           int(10) unsigned NOT NULL DEFAULT '0',
  `level`          varchar(8)       NOT NULL DEFAULT 'info' COMMENT 'info/warn/error',
  `step`           varchar(32)      NOT NULL DEFAULT '' COMMENT 'fetch/parse/map/dedup/write/player/license/cron',
  `message`        varchar(1000)    NOT NULL DEFAULT '',
  `context_json`   text             NULL COMMENT '上下文，敏感字段已脱敏',
  `created_at`     int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_run` (`run_id`),
  KEY `idx_source` (`source_id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_level` (`level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 采集日志';

-- 5. 断点续采
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_checkpoint` (
  `id`              int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`       int(10) unsigned NOT NULL DEFAULT '0',
  `remote_type_id`  varchar(64)      NOT NULL DEFAULT '',
  `last_page`       int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最后成功采集的页码',
  `last_vod_time`   int(10) unsigned NOT NULL DEFAULT '0' COMMENT '该页最大 vod_time',
  `last_remote_id`  varchar(64)      NOT NULL DEFAULT '',
  `total_pages`     int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最近一次响应的总页数，0=未知',
  `updated_at`      int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_source_type` (`source_id`, `remote_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 断点续采';

-- 6. 失败页队列
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_fail` (
  `id`              int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`       int(10) unsigned NOT NULL DEFAULT '0',
  `remote_type_id`  varchar(64)      NOT NULL DEFAULT '',
  `page`            int(10) unsigned NOT NULL DEFAULT '0',
  `h`               smallint(5) unsigned NOT NULL DEFAULT '0' COMMENT '增量小时数，0=全量',
  `mode`            varchar(8)       NOT NULL DEFAULT 'incr' COMMENT 'full/incr',
  `reason`          varchar(500)     NOT NULL DEFAULT '',
  `retries`         smallint(5) unsigned NOT NULL DEFAULT '0',
  `status`          varchar(16)      NOT NULL DEFAULT 'pending' COMMENT 'pending/resolved',
  `last_attempt_at` int(10) unsigned NOT NULL DEFAULT '0',
  `created_at`      int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at`      int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_source` (`source_id`),
  KEY `idx_page` (`source_id`, `remote_type_id`, `page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 失败页队列';

-- 7. 远端条目到本地 vod_id 的台账（去重与增量更新）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_item` (
  `id`            int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`     int(10) unsigned NOT NULL DEFAULT '0',
  `remote_id`     varchar(64)      NOT NULL DEFAULT '',
  `vod_id`        int(10) unsigned NOT NULL DEFAULT '0',
  `vod_name`      varchar(255)     NOT NULL DEFAULT '',
  `vod_year`      varchar(10)      NOT NULL DEFAULT '',
  `content_hash`  char(32)         NOT NULL DEFAULT '' COMMENT '播放地址+正文+备注的 MD5，用于判断是否变化',
  `last_seen_at`  int(10) unsigned NOT NULL DEFAULT '0',
  `created_at`    int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at`    int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_source_remote` (`source_id`, `remote_id`),
  KEY `idx_vod` (`vod_id`),
  KEY `idx_name_year` (`vod_name`, `vod_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 入库台账';

-- 8. 设置键值表（插件自己的设置页写入这里，不覆盖 config.php）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_setting` (
  `skey`       varchar(64)      NOT NULL DEFAULT '',
  `svalue`     mediumtext       NULL,
  `updated_at` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 设置';

-- 11. 异步采集任务（页面只读进度，不执行 curl）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_task` (
  `id`                 bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`          int(10) unsigned NOT NULL DEFAULT '0',
  `trigger_type`       varchar(16)      NOT NULL DEFAULT 'manual' COMMENT 'manual/cron',
  `status`             varchar(16)      NOT NULL DEFAULT 'queued' COMMENT 'queued/dispatching/running/stopping/done/partial/failed/cancelled/circuit_broken',
  `mode`               varchar(8)       NOT NULL DEFAULT 'incr',
  `remote_ids_json`    mediumtext       NULL,
  `hours`              smallint(5) unsigned NOT NULL DEFAULT '24',
  `window_hours`       smallint(5) unsigned DEFAULT NULL COMMENT '更新窗口小时；NULL=不按时间过滤',
  `batch_size`         smallint(5) unsigned NOT NULL DEFAULT '20' COMMENT '单批处理条数',
  `max_items`          int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最大采集条数，0=不限',
  `request_interval`   smallint(5) unsigned NOT NULL DEFAULT '2' COMMENT '请求间隔秒',
  `batch_interval`     smallint(5) unsigned NOT NULL DEFAULT '1' COMMENT '批次间隔秒',
  `stop_reason`        varchar(32)      NOT NULL DEFAULT '' COMMENT 'empty_response/all_duplicate/max_items_reached/user_stopped/circuit_broken/page_limit/completed',
  `last_activity_at`   int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最后活动时间',
  `auto_bind`          tinyint(1)       NOT NULL DEFAULT '0',
  `player_mode`        varchar(8)       NOT NULL DEFAULT 'both',
  `max_pages`          int(10) unsigned NOT NULL DEFAULT '1',
  `current_remote_id`  varchar(64)      NOT NULL DEFAULT '',
  `current_remote_name` varchar(120)    NOT NULL DEFAULT '',
  `current_link_role`  varchar(8)       NOT NULL DEFAULT '' COMMENT 'primary/backup',
  `current_page`       int(10) unsigned NOT NULL DEFAULT '0',
  `processed`          int(10) unsigned NOT NULL DEFAULT '0',
  `processed_count`    int(10) unsigned NOT NULL DEFAULT '0' COMMENT '已处理条数（1.4.0 进度主字段）',
  `inserted_count`     int(10) unsigned NOT NULL DEFAULT '0' COMMENT '新增条数（1.4.0 进度主字段）',
  `skipped_count`      int(10) unsigned NOT NULL DEFAULT '0' COMMENT '跳过条数（1.4.0 进度主字段）',
  `failed_count`       int(10) unsigned NOT NULL DEFAULT '0' COMMENT '失败条数（1.4.0 进度主字段）',
  `fetched`            int(10) unsigned NOT NULL DEFAULT '0',
  `inserted`           int(10) unsigned NOT NULL DEFAULT '0',
  `updated`            int(10) unsigned NOT NULL DEFAULT '0',
  `skipped`            int(10) unsigned NOT NULL DEFAULT '0',
  `failed`             int(10) unsigned NOT NULL DEFAULT '0',
  `truncated`          int(10) unsigned NOT NULL DEFAULT '0',
  `warnings`           int(10) unsigned NOT NULL DEFAULT '0',
  `circuit_open`       tinyint(1)       NOT NULL DEFAULT '0',
  `message`            varchar(500)     NOT NULL DEFAULT '',
  `operator`           varchar(64)      NOT NULL DEFAULT '',
  `ip`                 varchar(45)      NOT NULL DEFAULT '',
  `run_id`             int(10) unsigned NOT NULL DEFAULT '0',
  `lock_owner`         varchar(64)      NOT NULL DEFAULT '',
  `site_url`           varchar(255)     NOT NULL DEFAULT '',
  `heartbeat_at`       int(10) unsigned NOT NULL DEFAULT '0',
  `created_at`         int(10) unsigned NOT NULL DEFAULT '0',
  `started_at`         int(10) unsigned NOT NULL DEFAULT '0',
  `finished_at`        int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at`         int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_status_created` (`status`, `created_at`),
  KEY `idx_source` (`source_id`),
  KEY `idx_heartbeat` (`heartbeat_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 异步采集任务';

-- 12. 自动采集计划（只保存计划元数据；真正触发由服务器 crontab 访问生成的 URL）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_cron_job` (
  `id`           int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name`         varchar(80)      NOT NULL DEFAULT '',
  `source_id`    int(10) unsigned NOT NULL DEFAULT '0' COMMENT '0=全部启用资源站',
  `preset`       varchar(16)      NOT NULL DEFAULT 'daily',
  `window_hours` smallint(5) unsigned DEFAULT NULL,
  `max_items`    int(10) unsigned NOT NULL DEFAULT '0',
  `batch_size`   smallint(5) unsigned NOT NULL DEFAULT '20',
  `freq`         varchar(16)      NOT NULL DEFAULT 'daily' COMMENT 'every6/daily/weekly/custom',
  `cron_expr`    varchar(64)      NOT NULL DEFAULT '' COMMENT '服务器 crontab 表达式',
  `expire_at`    int(10) unsigned NOT NULL DEFAULT '0' COMMENT '过期时间戳，0=长期',
  `enabled`      tinyint(1)       NOT NULL DEFAULT '1',
  `last_run_at`  int(10) unsigned NOT NULL DEFAULT '0',
  `last_status`  varchar(32)      NOT NULL DEFAULT '',
  `created_at`   int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at`   int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_enabled_expire` (`enabled`, `expire_at`),
  KEY `idx_source` (`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 自动采集计划';

-- 13. 采集互斥锁（source_id + 锁定时间 + 进程标识，10 分钟自动过期）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_collect_lock` (
  `lock_key`   varchar(32)      NOT NULL DEFAULT '',
  `source_id`  int(10) unsigned NOT NULL DEFAULT '0',
  `task_id`    bigint(20) unsigned NOT NULL DEFAULT '0',
  `owner`      varchar(64)      NOT NULL DEFAULT '',
  `locked_at`  int(10) unsigned NOT NULL DEFAULT '0',
  `expires_at` int(10) unsigned NOT NULL DEFAULT '0',
  `updated_at` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`lock_key`),
  KEY `idx_source` (`source_id`),
  KEY `idx_task` (`task_id`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 采集互斥锁';

-- 14. 主备链接熔断状态（按 source_id + link_role 维度，与资源站整体状态解耦）
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_link_circuit` (
  `id`                   int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_id`            int(10) unsigned NOT NULL DEFAULT '0',
  `link_role`            varchar(8)       NOT NULL DEFAULT 'primary' COMMENT 'primary/backup',
  `consecutive_failures` smallint(5) unsigned NOT NULL DEFAULT '0',
  `last_failure_at`      int(10) unsigned NOT NULL DEFAULT '0',
  `open_until`           int(10) unsigned NOT NULL DEFAULT '0' COMMENT '熔断截止时间，0=未熔断',
  `last_used_at`         int(10) unsigned NOT NULL DEFAULT '0' COMMENT '轮询策略最近使用时间',
  `last_error`           varchar(255)     NOT NULL DEFAULT '' COMMENT '脱敏后的错误摘要',
  `detected_format`      varchar(8)       NOT NULL DEFAULT '' COMMENT 'auto 探测缓存 json/xml',
  `updated_at`           int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_source_role` (`source_id`, `link_role`),
  KEY `idx_open` (`open_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 主备链接熔断状态';

-- 15. 后台操作审计
CREATE TABLE IF NOT EXISTS `__PREFIX__ql_audit` (
  `id`          bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event`       varchar(64)      NOT NULL DEFAULT '' COMMENT 'source.save / token.rotate / rbac.denied',
  `admin_id`    int(10) unsigned NOT NULL DEFAULT '0',
  `admin_name`  varchar(64)      NOT NULL DEFAULT '',
  `source_code` varchar(32)      NOT NULL DEFAULT '',
  `ip`          varchar(45)      NOT NULL DEFAULT '',
  `detail_json` text             NULL COMMENT '已脱敏上下文',
  `created_at`  int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_event` (`event`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Qinglian 审计日志';
