<?php

namespace App\Repositories\Contracts;

interface StudentRepositoryInterface extends BaseRepositoryInterface
{
    public function findByStudentId(string $studentId);

    public function getByClass(int $classId, int $sectionId = null);

    public function getActiveStudents();

    public function getWithRelations(int $id, array $relations = []);
}
