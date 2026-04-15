<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\TimetableGeneration;
use App\Services\SmartTimetableService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * متحكم إدارة الجدول الدراسي (الحصص الأسبوعية) - TimetableController
 *
 * يتيح للإدارة إنشاء الجداول الدراسية الأسبوعية وتوزيع الحصص على المعلمين والمواد،
 * لكل صف دراسي وشعبة معينة، بناءً على الفصل الدراسي والعام الأكاديمي الحالي.
 * يشمل أيضاً خاصية التوليد الذكي التلقائي للجداول.
 */
class TimetableController extends Controller
{
    /**
     * عرض شاشة الجدول الدراسي.
     * توفر واجهة تفاعلية لاختيار الصف والشعبة وعرض جدول حصصهم الأسبوعي.
     */
    public function index(Request $request)
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        $selected_class = $request->class_id;
        $selected_section = $request->section_id;

        $timetable = [];

        // جلب إعدادات الفصل والعام الدراسي الحالي
        $current_semester = \App\Models\Setting::where('key', 'current_semester')->value('value_' . app()->getLocale()) ?? '1';
        $academic_year = \App\Models\Setting::where('key', 'academic_year')->value('value_' . app()->getLocale()) ?? date('Y');

        if ($selected_class && $selected_section) {
            $timetableData = Timetable::where('class_id', $selected_class)
                                      ->where('section_id', $selected_section)
                                      ->where('semester', $current_semester)
                                      ->where('academic_year', $academic_year)
                                      ->get();

            // إعادة ترتيب البيانات لتسهيل عرضها في الجدول (مصفوفة يوم/حصة)
            foreach($timetableData as $entry) {
                $timetable[$entry->day_of_week][$entry->period_number] = $entry;
            }
        }

        return view('admin.timetable.index', compact('classes', 'subjects', 'teachers', 'selected_class', 'selected_section', 'timetable', 'current_semester', 'academic_year'));
    }

    /**
     * حفظ تعيين حصة دراسية جديدة أو تحديثها إذا كانت موجودة مسبقاً (في نفس اليوم والحصة).
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|integer|min:1|max:7',
            'period_number' => 'required|integer|min:1|max:8',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        // جلب الإعدادات لضمان ربط الحصة بالفصل والعام الدراسي الصحيحين
        $current_semester = \App\Models\Setting::where('key', 'current_semester')->value('value_' . app()->getLocale()) ?? '1';
        $academic_year = \App\Models\Setting::where('key', 'academic_year')->value('value_' . app()->getLocale()) ?? date('Y');

        Timetable::updateOrCreate(
            [
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'day_of_week' => $request->day_of_week,
                'period_number' => $request->period_number,
                'semester' => $current_semester,
                'academic_year' => $academic_year,
            ],
            [
                'subject_id' => $request->subject_id,
                'teacher_id' => $request->teacher_id,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
            ]
        );

        return redirect()->back()->with('success', __('Schedule updated successfully.'));
    }

    /**
     * حذف حصة دراسية معينة من الجدول (تفريغ الحصة).
     */
    public function destroy($id)
    {
        $entry = Timetable::findOrFail($id);
        $entry->delete();
        return redirect()->back()->with('success', __('Entry deleted successfully.'));
    }

    /**
     * تصدير الجدول الدراسي الخاص بصف وشعبة معينة إلى ملف PDF (للطباعة).
     */
    public function exportPdf(Request $request)
    {
        $selected_class = $request->class_id;
        $selected_section = $request->section_id;
        $timetable = [];

        $className = '-';
        $sectionName = '-';

        if ($selected_class && $selected_section) {
            $classModel = SchoolClass::find($selected_class);
            $sectionModel = Section::find($selected_section);
            $className = $classModel ? $classModel->{'name_'.app()->getLocale()} : '-';
            $sectionName = $sectionModel ? $sectionModel->section_name : '-';

            $timetableData = Timetable::where('class_id', $selected_class)
                ->where('section_id', $selected_section)
                ->with(['subject', 'teacher'])
                ->get();

            foreach ($timetableData as $entry) {
                $timetable[$entry->day_of_week][$entry->period_number] = $entry;
            }
        }

        return view('admin.timetable.pdf', compact(
            'timetable', 'className', 'sectionName'
        ));
    }

    // ═══════════════════════════════════════════════════════════════════
    // ═══ توليد الجداول الذكي (Smart Timetable Generation) ═══════════
    // ═══════════════════════════════════════════════════════════════════

    /**
     * عرض واجهة توليد الجدول الذكي.
     * تعرض الإعدادات المتاحة وسجل عمليات التوليد السابقة.
     */
    public function smartIndex()
    {
        // جلب سجل عمليات التوليد (آخر 10 عمليات)
        $generations = TimetableGeneration::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // جلب الإعدادات الحالية
        $semester = \App\Models\Setting::where('key', 'current_semester')->value('value_ar') ?? '1';
        $academicYear = \App\Models\Setting::where('key', 'academic_year')->value('value_ar') ?? date('Y');

        // جلب عدد الصفوف والمعلمين والمواد المعيّنة
        $classCount = SchoolClass::count();
        $teacherCount = Teacher::where('status', 'active')->count();
        $assignmentCount = \DB::table('teacher_subjects')->count();

        return view('admin.timetable.smart', compact(
            'generations', 'semester', 'academicYear',
            'classCount', 'teacherCount', 'assignmentCount'
        ));
    }

    /**
     * تشغيل خوارزمية توليد الجدول الذكي.
     * يأخذ الإعدادات من النموذج ويُشغّل الخوارزمية.
     *
     * @param Request $request الطلب مع إعدادات التوليد
     */
    public function smartGenerate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'periods_per_day' => 'required|integer|min:4|max:9',
            'max_consecutive' => 'required|integer|min:2|max:5',
        ]);

        // تجميع الإعدادات
        $config = [
            'periods_per_day' => (int) $request->periods_per_day,
            'max_consecutive' => (int) $request->max_consecutive,
            'work_days' => [1, 2, 3, 4, 5], // الأحد للخميس
        ];

        // إضافة القاعات إذا تم تحديدها
        if ($request->filled('rooms')) {
            $rooms = array_filter(array_map('trim', explode(',', $request->rooms)));
            if (!empty($rooms)) {
                $config['rooms'] = $rooms;
            }
        }

        // تشغيل خوارزمية التوليد
        $service = new SmartTimetableService();
        $generation = $service->generate($request->name, auth()->id(), $config);

        if ($generation->status === 'completed') {
            return redirect()->route('admin.timetable.smart')
                ->with('success', "تم توليد الجدول \"{$request->name}\" بنجاح! يمكنك مراجعته ثم نشره.");
        }

        return redirect()->route('admin.timetable.smart')
            ->with('error', 'فشل توليد الجدول: ' . ($generation->error_log ?? 'خطأ غير معروف'));
    }

    /**
     * نشر جدول مُولّد إلى الجدول الرسمي.
     * يحذف الجدول القديم ويستبدله بالمولّد.
     *
     * @param TimetableGeneration $generation عملية التوليد
     */
    public function smartPublish(TimetableGeneration $generation)
    {
        try {
            $service = new SmartTimetableService();
            $count = $service->publish($generation);

            return redirect()->route('admin.timetable.smart')
                ->with('success', "تم نشر الجدول بنجاح! تم إنشاء {$count} حصة دراسية.");
        } catch (\Exception $e) {
            return redirect()->route('admin.timetable.smart')
                ->with('error', 'فشل النشر: ' . $e->getMessage());
        }
    }

    /**
     * حذف عملية توليد سابقة.
     *
     * @param TimetableGeneration $generation عملية التوليد المراد حذفها
     */
    public function smartDelete(TimetableGeneration $generation)
    {
        $generation->delete();

        return redirect()->route('admin.timetable.smart')
            ->with('success', 'تم حذف عملية التوليد بنجاح.');
    }
}
