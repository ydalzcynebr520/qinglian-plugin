-- Qinglian 手工彻底卸载用；插件后台“卸载”默认只把表重命名为 *_bak_时间戳，不执行本文件。
-- 仅在已确认备份、确定不再需要历史日志/授权/断点数据时手工执行。
DROP TABLE IF EXISTS `__PREFIX__ql_log`;
DROP TABLE IF EXISTS `__PREFIX__ql_fail`;
DROP TABLE IF EXISTS `__PREFIX__ql_item`;
DROP TABLE IF EXISTS `__PREFIX__ql_checkpoint`;
DROP TABLE IF EXISTS `__PREFIX__ql_run`;
DROP TABLE IF EXISTS `__PREFIX__ql_bind`;
DROP TABLE IF EXISTS `__PREFIX__ql_task`;
DROP TABLE IF EXISTS `__PREFIX__ql_collect_lock`;
DROP TABLE IF EXISTS `__PREFIX__ql_link_circuit`;
DROP TABLE IF EXISTS `__PREFIX__ql_source`;
DROP TABLE IF EXISTS `__PREFIX__ql_license`;
DROP TABLE IF EXISTS `__PREFIX__ql_setting`;
DROP TABLE IF EXISTS `__PREFIX__ql_audit`;
