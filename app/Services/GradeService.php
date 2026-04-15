<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Support\Collection;

class GradeService
{
    /**
     * Save grades for multiple students in bulk.
     */
    public function saveBulk(array $grades, array $context, ?int $recorderId = null): int
    {
        $count = 0;

        foreach ($grades as $studentId => $score) {
            if ($score !== null && $score !== '') {
                Grade::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'subject_id' => $context['subject_id'],
                        'exam_type' => $context['exam_type'],
                        'semester' => $context['semester'],
                        'academic_year' => $context['academic_year'] ?? date('Y'),
                    ],
                    [
                        'grade' => $score,
                        'max_grade' => $context['max_grade'] ?? 100,
                        'recorded_by' => $recorderId,
                    ]
                );
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get student report card for a semester.
     */
    public function getReportCard(Student $student, string $semester, ?string $academicYear = null): Collection
    {
        $year = $academicYear ?? date('Y');

        return Grade::with(['subject', 'teacher'])
            ->where('student_id', $student->id)
            ->where('semester', $semester)
            ->where('academic_year', $year)
            ->orderBy('subject_id')
            ->get();
    }

    /**
     * Calculate GPA/average for a student.
     */
    public function calculateAverage(Student $student, string $semester, ?string $academicYear = null): float
    {
        $year = $academicYear ?? date('Y');

        $grades = Grade::where('student_id', $student->id)
            ->where('semester', $semester)
            ->where('academic_year', $year)
            ->get();

        if ($grades->isEmpty()) return 0;

        $totalPercentage = $grades->sum(function ($grade) {
            return $grade->max_grade > 0 ? ($grade->grade / $grade->max_grade) * 100 : 0;
        });

        return round($totalPercentage / $grades->count(), 2);
    }

    /**
     * Get class ranking for a subject.
     */
    public function getClassRanking(int $classId, int $sectionId, int $subjectId, string $semester): Collection
    {
        return Grade::with('student')
            ->whereHas('student', function ($q) use ($classId, $sectionId) {
                $q->where('class_id', $classId)->where('section_id', $sectionId);
            })
            ->where('subject_id', $subjectId)
            ->where('semester', $semester)
            ->where('academic_year', date('Y'))
            ->orderByDesc('grade')
            ->get();
    }
}
