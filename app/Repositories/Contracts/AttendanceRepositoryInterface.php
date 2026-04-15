<?php

namespace App\Repositories\Contracts;

interface AttendanceRepositoryInterface extends BaseRepositoryInterface
{
    public function getByStudentAndDate(int $studentId, string $date);

    public function getByClassAndDate(int $classId, string $date);

    public function getStudentSummary(int $studentId, string $startDate, string $endDate);

    public function bulkRecord(array $attendanceData);
}
