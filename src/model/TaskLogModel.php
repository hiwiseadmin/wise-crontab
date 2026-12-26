<?php

declare(strict_types=1);

namespace wise\crontab\model;

use think\Model;

/**
 * 定时任务执行日志模型
 *
 * @property int    $id
 * @property int    $task_id
 * @property string $task_name
 * @property string $status
 * @property string $output
 * @property string $error_output
 * @property int    $exit_code
 * @property string $start_time
 * @property string $end_time
 * @property float  $duration
 * @property int    $retry_count
 * @property int    $process_id
 * @property string $create_time
 */
class TaskLogModel extends Model
{
    /**
     * 表名（不含前缀，框架自动添加）
     *
     * @var string
     */
    protected $name = 'crontab_task_log';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    protected $schema = [
        'id'           => 'int',
        'task_id'      => 'int',
        'task_name'    => 'string',
        'status'       => 'string',
        'output'       => 'string',
        'error_output' => 'string',
        'exit_code'    => 'int',
        'start_time'   => 'datetime',
        'end_time'     => 'datetime',
        'duration'     => 'float',
        'retry_count'  => 'int',
        'process_id'   => 'int',
        'create_time'  => 'datetime',
    ];
}
