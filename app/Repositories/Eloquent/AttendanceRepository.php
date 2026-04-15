<?php

namespace App\Repositories\Eloquent;

use App\Models\Attendance;
use App\Repositories\Contracts\AttendanceRepositoryInterface;
use Illuminate\Support\Facades\DB;

class AttendanceRepository extends BaseRepository implements AttendanceRepositoryInterface
{
    public function __construct(Attendance $model)
    {
        parent::__construct($model);
    }

    public function getByStudentAndDate(int $studentId, string $date)
    {
        return $this->model
            ->where('student_id', $studentId)
            ->where('date', $date)
            ->first();
    }

    public function getByClassAndDate(int $classId, string $date)
    {
        return $this->model
            ->where('date', $date)
            ->whereHas('student', fn($q) => $q->where('class_id', $classId))
            ->with('student')
            ->get();
    }

    public function getStudentSummary(int $studentId, string $startDate, string $endDate)
    {
        return $this->model
            ->where('student_id', $studentId)
            ->whereBetween('date', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function bulkRecord(array $attendanceData)
    {
        foreach ($attendanceData as $data) {
            $this->model->updateOrCreate(
                [
                    'student_id' => $data['student_id'],
                    'date' => $data['date'],
                ],
                [
                    'status' => $data['status'],
                    'recorded_by' => $data['recorded_by'] ?? auth()->id(),
                    'notes' => $data['notes'] ?? null,
                ]
            );
        }
    }
}
