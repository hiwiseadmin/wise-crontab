<?php

declare(strict_types=1);

namespace wise\crontab\model;

use think\Model;

/**
 * 定时任务定义模型
 *
 * @property int    $id
 * @property string  $name
 * @property string  $title
 * @property ?string $description
 * @property string  $command
 * @property string  $cron_expression
 * @property ?string $schedule
 * @property string  $schedule_type
 * @property ?string $run_at
 * @property ?string $executed_at
 * @property ?string $next_run_at
 * @property int    $status
 * @property int    $timeout
 * @property int    $max_retries
 * @property int    $allow_concurrent
 * @property string $source
 * @property string $create_time
 * @property string $update_time
 */
class TaskModel extends Model
{
    /**
     * 表名（不含前缀，框架自动添加）
     *
     * @var string
     */
    protected $name = 'crontab_task';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    protected $schema = [
        'id'              => 'int',
        'name'            => 'string',
        'title'           => 'string',
        'description'     => 'string',
        'command'         => 'string',
        'cron_expression' => 'string',
        'schedule'        => 'string',
        'next_run_at'     => 'datetime',
        'status'          => 'int',
        'timeout'         => 'int',
        'max_retries'     => 'int',
        'allow_concurrent' => 'int',
        'source'          => 'string',
        'schedule_type'   => 'string',
        'run_at'          => 'datetime',
        'executed_at'     => 'datetime',
        'create_time'     => 'datetime',
        'update_time'     => 'datetime',
    ];
}
