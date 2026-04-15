<?php

namespace App\Repositories\Contracts;

interface GradeRepositoryInterface extends BaseRepositoryInterface
{
    public function getByStudent(int $studentId, string $semester = null);

    public function getBySubjectAndClass(int $subjectId, int $classId, string $semester);

    public function getStudentAverage(int $studentId, string $semester);

    public function getClassRanking(int $classId, string $semester);
}
