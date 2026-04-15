<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Mail\DailyReportMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * أمر لوحدة التحكم (Console Command) - إنشاء التقرير اليومي
 * يقوم بإنشاء تقرير يومي شامل لحضور وغياب الطلاب وإحصائيات أخرى،
 * ويمكن إرساله اختيارياً عبر البريد الإلكتروني إلى الإدارة.
 */
class GenerateDailyReport extends Command
{
    protected $signature = 'school:daily-report {--date= : Report date (Y-m-d format)} {--email= : Send report to email}';
    
    protected $description = 'Generate daily attendance report for the school';

    public function handle(): int
    {
        $date = $this->option('date') ?? date('Y-m-d');
        $this->info("Generating daily report for: {$date}");

        $classes = SchoolClass::all();
        $reportData = ['attendance' => ['present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0]];

        foreach ($classes as $class) {
            $attendance = Attendance::whereHas('student', function ($q) use ($class) {
                $q->where('class_id', $class->id);
            })->where('date', $date)->get();

            $reportData['attendance']['present'] += $attendance->where('status', 'present')->count();
            $reportData['attendance']['absent'] += $attendance->where('status', 'absent')->count();
            $reportData['attendance']['late'] += $attendance->where('status', 'late')->count();
            $reportData['attendance']['excused'] += $attendance->where('status', 'excused')->count();
        }

        $total = array_sum($reportData['attendance']);
        $this->table(
            ['Status', 'Count', 'Percentage'],
            collect($reportData['attendance'])->map(function ($count, $status) use ($total) {
                $pct = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                return [ucfirst($status), $count, "{$pct}%"];
            })->values()->toArray()
        );

        // Send email if requested
        $email = $this->option('email');
        if ($email) {
            Mail::to($email)->send(new DailyReportMail($reportData, $date));
            $this->info("Report sent to: {$email}");
        }

        $this->info('Daily report generated successfully.');
        return Command::SUCCESS;
    }
}
