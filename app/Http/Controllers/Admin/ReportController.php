<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * متحكم التقارير الأكاديمية - ReportController
 * 
 * يختص باستخراج التقارير المتعلقة بالناحية الأكاديمية وسلوك الطلاب.
 * (تقرير الحضور والغياب للطلاب، وتقارير درجات المواد عبر فترات زمنية وأقسام محددة).
 */
class ReportController extends Controller
{
    /**
     * تقرير الحضور والغياب لطلاب صف/شعبة خلال فترة زمنية محددة.
     * يستعرض التقرير أيام الحضور، الغياب، التأخير، والنسبة المئوية للحضور لكل طالب.
     */
    public function attendance(Request $request)
    {
        $classes = SchoolClass::with('sections')->get();
        $students = collect();
        $attendanceData = collect();
        $selected_class = $request->class_id;
        $selected_section = $request->section_id;
        $date_from = $request->date_from ?? date('Y-m-01');
        $date_to = $request->date_to ?? date('Y-m-d');

        if ($selected_class && $selected_section) {
            $students = Student::where('class_id', $selected_class)
                ->where('section_id', $selected_section)
                ->get();

            foreach ($students as $student) {
                $stats = Attendance::where('attendable_type', Student::class)
                    ->where('attendable_id', $student->id)
                    ->whereBetween('date', [$date_from, $date_to])
                    ->select('status', DB::raw('COUNT(*) as cnt'))
                    ->groupBy('status')
                    ->pluck('cnt', 'status')
                    ->toArray();

                $present = $stats['present'] ?? 0;
                $absent  = $stats['absent'] ?? 0;
                $late    = $stats['late'] ?? 0;
                $excused = $stats['excused'] ?? 0;
                $total   = $present + $absent + $late + $excused;
                $pct     = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                $attendanceData->push([
                    'student' => $student,
                    'present' => $present,
                    'absent'  => $absent,
                    'late'    => $late,
                    'excused' => $excused,
                    'total'   => $total,
                    'percentage' => $pct,
                ]);
            }
        }

        return view('admin.reports.attendance', compact(
            'classes', 'attendanceData', 'selected_class', 'selected_section', 'date_from', 'date_to'
        ));
    }

    /**
     * تصدير تقرير الحضور المخصص إلى ملف PDF (للطباعة كملف PDF مستقل).
     */
    public function attendancePdf(Request $request)
    {
        $selected_class = $request->class_id;
        $selected_section = $request->section_id;
        $date_from = $request->date_from ?? date('Y-m-01');
        $date_to = $request->date_to ?? date('Y-m-d');
        $attendanceData = collect();

        $className = '-';
        $sectionName = '-';

        if ($selected_class && $selected_section) {
            $classModel = SchoolClass::find($selected_class);
            $sectionModel = Section::find($selected_section);
            $className = $classModel ? $classModel->{'name_'.app()->getLocale()} : '-';
            $sectionName = $sectionModel ? $sectionModel->section_name : '-';

            $students = Student::where('class_id', $selected_class)
                ->where('section_id', $selected_section)->get();

            foreach ($students as $student) {
                $stats = Attendance::where('attendable_type', Student::class)
                    ->where('attendable_id', $student->id)
                    ->whereBetween('date', [$date_from, $date_to])
                    ->select('status', DB::raw('COUNT(*) as cnt'))
                    ->groupBy('status')
                    ->pluck('cnt', 'status')
                    ->toArray();

                $present = $stats['present'] ?? 0;
                $absent  = $stats['absent'] ?? 0;
                $late    = $stats['late'] ?? 0;
                $excused = $stats['excused'] ?? 0;
                $total   = $present + $absent + $late + $excused;
                $pct     = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                $attendanceData->push([
                    'student' => $student,
                    'present' => $present,
                    'absent'  => $absent,
                    'late'    => $late,
                    'excused' => $excused,
                    'total'   => $total,
                    'percentage' => $pct,
                ]);
            }
        }

        return view('admin.reports.attendance-pdf', compact(
            'attendanceData', 'date_from', 'date_to', 'className', 'sectionName'
        ));
    }

    /**
     * تقرير درجات الامتحانات والتقييمات، مخصص حسب: الصف، الشعبة، المادة، نوع التقييم، والفصل الدراسي.
     * يفيد لاستعراض علامات الطلاب في امتحان محدد.
     */
    public function grades(Request $request)
    {
        $classes = SchoolClass::with('sections')->get();
        $subjects = Subject::all();
        $gradesData = collect();
        $selected_class = $request->class_id;
        $selected_section = $request->section_id;
        $selected_subject = $request->subject_id;
        $selected_exam = $request->exam_type;
        $selected_semester = $request->semester ?? '1';

        if ($selected_class && $selected_section && $selected_subject && $selected_exam) {
            $students = Student::where('class_id', $selected_class)
                ->where('section_id', $selected_section)
                ->get();

            foreach ($students as $student) {
                $grade = Grade::where('student_id', $student->id)
                    ->where('subject_id', $selected_subject)
                    ->where('exam_type', $selected_exam)
                    ->where('semester', $selected_semester)
                    ->first();

                $gradesData->push([
                    'student' => $student,
                    'grade'   => $grade?->grade,
                    'max_grade' => $grade?->max_grade ?? 100,
                ]);
            }
        }

        return view('admin.reports.grades', compact(
            'classes', 'subjects', 'gradesData',
            'selected_class', 'selected_section', 'selected_subject', 'selected_exam', 'selected_semester'
        ));
    }

    /**
     * تصدير تقرير درجات الامتحان إلى ملف PDF (لלטباعة والمصادقة).
     */
    public function gradesPdf(Request $request)
    {
        $selected_class = $request->class_id;
        $selected_section = $request->section_id;
        $selected_subject = $request->subject_id;
        $selected_exam = $request->exam_type;
        $selected_semester = $request->semester ?? '1';
        $gradesData = collect();

        $className = '-';
        $sectionName = '-';
        $subjectName = '-';

        if ($selected_class && $selected_section && $selected_subject && $selected_exam) {
            $classModel = SchoolClass::find($selected_class);
            $sectionModel = Section::find($selected_section);
            $subjectModel = Subject::find($selected_subject);
            $className = $classModel ? $classModel->{'name_'.app()->getLocale()} : '-';
            $sectionName = $sectionModel ? $sectionModel->section_name : '-';
            $subjectName = $subjectModel ? $subjectModel->{'name_'.app()->getLocale()} : '-';

            $students = Student::where('class_id', $selected_class)
                ->where('section_id', $selected_section)->get();

            foreach ($students as $student) {
                $grade = Grade::where('student_id', $student->id)
                    ->where('subject_id', $selected_subject)
                    ->where('exam_type', $selected_exam)
                    ->where('semester', $selected_semester)
                    ->first();

                $gradesData->push([
                    'student' => $student,
                    'grade'   => $grade?->grade,
                    'max_grade' => $grade?->max_grade ?? 100,
                ]);
            }
        }

        return view('admin.reports.grades-pdf', compact(
            'gradesData', 'className', 'sectionName', 'subjectName', 'selected_exam', 'selected_semester'
        ));
    }
}
