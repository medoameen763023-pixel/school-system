<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDailyReportRequest;
use App\Models\DailyReport;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Support\Facades\DB;

/**
 * متحكم التقارير اليومية - DailyReportController (لوحة المعلم)
 * 
 * يستخدمه المعلم لتوثيق وإرسال ما تم إنجازه وشرحه في كل حصة يومياً (التحضير اليومي)،
 * مع تحديد ما تم تغطيته، والواجبات الممنوحة للطلاب. يتم متابعتها من قبل الإدارة.
 */
class DailyReportController extends Controller
{
    /**
     * عرض سجل التقارير اليومية (التحضيرات) التي رفعها المعلم مسبقاً.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $teacherId = $teacher->id ?? 0;

        $reports = DailyReport::where('teacher_id', $teacherId)
            ->with(['subject', 'schoolClass', 'section'])
            ->orderBy('report_date', 'desc')
            ->paginate(20);

        return view('teacher.daily-reports.index', compact('reports'));
    }

    /**
     * شاشة إضافة تقرير يومي (تحضير حصة)، محملة بالمواد/الصفوف المخصصة للمعلم المعني.
     */
    public function create()
    {
        $teacher = auth()->user()->teacher;
        $teacherId = $teacher->id ?? 0;

        // جلب الإسنادات والمواد المقررة للمعلم في الجدول (Class/Section/Subject)
        $assignments = DB::table('teacher_subjects')
            ->join('subjects', 'teacher_subjects.subject_id', '=', 'subjects.id')
            ->join('classes', 'teacher_subjects.class_id', '=', 'classes.id')
            ->join('sections', 'teacher_subjects.section_id', '=', 'sections.id')
            ->where('teacher_subjects.teacher_id', $teacherId)
            ->select(
                'teacher_subjects.subject_id',
                'teacher_subjects.class_id',
                'teacher_subjects.section_id',
                'subjects.name_ar as subject_ar',
                'subjects.name_en as subject_en',
                'classes.name_ar as class_ar',
                'classes.name_en as class_en',
                'sections.section_name'
            )
            ->get();

        return view('teacher.daily-reports.create', compact('assignments'));
    }

    /**
     * تخزين التقرير اليومي/تحضير الدرس الموثق من المعلم للمادة/الصف باليوم الحالي.
     */
    public function store(StoreDailyReportRequest $request)
    {
        $teacher = auth()->user()->teacher;

        DailyReport::create([
            'teacher_id'        => $teacher->id,
            'subject_id'        => $request->subject_id,
            'class_id'          => $request->class_id,
            'section_id'        => $request->section_id,
            'report_date'       => $request->report_date,
            'topics_covered'    => $request->topics_covered,
            'homework_assigned' => $request->homework_assigned,
            'notes'             => $request->notes,
        ]);

        return redirect()->route('teacher.daily-reports.index')->with('success', __('Created successfully'));
    }
}
