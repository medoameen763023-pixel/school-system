<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

/**
 * أمر لوحدة التحكم (Console Command) - تنظيف السجلات القديمة
 * هذا الأمر مسؤول عن مسح سجلات النشاطات (Activity Logs) والملفات المؤقتة
 * التي تجاوزت فترة محددة (الافتراضي: 90 يوم) للحفاظ على مساحة التخزين.
 */
class CleanupOldLogs extends Command
{
    protected $signature = 'school:cleanup-logs {--days=90 : Delete logs older than this many days} {--dry-run : Preview without deleting}';
    
    protected $description = 'Clean up old activity logs and temporary files';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning up logs older than {$days} days (before {$cutoffDate->toDateString()})...");

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No data will be deleted');
        }

        // Clean activity logs
        $logCount = ActivityLog::where('created_at', '<', $cutoffDate)->count();
        $this->info("Found {$logCount} old activity logs");

        if (!$dryRun && $logCount > 0) {
            ActivityLog::where('created_at', '<', $cutoffDate)->delete();
            $this->info("Deleted {$logCount} activity logs");
        }

        // Clean old temporary files
        $tempFiles = Storage::disk('local')->files('temp');
        $deletedFiles = 0;

        foreach ($tempFiles as $file) {
            $lastModified = Storage::disk('local')->lastModified($file);
            if ($lastModified < $cutoffDate->timestamp) {
                if (!$dryRun) {
                    Storage::disk('local')->delete($file);
                }
                $deletedFiles++;
            }
        }

        $this->info("Found {$deletedFiles} old temporary files");

        $this->info('Cleanup completed successfully.');
        return Command::SUCCESS;
    }
}
