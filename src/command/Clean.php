<?php

declare(strict_types=1);

namespace wise\crontab\command;

use think\console\Command;
use think\console\Input;
use think\console\input\Option;
use think\console\Output;
use wise\crontab\CrontabManager;

class Clean extends Command
{
    protected function configure(): void
    {
        $this->setName('wise:crontab:clean')
            ->setDescription('清理过期的定时任务执行日志')
            ->addOption('days', 'd', Option::VALUE_OPTIONAL, '日志保留天数（默认读取配置）')
            ->addOption('force', 'f', Option::VALUE_NONE, '跳过确认，直接执行清理');
    }

    protected function execute(Input $input, Output $output): int
    {
        $manager = $this->app->make(CrontabManager::class);

        $customDays = $input->getOption('days');
        $force = (bool) $input->getOption('force');

        if ($customDays !== null) {
            $days = (int) $customDays;
            if ($days < 1) {
                $output->writeln('<error>日志保留天数必须大于等于 1</error>');

                return 1;
            }
            $manager->setConfig('log_retention_days', $days);
        }

        $retention = max(1, (int) (($manager->getConfig()['log_retention_days'] ?? 30)));
        if (!$force && !$output->confirm(
            $input,
            "确认清理 {$retention} 天前的定时任务执行日志？该操作不可恢复（加 --force 可跳过确认）",
            false
        )) {
            $output->writeln('<comment>已取消清理。非交互模式需显式加 --force。</comment>');

            return 0;
        }

        $deleted = $manager->cleanExpiredLogs();

        if ($deleted > 0) {
            $output->writeln("<info>成功清理 {$deleted} 条过期日志</info>");
        } else {
            $output->writeln('<info>没有需要清理的过期日志</info>');
        }

        return 0;
    }
}
