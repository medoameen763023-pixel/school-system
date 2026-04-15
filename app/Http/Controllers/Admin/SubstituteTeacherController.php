<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubstituteLog;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Services\SmartTimetableService;
use Illuminate\Http\Request;

/**
 * متحكم بدائل المعلمين - SubstituteTeacherController
 *
 * [Smart Scheduling v2]
 * يوفر واجهة لاقتراح معلمين بدلاء عند غياب معلم.
 * التبديل مؤقت ويمكن إرجاعه في أي وقت.
 *
 * الخطوات:
 *   1. المستخدم يختار المعلم الغائب واليوم والحصة
 *   2. النظام يبحث عن جميع المعلمين المتاحين
 *   3. يعرض القائمة مرتبة بالأولوية
 *   4. يمكن تطبيق البديل مؤقتاً (مع حفظ الأصل للإرجاع)
 *   5. يمكن إرجاع المعلم الأصلي بضغطة زر
 */
class SubstituteTeacherController extends Controller
{
    /**
     * خدمة الجدولة الذكية.
     */
    protected SmartTimetableService $timetableService;

    public function __construct(SmartTimetableService $timetableService)
    {
        $this->timetableService = $timetableService;
    }

    /**
     * صفحة اقتراح البدائل الرئيسية + عرض التبديلات النشطة.
     */
    public function index()
    {
        // جلب المعلمين النشطين
        $teachers = Teacher::where('status', 'active')
            ->with('user')
            ->get()
            ->sortBy(fn($t) => $t->user->full_name_ar ?? '');

        // أيام الأسبوع (1-5 لتطابق قيم day_of_week في جدول timetables)
        $days = [
            1 => 'الأحد',
            2 => 'الاثنين',
            3 => 'الثلاثاء',
            4 => 'الأربعاء',
            5 => 'الخميس',
        ];

        $periods = range(1, 7);

        // جلب التبديلات النشطة (التي لم تُرجع بعد)
        $activeLogs = SubstituteLog::active()
            ->with(['originalTeacher.user', 'substituteTeacher.user', 'timetable.schoolClass', 'timetable.section', 'timetable.subject'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.timetable.substitutes', compact('teachers', 'days', 'periods', 'activeLogs'));
    }

    /**
     * اقتراح بدلاء لمعلم غائب (Ajax).
     */
    public function suggest(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'day'        => 'required|integer|between:1,5',
            'period'     => 'required|integer|between:1,7',
        ]);

        $substitutes = $this->timetableService->suggestSubstitute(
            $request->teacher_id,
            $request->day,
            $request->period
        );

        return response()->json([
            'success'     => true,
            'substitutes' => $substitutes,
            'count'       => count($substitutes),
        ]);
    }

    /**
     * تطبيق بديل مؤقت على الجدول مع حفظ السجل للإرجاع.
     */
    public function apply(Request $request)
    {
        $request->validate([
            'original_teacher_id'   => 'required|exists:teachers,id',
            'substitute_teacher_id' => 'required|exists:teachers,id',
            'day'                   => 'required|integer|between:1,5',
            'period'                => 'required|integer|between:1,7',
        ]);

        $dayNames = [1 => 'الأحد', 2 => 'الاثنين', 3 => 'الثلاثاء', 4 => 'الأربعاء', 5 => 'الخميس'];

        // جلب الحصص قبل التحديث
        $slots = Timetable::where('teacher_id', $request->original_teacher_id)
            ->where('day_of_week', $request->day)
            ->where('period_number', $request->period)
            ->with(['subject', 'schoolClass', 'section'])
            ->get();

        if ($slots->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على حصة للتحديث.',
            ], 404);
        }

        $details = $slots->map(fn($s) =>
            ($s->schoolClass->name_ar ?? '') . ' - ' .
            ($s->section->section_name ?? '') . ' (' .
            ($s->subject->name_ar ?? '') . ')'
        )->join('، ');

        $substituteTeacher = Teacher::with('user')->find($request->substitute_teacher_id);
        $substituteName = $substituteTeacher->user->full_name_ar ?? '';

        // ── حفظ سجل التبديل لكل حصة (للإرجاع لاحقاً) ──
        foreach ($slots as $slot) {
            SubstituteLog::create([
                'timetable_id'          => $slot->id,
                'original_teacher_id'   => $request->original_teacher_id,
                'substitute_teacher_id' => $request->substitute_teacher_id,
                'day_of_week'           => $request->day,
                'period_number'         => $request->period,
                'date'                  => now()->toDateString(),
                'status'                => 'active',
                'applied_by'            => auth()->id(),
            ]);
        }

        // ── تحديث الجدول مؤقتاً ──
        $updated = Timetable::where('teacher_id', $request->original_teacher_id)
            ->where('day_of_week', $request->day)
            ->where('period_number', $request->period)
            ->update(['teacher_id' => $request->substitute_teacher_id]);

        $dayName = $dayNames[$request->day] ?? '';

        return response()->json([
            'success' => true,
            'message' => "✅ تم تطبيق تغطية الغياب المؤقتة بنجاح.\n\n"
                . "📋 التفاصيل:\n"
                . "• المعلم البديل: {$substituteName}\n"
                . "• اليوم: {$dayName} — الحصة: {$request->period}\n"
                . "• الفصول: {$details}\n"
                . "• عدد الحصص المُحدّثة: {$updated}\n\n"
                . "⚠️ هذا التبديل مؤقت ويمكنك إرجاعه من قسم \"التبديلات المؤقتة النشطة\".",
            'updated' => $updated,
        ]);
    }

    /**
     * إرجاع المعلم الأصلي (التراجع عن التبديل المؤقت).
     */
    public function revert(SubstituteLog $log)
    {
        if ($log->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'هذا التبديل تم إرجاعه مسبقاً.',
            ]);
        }

        // إرجاع المعلم الأصلي في الجدول
        Timetable::where('id', $log->timetable_id)
            ->update(['teacher_id' => $log->original_teacher_id]);

        // تحديث حالة السجل
        $log->update([
            'status'      => 'reverted',
            'reverted_at' => now(),
        ]);

        $originalName = $log->originalTeacher->user->full_name_ar ?? '';

        return response()->json([
            'success' => true,
            'message' => "✅ تم إرجاع المعلم الأصلي ({$originalName}) بنجاح.",
        ]);
    }

    /**
     * إرجاع جميع التبديلات النشطة دفعة واحدة.
     */
    public function revertAll()
    {
        $activeLogs = SubstituteLog::active()->get();
        $count = 0;

        foreach ($activeLogs as $log) {
            Timetable::where('id', $log->timetable_id)
                ->update(['teacher_id' => $log->original_teacher_id]);

            $log->update([
                'status'      => 'reverted',
                'reverted_at' => now(),
            ]);
            $count++;
        }

        return response()->json([
            'success' => true,
            'message' => "✅ تم إرجاع جميع التبديلات المؤقتة ({$count} تبديل) بنجاح.",
        ]);
    }
}
