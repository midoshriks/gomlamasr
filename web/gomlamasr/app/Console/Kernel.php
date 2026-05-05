<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {

            $backupPath = storage_path('app/backups');

            // إنشاء المجلد لو مش موجود
            if (!file_exists($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            // اسم الملف مع timestamp
            $filename = 'db_' . now()->format('Y_m_d_H_i_s') . '.sql';
            $filepath = "$backupPath/$filename";

            // أمر mysqldump
            $mysqldump = '/usr/bin/mysqldump';
            $user = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $database = env('DB_DATABASE');
            $host = env('DB_HOST', '127.0.0.1');

            // نستخدم single-transaction لتجنب مشاكل الجداول الكبيرة
            $command = sprintf(
                '%s -h%s -u%s -p\'%s\' --single-transaction %s > %s 2>&1',
                $mysqldump,
                $host,
                $user,
                $password,
                $database,
                $filepath
            );

            exec($command, $output, $return_var);

            if ($return_var === 0) {
                Log::info("Database backup successful: $filepath");
            } else {
                Log::error("Database backup failed. Output: " . implode("\n", $output));
            }

        })->dailyAt('23:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
