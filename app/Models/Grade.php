<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * نموذج الدرجات - Grade Model
 * 
 * يمثل درجة طالب في مادة ونوع امتحان محدد.
 * يحتوي على ثوابت نظام الدرجات ودوال حساب المعدلات.
 * يتم تسجيل جميع التغييرات تلقائياً في سجل التدقيق.
 * 
 * نظام الدرجات:
 * - الشهري الواحد: من 40 درجة
 * - مجموع الشهريات (3 امتحانات): المجموع ÷ 6 = 20 درجة كحد أقصى
 * - النهائي: من 30 درجة
 * - مجموع الفصل: 50 درجة (شهريات + نهائي)
 * - المجموع الكلي: 100 درجة (فصل أول + فصل ثاني)
 * 
 * الجدول: grades
 */
class Grade extends Model
{
    use HasFactory, LogsActivity;

    // ═══ ثوابت نظام الدرجات ═══
    const MAX_MONTHLY_EACH = 40;  // الدرجة العظمى لكل امتحان شهري
    const MAX_MONTHLY_TOTAL = 20; // الحد الأقصى لنتيجة الشهريات بعد القسمة (المجموع ÷ 6)
    const MAX_FINAL = 30;         // الدرجة العظمى للامتحان النهائي
    const MAX_SEMESTER = 50;      // الحد الأقصى لمجموع الفصل الدراسي الواحد
    const MAX_TOTAL = 100;        // الحد الأقصى للمجموع الكلي (الفصلين معاً)

    // أنواع الامتحانات المتاحة
    const EXAM_TYPES = ['monthly_1', 'monthly_2', 'monthly_3', 'final'];
    // أنواع الامتحانات الشهرية فقط (بدون النهائي)
    const MONTHLY_TYPES = ['monthly_1', 'monthly_2', 'monthly_3'];

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'student_id',     // معرّف الطالب
        'subject_id',     // معرّف المادة
        'exam_type',      // نوع الامتحان: monthly_1, monthly_2, monthly_3, final
        'grade',          // الدرجة المحصّلة
        'max_grade',      // الدرجة العظمى
        'semester',       // الفصل الدراسي: 1 أو 2
        'academic_year',  // السنة الدراسية (مثل: 2025-2026)
        'notes',          // ملاحظات إضافية
        'recorded_by',    // معرّف المعلم الذي أدخل الدرجة
    ];

    /**
     * علاقة: الدرجة ← الطالب (كثير لواحد).
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * علاقة: الدرجة ← المادة (كثير لواحد).
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * علاقة: الدرجة ← المعلم الذي سجّلها (كثير لواحد).
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'recorded_by');
    }

    /**
     * الحصول على الدرجة العظمى لنوع امتحان معين.
     * الشهري = 40، النهائي = 30.
     */
    public static function getMaxForType(string $examType): float
    {
        if (in_array($examType, self::MONTHLY_TYPES)) {
            return self::MAX_MONTHLY_EACH;
        }
        return self::MAX_FINAL;
    }

    /**
     * حساب نتيجة الشهريات لطالب في مادة وفصل معين.
     * المعادلة: (مجموع الشهريات الثلاثة) ÷ 6 = نتيجة من 20.
     * 
     * @param int $studentId معرّف الطالب
     * @param int $subjectId معرّف المادة
     * @param string $semester الفصل الدراسي
     * @param string $academicYear السنة الدراسية
     * @return float النتيجة (0 إلى 20)
     */
    public static function calculateMonthlyTotal($studentId, $subjectId, $semester, $academicYear): float
    {
        $monthlies = self::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->whereIn('exam_type', self::MONTHLY_TYPES)
            ->pluck('grade');

        if ($monthlies->isEmpty()) return 0;

        // القسمة على 6 لتحويل المجموع من 120 إلى 20
        $avg = $monthlies->sum() / 6;
        return min($avg, self::MAX_MONTHLY_TOTAL);
    }

    /**
     * حساب مجموع الفصل الدراسي (شهريات + نهائي).
     * المعادلة: نتيجة الشهريات (20) + النهائي (30) = مجموع الفصل (50).
     * 
     * @return float المجموع (0 إلى 50)
     */
    public static function calculateSemesterTotal($studentId, $subjectId, $semester, $academicYear): float
    {
        // حساب نتيجة الشهريات (من 20)
        $monthlyAvg = self::calculateMonthlyTotal($studentId, $subjectId, $semester, $academicYear);

        // جلب درجة الامتحان النهائي (من 30)
        $final = self::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->where('exam_type', 'final')
            ->value('grade') ?? 0;

        return min($monthlyAvg + $final, self::MAX_SEMESTER);
    }

    /**
     * حساب المجموع الكلي للسنة (الفصل الأول + الفصل الثاني).
     * المعادلة: فصل أول (50) + فصل ثاني (50) = 100.
     * 
     * @return float المجموع الكلي (0 إلى 100)
     */
    public static function calculateYearTotal($studentId, $subjectId, $academicYear): float
    {
        $sem1 = self::calculateSemesterTotal($studentId, $subjectId, '1', $academicYear);
        $sem2 = self::calculateSemesterTotal($studentId, $subjectId, '2', $academicYear);
        return min($sem1 + $sem2, self::MAX_TOTAL);
    }

    /**
     * الحصول على التقدير بناءً على النسبة المئوية.
     * 90%+ = ممتاز، 80%+ = جيد جداً، 70%+ = جيد، 60%+ = مقبول، أقل = ضعيف.
     */
    public static function getRating(float $percentage): string
    {
        if ($percentage >= 90) return 'ممتاز';
        if ($percentage >= 80) return 'جيد جداً';
        if ($percentage >= 70) return 'جيد';
        if ($percentage >= 60) return 'مقبول';
        return 'ضعيف';
    }

    /**
     * التحقق من نجاح الطالب في جميع المواد (50% فأكثر).
     * يعيد true إذا نجح في كل المواد، false إذا رسب بأي مادة.
     */
    public static function hasPassed($studentId, $academicYear): bool
    {
        // جلب جميع المواد التي لديه درجات فيها
        $subjects = self::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->distinct('subject_id')
            ->pluck('subject_id');

        if ($subjects->isEmpty()) return false;

        // التحقق من كل مادة (يجب أن يحصل على 50% على الأقل)
        foreach ($subjects as $subjectId) {
            $total = self::calculateYearTotal($studentId, $subjectId, $academicYear);
            if ($total < (self::MAX_TOTAL * 0.5)) {
                return false; // رسوب في هذه المادة
            }
        }
        return true;
    }

    // ═══ دوال حساب مُحسّنة (Batch Optimized) ═══

    /**
     * حساب نتيجة الشهريات من مجموعة درجات محمّلة مسبقاً (بدون استعلام إضافي).
     *
     * @param \Illuminate\Support\Collection $grades مجموعة الدرجات المحمّلة
     * @param string $semester الفصل الدراسي
     * @return float النتيجة (0 إلى 20)
     */
    public static function calculateMonthlyTotalFromCollection($grades, string $semester): float
    {
        $monthlies = $grades->filter(fn($g) => $g->semester == $semester && in_array($g->exam_type, self::MONTHLY_TYPES));
        if ($monthlies->isEmpty()) return 0;
        return min($monthlies->sum('grade') / 6, self::MAX_MONTHLY_TOTAL);
    }

    /**
     * حساب مجموع الفصل من مجموعة درجات محمّلة مسبقاً (بدون استعلام إضافي).
     *
     * @param \Illuminate\Support\Collection $grades مجموعة الدرجات المحمّلة
     * @param string $semester الفصل الدراسي
     * @return float المجموع (0 إلى 50)
     */
    public static function calculateSemesterTotalFromCollection($grades, string $semester): float
    {
        $monthlyAvg = self::calculateMonthlyTotalFromCollection($grades, $semester);
        $final = $grades->first(fn($g) => $g->semester == $semester && $g->exam_type === 'final');
        $finalGrade = $final ? $final->grade : 0;
        return min($monthlyAvg + $finalGrade, self::MAX_SEMESTER);
    }

    /**
     * حساب المجموع الكلي للسنة من مجموعة درجات محمّلة مسبقاً (بدون استعلام إضافي).
     *
     * @param \Illuminate\Support\Collection $grades مجموعة الدرجات المحمّلة
     * @return float المجموع الكلي (0 إلى 100)
     */
    public static function calculateYearTotalFromCollection($grades): float
    {
        $sem1 = self::calculateSemesterTotalFromCollection($grades, '1');
        $sem2 = self::calculateSemesterTotalFromCollection($grades, '2');
        return min($sem1 + $sem2, self::MAX_TOTAL);
    }

    /**
     * تحميل جميع درجات مجموعة طلاب لمادة معينة دفعة واحدة (استعلام واحد فقط).
     * يعيد Collection مُفهرس حسب student_id لسهولة الوصول.
     *
     * @param array $studentIds معرّفات الطلاب
     * @param int $subjectId معرّف المادة
     * @param string $academicYear السنة الدراسية
     * @return \Illuminate\Support\Collection
     */
    public static function loadAllForStudents(array $studentIds, int $subjectId, string $academicYear)
    {
        return self::whereIn('student_id', $studentIds)
            ->where('subject_id', $subjectId)
            ->where('academic_year', $academicYear)
            ->get()
            ->groupBy('student_id');
    }

    /**
     * تحميل جميع درجات مجموعة طلاب لكل المواد دفعة واحدة (استعلام واحد فقط).
     * يعيد Collection مُفهرس حسب student_id ثم subject_id.
     *
     * @param array $studentIds معرّفات الطلاب
     * @param string $academicYear السنة الدراسية
     * @return \Illuminate\Support\Collection
     */
    public static function loadAllForStudentsAllSubjects(array $studentIds, string $academicYear)
    {
        return self::whereIn('student_id', $studentIds)
            ->where('academic_year', $academicYear)
            ->get()
            ->groupBy(fn($g) => $g->student_id . '_' . $g->subject_id);
    }

    // ═══ نطاقات الاستعلام (Query Scopes) ═══

    /** تصفية حسب الفصل الدراسي */
    public function scopeForSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    /** تصفية حسب الطالب */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /** تصفية حسب السنة الدراسية */
    public function scopeForAcademicYear($query, $year)
    {
        return $query->where('academic_year', $year);
    }

    /**
     * إعدادات سجل التدقيق التلقائي.
     * يسجّل جميع التغييرات على درجات الطلاب.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "تم {$eventName} درجة");
    }
}
