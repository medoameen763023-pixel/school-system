<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiReport;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Services\AiReportService;
use Illuminate\Http\Request;

/**
 * متحكم التقارير الذكية - AiReportController
 *
 * يوفر واجهة لتوليد وعرض التقارير الذكية بثلاثة أنواع:
 *   - student: تقرير شهري لطالب واحد
 *   - class: تقرير أداء صف كامل
 *   - executive: ملخص تنفيذي شامل للمدير
 *
 * جميع التقارير تدعم الطباعة عبر نظام inlinePrint() المدمج.
 */
class AiReportController extends Controller
{
    /**
     * خدمة توليد التقارير.
     */
    protected AiReportService $reportService;

    /**
     * إنشاء مثيل جديد من المتحكم.
     */
    public function __construct(AiReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * عرض الصفحة الرئيسية للتقارير الذكية.
     * تحتوي على فلاتر (نوع التقرير، الصف، الشهر) وقائمة التقارير السابقة.
     */
    public function index(Request $request)
    {
        // تحضير بيانات الفلاتر
        $classes = SchoolClass::with('sections')->get();
        $students = Student::where('status', 'active')
            ->with(['schoolClass', 'section'])
            ->get();

        // استعلام التقارير مع الفلاتر
        $query = AiReport::with(['student', 'schoolClass', 'section', 'generatedBy'])
            ->orderByDesc('created_at');

        // فلتر حسب النوع
        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        // فلتر حسب الشهر
        if ($request->filled('month')) {
            $query->forMonth($request->month);
        }

        // فلتر حسب الصف
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $reports = $query->paginate(20);

        return view('admin.ai-reports.index', compact('reports', 'classes', 'students'));
    }

    /**
     * عرض تقرير واحد بالكامل.
     *
     * @param AiReport $report التقرير المطلوب عرضه
     */
    public function show(AiReport $report)
    {
        $report->load(['student', 'schoolClass', 'section', 'generatedBy']);
        return view('admin.ai-reports.show', compact('report'));
    }

    /**
     * نسخة الطباعة لتقرير واحد.
     * تُستدعى عبر inlinePrint() وتعيد HTML نظيف للطباعة.
     *
     * @param AiReport $report التقرير المطلوب طباعته
     */
    public function print(AiReport $report)
    {
        $report->load(['student', 'schoolClass', 'section']);
        return view('admin.ai-reports.print', compact('report'));
    }

    /**
     * توليد تقرير طالب واحد.
     *
     * @param Request $request يحتوي على: student_id, month
     */
    public function generateStudent(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'month'      => 'required|date_format:Y-m',
        ]);

        $student = Student::findOrFail($request->student_id);

        try {
            $report = $this->reportService->generateStudentReport(
                $student,
                $request->month,
                auth()->id()
            );

            return redirect()->route('admin.ai-reports.show', $report)
                ->with('success', 'تم توليد تقرير الطالب بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء توليد التقرير: ' . $e->getMessage());
        }
    }

    /**
     * توليد تقرير صف كامل.
     *
     * @param Request $request يحتوي على: class_id, section_id, month
     */
    public function generateClass(Request $request)
    {
        $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'month'      => 'required|date_format:Y-m',
        ]);

        try {
            $report = $this->reportService->generateClassReport(
                $request->class_id,
                $request->section_id,
                $request->month,
                auth()->id()
            );

            return redirect()->route('admin.ai-reports.show', $report)
                ->with('success', 'تم توليد تقرير الصف بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء توليد التقرير: ' . $e->getMessage());
        }
    }

    /**
     * توليد الملخص التنفيذي للمدير.
     *
     * @param Request $request يحتوي على: month
     */
    public function generateExecutive(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        try {
            $report = $this->reportService->generateExecutiveReport(
                $request->month,
                auth()->id()
            );

            return redirect()->route('admin.ai-reports.show', $report)
                ->with('success', 'تم توليد الملخص التنفيذي بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء توليد التقرير: ' . $e->getMessage());
        }
    }

    /**
     * توليد تقارير جماعية لكل طلاب صف معين.
     *
     * @param Request $request يحتوي على: class_id, section_id, month
     */
    public function batchGenerate(Request $request)
    {
        $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'month'      => 'required|date_format:Y-m',
        ]);

        try {
            $result = $this->reportService->batchGenerateStudentReports(
                $request->class_id,
                $request->section_id,
                $request->month,
                auth()->id()
            );

            return redirect()->route('admin.ai-reports.index', ['type' => 'student', 'month' => $request->month])
                ->with('success', "تم توليد {$result['generated']} تقرير من أصل {$result['total']}. الأخطاء: {$result['errors']}");
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء التوليد الجماعي: ' . $e->getMessage());
        }
    }

    /**
     * جلب شُعب صف معين (API للـ Ajax).
     *
     * @param Request $request يحتوي على: class_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSections(Request $request)
    {
        $sections = Section::where('class_id', $request->class_id)
            ->get(['id', 'section_name'])
            ->map(fn($s) => ['id' => $s->id, 'name' => $s->section_name]);
        return response()->json($sections);
    }

    /**
     * حذف تقرير مُولّد.
     *
     * @param AiReport $report التقرير المراد حذفه
     */
    public function destroy(AiReport $report)
    {
        $report->delete();
        return redirect()->route('admin.ai-reports.index')
            ->with('success', 'تم حذف التقرير بنجاح.');
    }

    /**
     * حذف جميع التقارير المُولّدة.
     * يُستخدم لتنظيف كل التقارير دفعة واحدة.
     */
    public function destroyAll()
    {
        $count = AiReport::count();
        AiReport::truncate();
        return redirect()->route('admin.ai-reports.index')
            ->with('success', "تم حذف جميع التقارير ({$count} تقرير) بنجاح.");
    }
}
