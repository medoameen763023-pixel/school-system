<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Support\Collection;

class AttendanceService
{
    /**
     * Record attendance for multiple students.
     */
    public function recordBulk(array $attendanceData, string $date, ?int $recordedBy = null): int
    {
        $count = 0;

        foreach ($attendanceData as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $date,
                ],
                [
                    'status' => $status,
                    'recorded_by' => $recordedBy ?? auth()->id(),
                ]
            );
            $count++;
        }

        return $count;
    }

    /**
     * Get attendance report for a class on a specific date.
     */
    public function getClassReport(int $classId, int $sectionId, string $date): Collection
    {
        return Attendance::with('student')
            ->whereHas('student', function ($q) use ($classId, $sectionId) {
                $q->where('class_id', $classId)->where('section_id', $sectionId);
            })
            ->where('date', $date)
            ->get();
    }

    /**
     * Get attendance summary for a date range.
     */
    public function getSummary(int $classId, int $sectionId, string $fromDate, string $toDate): array
    {
        $students = Student::where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->get();

        $summary = [];

        foreach ($students as $student) {
            $attendance = Attendance::where('student_id', $student->id)
                ->whereBetween('date', [$fromDate, $toDate])
                ->get();

            $summary[] = [
                'student' => $student,
                'total_days' => $attendance->count(),
                'present' => $attendance->where('status', 'present')->count(),
                'absent' => $attendance->where('status', 'absent')->count(),
                'late' => $attendance->where('status', 'late')->count(),
                'excused' => $attendance->where('status', 'excused')->count(),
            ];
        }

        return $summary;
    }
}
