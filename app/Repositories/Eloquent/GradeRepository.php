<?php

namespace App\Repositories\Eloquent;

use App\Models\Grade;
use App\Repositories\Contracts\GradeRepositoryInterface;
use Illuminate\Support\Facades\DB;

class GradeRepository extends BaseRepository implements GradeRepositoryInterface
{
    public function __construct(Grade $model)
    {
        parent::__construct($model);
    }

    public function getByStudent(int $studentId, string $semester = null)
    {
        $query = $this->model->where('student_id', $studentId)
            ->with(['subject', 'teacher']);

        if ($semester) {
            $query->where('semester', $semester);
        }

        return $query->get();
    }

    public function getBySubjectAndClass(int $subjectId, int $classId, string $semester)
    {
        return $this->model
            ->where('subject_id', $subjectId)
            ->where('semester', $semester)
            ->whereHas('student', fn($q) => $q->where('class_id', $classId))
            ->with(['student', 'subject'])
            ->get();
    }

    public function getStudentAverage(int $studentId, string $semester)
    {
        $result = $this->model
            ->where('student_id', $studentId)
            ->where('semester', $semester)
            ->selectRaw('AVG(grade / max_grade * 100) as average')
            ->first();

        return round($result->average ?? 0, 2);
    }

    public function getClassRanking(int $classId, string $semester)
    {
        return $this->model
            ->where('semester', $semester)
            ->whereHas('student', fn($q) => $q->where('class_id', $classId))
            ->select('student_id', DB::raw('AVG(grade / max_grade * 100) as average'))
            ->groupBy('student_id')
            ->orderByDesc('average')
            ->with('student')
            ->get();
    }
}
