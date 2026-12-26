# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [1.0.3] - 2026-12-26

### 修复
- 修复一次性任务在默认串行模式下永不执行、配置源一次性任务成功后日志被清理会重复执行的问题。
- 修复全局调度锁按分钟换 key 导致跨分钟重叠重复调度、停用数据库任务后同名配置任务复活的问题。
- 修复管理服务的状态/关键词过滤、任务维护窗口查询、执行后重调度清除 `executed_at`、跨午夜维护窗口星期判定、配置任务立即执行支持、输入校验与依赖环检测等问题。

### 变更
- 新增升级迁移 `20261218160000_upgrade_crontab_schema`，补齐存量库字段与 `cron_expression` 默认值，升级后需执行迁移；初始迁移同步提供空串默认值。
- 移除废弃的 `parallel.wait_all` 配置；默认锁驱动为 file（ThinkPHP 8）。

## [1.0.2] - 2026-11-25

### Added
- 新增任务管理命令与后台管理能力；支持语义化调度表达式与下一次执行时间落库。

### Changed
- 移除第三方 cron-expression 依赖，改为自研解析，公开 API 与行为保持兼容。
- 分布式锁支持 `file`（默认）/ `redis` / `database` 驱动；`crontab_lock` 表结构与锁组件对齐，存量库可通过升级迁移或手工 ALTER 对齐。

### Fixed
- 修复任务超时、并发锁泄漏、单任务异常中断整轮调度、并行模式能力缺失、告警限流跨进程失效等问题。
- 修复维护窗口跨午夜与星期写法、新窗口误拦截、环检测与统计覆盖等问题。

## [1.0.0] - 2024-01-01

- Initial release

[1.0.0]: https://github.com/hiwiseadmin/wise-crontab/releases/tag/v1.0.0

[1.0.2]: https://github.com/hiwiseadmin/wise-crontab/releases/tag/v1.0.2

[Unreleased]: https://github.com/hiwiseadmin/wise-crontab/compare/v1.0.3...HEAD
[1.0.3]: https://github.com/hiwiseadmin/wise-crontab/releases/tag/v1.0.3
