<?php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;

class StudentRepository extends BaseRepository implements StudentRepositoryInterface
{
    public function __construct(Student $model)
    {
        parent::__construct($model);
    }

    public function findByStudentId(string $studentId)
    {
        return $this->model->where('student_id', $studentId)->first();
    }

    public function getByClass(int $classId, int $sectionId = null)
    {
        $query = $this->model->where('class_id', $classId);

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        return $query->with(['user', 'schoolClass', 'section'])->get();
    }

    public function getActiveStudents()
    {
        return $this->model->where('status', 'active')
            ->with(['user', 'schoolClass', 'section'])
            ->get();
    }

    public function getWithRelations(int $id, array $relations = [])
    {
        $defaultRelations = ['user', 'schoolClass', 'section', 'attendance'];
        $relations = !empty($relations) ? $relations : $defaultRelations;

        return $this->model->with($relations)->findOrFail($id);
    }
}
