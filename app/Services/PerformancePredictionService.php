<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Attendance;
use App\Models\StudentBehavior;
use App\Models\PerformancePrediction;
use App\Models\PerformanceAlert;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

/**
 * خدمة التنبؤ بالأداء الأكاديمي - PerformancePredictionService
 *
 * الخدمة الأساسية لتحليل مسار درجات الطالب والتنبؤ بتراجع مستواه.
 * تستخدم عدة عوامل لحساب مؤشر خطر (0-100):
 *   1. اتجاه الدرجات (هل يتراجع أم يتحسن؟)
 *   2. نسبة الحضور (الغياب المتكرر مؤشر سلبي)
 *   3. السلوك المدرسي (التنبيهات السلوكية)
 *   4. مقارنة بمتوسط الصف (هل هو أقل من زملائه؟)
 *
 * مستويات الخطر:
 *   - low (منخفض): 0-25
 *   - medium (متوسط): 26-50
 *   - high (عالي): 51-75
 *   - critical (حرج): 76-100
 */
class PerformancePredictionService
{
    // ═══ أوزان العوامل في حساب مؤشر الخطر ═══
    /** وزن اتجاه الدرجات (40% من المؤشر الكلي) */
    const WEIGHT_GRADE_TREND = 0.40;

    /** وزن نسبة الحضور (25% من المؤشر الكلي) */
    const WEIGHT_ATTENDANCE = 0.25;

    /** وزن السلوك المدرسي (15% من المؤشر الكلي) */
    const WEIGHT_BEHAVIOR = 0.15;

    /** وزن المقارنة بمتوسط الصف (20% من المؤشر الكلي) */
    const WEIGHT_CLASS_COMPARISON = 0.20;

    // ═══ عتبات التنبيه ═══
    /** الحد الأدنى للحضور المقبول (أقل من هذا يعتبر خطر) */
    const MIN_ATTENDANCE_PCT = 75;

    /** نسبة التراجع التي تعتبر مقلقة (أكثر من 15% تراجع) */
    const DECLINE_THRESHOLD = 15;

    /**
     * تشغيل التحليل الكامل لجميع الطلاب الفعّالين.
     * يقوم بتحليل كل طالب في كل مادة ويولّد تنبؤات ويُرسل تنبيهات.
     *
     * @return array إحصائيات عملية التحليل
     */
    public function runFullAnalysis(): array
    {
        // جلب إعدادات الفصل والسنة الدراسية الحالية
        $semester = $this->getCurrentSemester();
        $academicYear = $this->getAcademicYear();

        Log::info("بدء تحليل الأداء الأكاديمي - الفصل: {$semester} - السنة: {$academicYear}");

        // إحصائيات العملية
        $stats = [
            'total_students' => 0,      // عدد الطلاب المُحلّلين
            'predictions_created' => 0,  // عدد التنبؤات المُنشأة
            'high_risk_count' => 0,      // عدد الطلاب ذوي الخطر العالي
            'critical_count' => 0,       // عدد الطلاب في حالة حرجة
            'alerts_sent' => 0,          // عدد التنبيهات المرسلة
        ];

        // جلب جميع الطلاب الفعّالين مع صفوفهم ومواد صفوفهم
        $students = Student::where('status', 'active')
            ->with(['schoolClass.subjects', 'section'])
            ->get();

        $stats['total_students'] = $students->count();

        foreach ($students as $student) {
            // جلب المواد المخصصة لصف الطالب
            $subjects = $this->getStudentSubjects($student);

            foreach ($subjects as $subject) {
                // تحليل أداء الطالب في هذه المادة
                $result = $this->analyzeStudentSubject($student, $subject, $semester, $academicYear);

                if ($result) {
                    $stats['predictions_created']++;

                    if ($result->risk_level === 'high') {
                        $stats['high_risk_count']++;
                    } elseif ($result->risk_level === 'critical') {
                        $stats['critical_count']++;
                    }

                    // إرسال تنبيهات للمعلمين عند الخطر العالي أو الحرج
                    if (in_array($result->risk_level, ['high', 'critical'])) {
                        $alertCount = $this->sendAlerts($result, $student, $subject);
                        $stats['alerts_sent'] += $alertCount;
                    }
                }
            }
        }

        Log::info("انتهاء تحليل الأداء الأكاديمي - النتائج: " . json_encode($stats, JSON_UNESCAPED_UNICODE));

        return $stats;
    }

    /**
     * تحليل أداء طالب واحد في مادة محددة.
     * يحسب مؤشر الخطر بناءً على أربعة عوامل ويُنشئ سجل تنبؤ.
     *
     * @param Student $student الطالب المراد تحليله
     * @param Subject $subject المادة المراد تحليلها
     * @param string $semester الفصل الدراسي
     * @param string $academicYear السنة الدراسية
     * @return PerformancePrediction|null التنبؤ المُنشأ أو null إذا لم تتوفر بيانات كافية
     */
    public function analyzeStudentSubject(Student $student, Subject $subject, string $semester, string $academicYear): ?PerformancePrediction
    {
        // ── 1. تحليل اتجاه الدرجات ──
        $gradeTrendData = $this->calculateGradeTrend($student->id, $subject->id, $semester, $academicYear);

        // إذا لم تتوفر درجات كافية، لا يمكن التنبؤ
        if ($gradeTrendData['grade_count'] < 1) {
            return null;
        }

        // ── 2. تحليل نسبة الحضور ──
        $attendanceData = $this->calculateAttendanceRisk($student->id, $academicYear);

        // ── 3. تحليل السلوك ──
        $behaviorData = $this->calculateBehaviorRisk($student->id, $academicYear);

        // ── 4. المقارنة بمتوسط الصف ──
        $comparisonData = $this->calculateClassComparison($student, $subject->id, $semester, $academicYear);

        // ── حساب مؤشر الخطر المرجّح ──
        $riskScore = (int) round(
            ($gradeTrendData['risk'] * self::WEIGHT_GRADE_TREND) +
            ($attendanceData['risk'] * self::WEIGHT_ATTENDANCE) +
            ($behaviorData['risk'] * self::WEIGHT_BEHAVIOR) +
            ($comparisonData['risk'] * self::WEIGHT_CLASS_COMPARISON)
        );

        // ضمان أن المؤشر بين 0 و 100
        $riskScore = max(0, min(100, $riskScore));

        // تحديد مستوى الخطر بناءً على المؤشر
        $riskLevel = $this->getRiskLevel($riskScore);

        // تجميع العوامل المؤثرة بصيغة JSON
        $factors = [
            'grade_trend' => $gradeTrendData,
            'attendance' => $attendanceData,
            'behavior' => $behaviorData,
            'class_comparison' => $comparisonData,
        ];

        // توليد نص التنبؤ بالعربية
        $predictionText = $this->generatePredictionText($student, $subject, $riskLevel, $factors);

        // إنشاء أو تحديث سجل التنبؤ
        $prediction = PerformancePrediction::updateOrCreate(
            [
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'academic_year' => $academicYear,
                'semester' => $semester,
            ],
            [
                'risk_level' => $riskLevel,
                'risk_score' => $riskScore,
                'factors' => $factors,
                'prediction_text' => $predictionText,
                'is_acknowledged' => false,
                'acknowledged_by' => null,
                'acknowledged_at' => null,
            ]
        );

        return $prediction;
    }

    /**
     * حساب اتجاه الدرجات - هل الطالب يتراجع أم يتحسن؟
     * يقارن آخر درجتين للطالب ويحسب نسبة التغيير.
     *
     * @param int $studentId معرّف الطالب
     * @param int $subjectId معرّف المادة
     * @param string $semester الفصل الدراسي
     * @param string $academicYear السنة الدراسية
     * @return array بيانات الاتجاه ومؤشر الخطر
     */
    private function calculateGradeTrend(int $studentId, int $subjectId, string $semester, string $academicYear): array
    {
        // جلب جميع درجات الطالب في هذه المادة مرتبة من الأحدث للأقدم
        $grades = Grade::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year', $academicYear)
            ->orderBy('created_at', 'asc')
            ->get();

        $gradeCount = $grades->count();

        if ($gradeCount === 0) {
            return ['risk' => 0, 'trend' => 'no_data', 'grade_count' => 0, 'details' => 'لا توجد درجات'];
        }

        // حساب متوسط الدرجات كنسبة مئوية
        $percentages = $grades->map(function ($g) {
            $max = Grade::getMaxForType($g->exam_type);
            return $max > 0 ? ($g->grade / $max) * 100 : 0;
        });

        $avgPercentage = $percentages->avg();

        // حساب الاتجاه (مقارنة النصف الأول بالنصف الثاني)
        $risk = 0;
        $trend = 'stable';

        if ($gradeCount >= 2) {
            $half = (int) ceil($gradeCount / 2);
            $firstHalf = $percentages->take($half)->avg();
            $secondHalf = $percentages->skip($half)->avg();

            $change = $secondHalf - $firstHalf;

            if ($change < -self::DECLINE_THRESHOLD) {
                // تراجع كبير - خطر عالي
                $trend = 'declining';
                $risk = min(100, abs($change) * 2.5);
            } elseif ($change < -5) {
                // تراجع طفيف - خطر متوسط
                $trend = 'slight_decline';
                $risk = min(70, abs($change) * 2);
            } elseif ($change > 5) {
                // تحسن - لا خطر
                $trend = 'improving';
                $risk = 0;
            }
        }

        // إذا كانت الدرجة الكلية ضعيفة (أقل من 50%)، زيادة الخطر
        if ($avgPercentage < 50) {
            $risk = max($risk, 60);
            $trend = $avgPercentage < 30 ? 'very_low' : 'low';
        } elseif ($avgPercentage < 60) {
            $risk = max($risk, 40);
        }

        return [
            'risk' => $risk,
            'trend' => $trend,
            'grade_count' => $gradeCount,
            'avg_percentage' => round($avgPercentage, 1),
            'details' => $this->getTrendText($trend),
        ];
    }

    /**
     * حساب مخاطر الغياب.
     * يحلل سجلات حضور الطالب ويحسب نسبة الحضور.
     *
     * @param int $studentId معرّف الطالب
     * @param string $academicYear السنة الدراسية
     * @return array بيانات الحضور ومؤشر الخطر
     */
    private function calculateAttendanceRisk(int $studentId, string $academicYear): array
    {
        // البحث عن الطالب
        $student = Student::find($studentId);
        if (!$student) {
            return ['risk' => 0, 'attendance_pct' => 100, 'absent_days' => 0, 'details' => 'لا توجد بيانات'];
        }

        // جلب سجلات الحضور من بداية السنة الدراسية
        $attendances = Attendance::where('attendable_type', 'App\\Models\\Student')
            ->where('attendable_id', $studentId)
            ->whereYear('date', '>=', substr($academicYear, 0, 4))
            ->get();

        $totalDays = $attendances->count();

        if ($totalDays === 0) {
            return ['risk' => 0, 'attendance_pct' => 100, 'absent_days' => 0, 'total_days' => 0, 'details' => 'لا توجد سجلات حضور'];
        }

        // حساب أيام الغياب (بدون عذر)
        $absentDays = $attendances->where('status', 'absent')->count();
        $lateDays = $attendances->where('status', 'late')->count();

        // نسبة الحضور الفعلي
        $attendancePct = round((($totalDays - $absentDays) / $totalDays) * 100, 1);

        // حساب مؤشر الخطر بناءً على الحضور
        $risk = 0;
        if ($attendancePct < 60) {
            $risk = 100; // غياب كارثي
        } elseif ($attendancePct < self::MIN_ATTENDANCE_PCT) {
            $risk = (self::MIN_ATTENDANCE_PCT - $attendancePct) * 4;
        } elseif ($attendancePct < 85) {
            $risk = (85 - $attendancePct) * 2;
        }

        // إضافة خطر التأخر المتكرر
        if ($lateDays > 5) {
            $risk += min(20, $lateDays * 2);
        }

        $risk = min(100, $risk);

        return [
            'risk' => $risk,
            'attendance_pct' => $attendancePct,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'total_days' => $totalDays,
            'details' => $attendancePct < self::MIN_ATTENDANCE_PCT ? 'نسبة حضور منخفضة' : 'نسبة حضور مقبولة',
        ];
    }

    /**
     * حساب مخاطر السلوك.
     * يحلل سجلات السلوك السلبية للطالب.
     *
     * @param int $studentId معرّف الطالب
     * @param string $academicYear السنة الدراسية
     * @return array بيانات السلوك ومؤشر الخطر
     */
    private function calculateBehaviorRisk(int $studentId, string $academicYear): array
    {
        // التحقق من وجود جدول سلوك الطلاب
        if (!\Schema::hasTable('student_behavior')) {
            return [
                'risk' => 0,
                'negative_count' => 0,
                'details' => 'لا يوجد نظام سلوك'
            ];
        }

        // جلب عدد السلوكيات السلبية هذا العام
        $negativeBehaviors = StudentBehavior::where('student_id', $studentId)
            ->where('type', 'negative')
            ->whereYear('created_at', '>=', substr($academicYear, 0, 4))
            ->count();

        // حساب الخطر: كل سلوك سلبي يضيف 15 نقطة
        $risk = min(100, $negativeBehaviors * 15);

        return [
            'risk' => $risk,
            'negative_count' => $negativeBehaviors,
            'details' => $negativeBehaviors > 3 ? 'سلوكيات سلبية متكررة' : 'سلوك مقبول',
        ];
    }

    /**
     * مقارنة أداء الطالب بمتوسط أداء زملائه في الصف.
     * يكشف ما إذا كان الطالب أقل من متوسط صفه بشكل ملحوظ.
     *
     * @param Student $student الطالب
     * @param int $subjectId معرّف المادة
     * @param string $semester الفصل الدراسي
     * @param string $academicYear السنة الدراسية
     * @return array بيانات المقارنة ومؤشر الخطر
     */
    private function calculateClassComparison(Student $student, int $subjectId, string $semester, string $academicYear): array
    {
        // جلب جميع طلاب نفس الصف والشعبة
        $classmateIds = Student::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->where('status', 'active')
            ->pluck('id')
            ->toArray();

        if (count($classmateIds) < 2) {
            return ['risk' => 0, 'difference' => 0, 'details' => 'عدد طلاب غير كافٍ للمقارنة'];
        }

        // حساب متوسط درجات جميع الطلاب في المادة
        $allGrades = Grade::whereIn('student_id', $classmateIds)
            ->where('subject_id', $subjectId)
            ->where('academic_year', $academicYear)
            ->get();

        if ($allGrades->isEmpty()) {
            return ['risk' => 0, 'difference' => 0, 'details' => 'لا توجد درجات للمقارنة'];
        }

        // حساب المتوسط العام للصف
        $classAvgPercentages = $allGrades->groupBy('student_id')->map(function ($studentGrades) {
            return $studentGrades->map(function ($g) {
                $max = Grade::getMaxForType($g->exam_type);
                return $max > 0 ? ($g->grade / $max) * 100 : 0;
            })->avg();
        });

        $classAvg = $classAvgPercentages->avg();

        // درجة الطالب الحالي
        $studentAvg = $classAvgPercentages->get($student->id, 0);

        // الفرق بين الطالب ومتوسط الصف
        $difference = $studentAvg - $classAvg;

        // حساب الخطر: كل نقطة تحت المتوسط تضيف خطراً
        $risk = 0;
        if ($difference < -20) {
            $risk = min(100, abs($difference) * 2.5);
        } elseif ($difference < -10) {
            $risk = abs($difference) * 3;
        } elseif ($difference < 0) {
            $risk = abs($difference) * 1.5;
        }

        return [
            'risk' => min(100, $risk),
            'student_avg' => round($studentAvg, 1),
            'class_avg' => round($classAvg, 1),
            'difference' => round($difference, 1),
            'details' => $difference < -10 ? 'أقل من متوسط الصف بشكل ملحوظ' : 'قريب من متوسط الصف',
        ];
    }

    /**
     * تحديد مستوى الخطر بناءً على المؤشر الرقمي.
     *
     * @param int $score المؤشر (0-100)
     * @return string مستوى الخطر: low, medium, high, critical
     */
    private function getRiskLevel(int $score): string
    {
        if ($score >= 76) return 'critical';
        if ($score >= 51) return 'high';
        if ($score >= 26) return 'medium';
        return 'low';
    }

    /**
     * توليد تقرير تحليلي احترافي بالعربية بناءً على مستوى الخطر والعوامل.
     * يتضمن 3 أقسام: التشخيص، المشكلات المكتشفة، والتوصيات العلاجية.
     *
     * @param Student $student الطالب
     * @param Subject $subject المادة
     * @param string $riskLevel مستوى الخطر
     * @param array $factors العوامل المؤثرة
     * @return string نص التقرير الاحترافي
     */
    private function generatePredictionText(Student $student, Subject $subject, string $riskLevel, array $factors): string
    {
        $subjectName = $subject->name_ar ?? $subject->name_en ?? 'المادة';
        $sections = [];

        // ══════════════════════════════════════
        // القسم 1: التشخيص العام (الملخص التنفيذي)
        // ══════════════════════════════════════
        switch ($riskLevel) {
            case 'critical':
                $sections[] = "📋 التشخيص:\nتُشير بيانات الطالب إلى وضع أكاديمي حرج في مادة {$subjectName} يستوجب تدخلاً فورياً. عدة مؤشرات أساسية تُظهر تراجعاً واضحاً يتطلب خطة دعم عاجلة لتفادي الرسوب أو تفاقم الوضع.";
                break;
            case 'high':
                $sections[] = "📋 التشخيص:\nيُظهر تحليل أداء الطالب في مادة {$subjectName} وجود مؤشرات مقلقة تدل على تراجع تدريجي في المستوى الأكاديمي. يُنصح باتخاذ إجراءات وقائية قبل أن يتفاقم الوضع.";
                break;
            case 'medium':
                $sections[] = "📋 التشخيص:\nأداء الطالب في مادة {$subjectName} يحتاج إلى متابعة. توجد بعض المؤشرات التي تستحق الانتباه، وإن لم تكن بمستوى الخطر العالي حالياً إلا أنها قد تتطور إذا لم تُعالَج.";
                break;
            default:
                $sections[] = "📋 التشخيص:\nأداء الطالب في مادة {$subjectName} ضمن المعدل الطبيعي حالياً. لا تُوجد مؤشرات واضحة على تراجع أكاديمي كبير، لكن المتابعة الدورية مطلوبة للحفاظ على هذا المستوى.";
                break;
        }

        // ══════════════════════════════════════
        // القسم 2: المشكلات المكتشفة (بالتفصيل)
        // ══════════════════════════════════════
        $problems = [];

        // ── مشكلات اتجاه الدرجات ──
        if (isset($factors['grade_trend'])) {
            $gt = $factors['grade_trend'];
            $avgPct = $gt['avg_percentage'] ?? 0;
            $trend = $gt['trend'] ?? 'stable';
            $gradeCount = $gt['grade_count'] ?? 0;

            if ($trend === 'declining') {
                $problems[] = "📉 تراجع ملحوظ في الدرجات: متوسط درجات الطالب ({$avgPct}%) يُظهر انخفاضاً واضحاً مقارنةً بأدائه السابق. هذا النمط المستمر يعني أن الطالب يفقد تدريجياً القدرة على استيعاب المادة أو يعاني من عوامل خارجية تؤثر على تحصيله.";
            } elseif ($trend === 'slight_decline') {
                $problems[] = "📉 تراجع طفيف في الدرجات: لُوحظ انخفاض بسيط في مستوى الدرجات (المتوسط: {$avgPct}%). هذا التراجع قد يكون مؤقتاً لكنه يستحق المتابعة لمنع تفاقمه.";
            } elseif (in_array($trend, ['very_low', 'low'])) {
                $problems[] = "⚠️ مستوى درجات ضعيف: متوسط الدرجات ({$avgPct}%) أقل من المستوى المطلوب بشكل واضح. هذا يعني أن الطالب لا يتقن الأساسيات المطلوبة في {$subjectName} ويحتاج دعماً أكاديمياً مكثفاً.";
            } elseif ($trend === 'improving') {
                $problems[] = "✅ تحسّن في الدرجات: أداء الطالب يتحسن (المتوسط: {$avgPct}% من {$gradeCount} درجات). هذا مؤشر إيجابي يدل على استجابة الطالب للمتابعة.";
            }
        }

        // ── مشكلات الحضور ──
        if (isset($factors['attendance'])) {
            $at = $factors['attendance'];
            $attendPct = $at['attendance_pct'] ?? 100;
            $absentDays = $at['absent_days'] ?? 0;
            $lateDays = $at['late_days'] ?? 0;
            $totalDays = $at['total_days'] ?? 0;

            if ($attendPct < 60) {
                $problems[] = "🚫 غياب مزمن: نسبة الحضور ({$attendPct}%) منخفضة بشكل خطير. الطالب تغيّب {$absentDays} يوم من أصل {$totalDays}. هذا المستوى من الغياب يجعل من المستحيل تقريباً متابعة المنهج الدراسي ويؤدي حتماً لتراجع كبير في الأداء.";
            } elseif ($attendPct < 75) {
                $problems[] = "⚠️ حضور غير منتظم: نسبة الحضور ({$attendPct}%) أقل من الحد المقبول (75%). الطالب تغيّب {$absentDays} يوم من أصل {$totalDays}. الغياب المتكرر يُفقد الطالب شرح المعلم والأنشطة الصفية ويُصعّب متابعة الدروس.";
            }
            if ($lateDays > 5) {
                $problems[] = "⏰ تأخر متكرر: سُجّل {$lateDays} حالة تأخر. التأخر المتكرر يعكس عدم انضباط ويُفقد الطالب بداية الحصة وهي عادةً الجزء الأهم.";
            }
        }

        // ── مشكلات السلوك ──
        if (isset($factors['behavior'])) {
            $bh = $factors['behavior'];
            $negCount = $bh['negative_count'] ?? 0;

            if ($negCount > 5) {
                $problems[] = "🔴 سلوكيات سلبية متكررة: سُجّلت {$negCount} ملاحظات سلوكية سلبية. هذا النمط المتكرر يُشير إلى مشكلة في البيئة المحيطة بالطالب أو حاجته لدعم نفسي واجتماعي، وهو يؤثر سلباً على تركيزه وتحصيله.";
            } elseif ($negCount > 2) {
                $problems[] = "🟡 ملاحظات سلوكية: سُجّلت {$negCount} ملاحظات سلوكية تحتاج اهتمام. هذه الملاحظات قد تكون مؤشراً على تحديات يواجهها الطالب داخل أو خارج المدرسة.";
            }
        }

        // ── مشكلات المقارنة بالصف ──
        if (isset($factors['class_comparison'])) {
            $cc = $factors['class_comparison'];
            $studentAvg = $cc['student_avg'] ?? 0;
            $classAvg = $cc['class_avg'] ?? 0;
            $diff = $cc['difference'] ?? 0;

            if ($diff < -20) {
                $problems[] = "📊 فجوة كبيرة مع الصف: متوسط الطالب ({$studentAvg}%) أقل بكثير من متوسط زملائه ({$classAvg}%) بفارق " . abs($diff) . " نقطة. هذه الفجوة الكبيرة تعني أن الطالب متأخر عن أقرانه بشكل ملحوظ وقد يحتاج لخطة تعليمية فردية لسد هذا الفارق.";
            } elseif ($diff < -10) {
                $problems[] = "📊 أقل من متوسط الصف: متوسط الطالب ({$studentAvg}%) أقل من متوسط زملائه ({$classAvg}%) بفارق " . abs($diff) . " نقطة. الطالب يحتاج دعماً إضافياً ليلحق بمستوى صفه.";
            } elseif ($diff > 10) {
                $problems[] = "✅ متفوق على الصف: متوسط الطالب ({$studentAvg}%) أعلى من متوسط زملائه ({$classAvg}%) بفارق {$diff} نقطة. أداء ممتاز مقارنة بالزملاء.";
            }
        }

        if (!empty($problems)) {
            $sections[] = "🔍 المشكلات المكتشفة:\n" . implode("\n\n", $problems);
        }

        // ══════════════════════════════════════
        // القسم 3: التوصيات والحلول المقترحة
        // ══════════════════════════════════════
        $recommendations = [];

        // توصيات حسب اتجاه الدرجات
        if (isset($factors['grade_trend'])) {
            $trend = $factors['grade_trend']['trend'] ?? 'stable';
            $avgPct = $factors['grade_trend']['avg_percentage'] ?? 0;

            if (in_array($trend, ['declining', 'very_low', 'low'])) {
                $recommendations[] = "📚 تخصيص حصص تقوية في مادة {$subjectName} لتعويض القصور في الفهم الأساسي.";
                if ($avgPct < 40) {
                    $recommendations[] = "📝 إعادة تقييم مستوى الطالب في الأساسيات والبدء من النقاط التي يحتاج فيها لدعم.";
                }
                $recommendations[] = "👨‍🏫 التواصل مع معلم المادة لتحديد المواضيع التي يواجه فيها الطالب صعوبة وتكثيف الشرح فيها.";
            } elseif ($trend === 'slight_decline') {
                $recommendations[] = "📌 متابعة أداء الطالب بشكل أسبوعي في مادة {$subjectName} للكشف المبكر عن أي تراجع إضافي.";
            }
        }

        // توصيات حسب الحضور
        if (isset($factors['attendance'])) {
            $attendPct = $factors['attendance']['attendance_pct'] ?? 100;

            if ($attendPct < 75) {
                $recommendations[] = "📞 التواصل الفوري مع ولي الأمر لمعرفة أسباب الغياب المتكرر والاتفاق على خطة لتحسين الحضور.";
                $recommendations[] = "📋 تزويد الطالب بملخصات الدروس التي فاتته لتعويض الفجوة في المحتوى.";
            }
        }

        // توصيات حسب السلوك
        if (isset($factors['behavior']) && ($factors['behavior']['negative_count'] ?? 0) > 2) {
            $recommendations[] = "🤝 إحالة الطالب للمرشد الطلابي لتقييم حالته النفسية والاجتماعية وتقديم الدعم المناسب.";
            $recommendations[] = "🏠 عقد جلسة مع ولي الأمر لمناقشة السلوكيات وبناء شراكة مشتركة لتعديلها.";
        }

        // توصيات حسب المقارنة بالصف
        if (isset($factors['class_comparison']) && ($factors['class_comparison']['difference'] ?? 0) < -15) {
            $recommendations[] = "🎯 تطبيق نظام التعلم بالأقران: تكليف أحد الطلاب المتميزين بمساعدة هذا الطالب في مراجعة الدروس.";
            $recommendations[] = "📊 وضع أهداف أداء قابلة للقياس على المدى القصير (أسبوعياً) لتتبع التقدم خطوة بخطوة.";
        }

        // توصية عامة حسب مستوى الخطر
        if ($riskLevel === 'critical') {
            $recommendations[] = "🚨 عقد اجتماع عاجل يضم (المعلم + المرشد + ولي الأمر) لوضع خطة تدخل شاملة مع جدول متابعة أسبوعي.";
        } elseif ($riskLevel === 'high') {
            $recommendations[] = "📅 جدولة متابعة دورية كل أسبوعين مع المعلم لتقييم مدى التحسن وتعديل الخطة العلاجية.";
        }

        if (!empty($recommendations)) {
            $sections[] = "💡 التوصيات والحلول المقترحة:\n" . implode("\n", $recommendations);
        }

        return implode("\n\n", $sections);
    }

    /**
     * إرسال تنبيهات للمعلمين المسؤولين عن الطالب في المادة.
     * يبحث عن المعلمين المعيّنين لتدريس المادة في صف الطالب ويُنشئ لهم تنبيهات.
     *
     * @param PerformancePrediction $prediction التنبؤ
     * @param Student $student الطالب
     * @param Subject $subject المادة
     * @return int عدد التنبيهات المرسلة
     */
    private function sendAlerts(PerformancePrediction $prediction, Student $student, Subject $subject): int
    {
        $alertCount = 0;

        // البحث عن المعلمين المعيّنين لهذه المادة في صف الطالب
        $teacherIds = DB::table('teacher_subjects')
            ->where('subject_id', $subject->id)
            ->where('class_id', $student->class_id)
            ->pluck('teacher_id');

        foreach ($teacherIds as $teacherId) {
            // جلب معرّف المستخدم للمعلم
            $teacherUser = DB::table('teachers')
                ->where('id', $teacherId)
                ->value('user_id');

            if (!$teacherUser) continue;

            // التحقق من عدم وجود تنبيه مكرر لنفس التنبؤ
            $exists = PerformanceAlert::where('prediction_id', $prediction->id)
                ->where('user_id', $teacherUser)
                ->exists();

            if (!$exists) {
                // إنشاء تنبيه جديد للمعلم
                PerformanceAlert::create([
                    'prediction_id' => $prediction->id,
                    'user_id' => $teacherUser,
                    'type' => 'dashboard',
                    'is_read' => false,
                ]);

                // إرسال إشعار عبر نظام الإشعارات الداخلي
                $user = User::find($teacherUser);
                if ($user) {
                    $notificationService = new NotificationService();
                    $riskLabel = $this->getRiskLevelArabic($prediction->risk_level);
                    $notificationService->sendToUser(
                        $user,
                        "تنبيه أداء أكاديمي - {$riskLabel}",
                        "الطالب {$student->full_name_ar} في مادة {$subject->name_ar} يحتاج متابعة.",
                        'warning',
                        route('admin.predictions.index')
                    );
                }

                $alertCount++;
            }
        }

        // إرسال تنبيه للمدير أيضاً في الحالات الحرجة
        if ($prediction->risk_level === 'critical') {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $exists = PerformanceAlert::where('prediction_id', $prediction->id)
                    ->where('user_id', $admin->id)
                    ->exists();

                if (!$exists) {
                    PerformanceAlert::create([
                        'prediction_id' => $prediction->id,
                        'user_id' => $admin->id,
                        'type' => 'dashboard',
                        'is_read' => false,
                    ]);
                    $alertCount++;
                }
            }
        }

        return $alertCount;
    }

    /**
     * تحليل طالب واحد فقط في جميع مواده.
     * يُستخدم عند الحاجة لتحديث تنبؤات طالب بعينه.
     *
     * @param int $studentId معرّف الطالب
     * @return array قائمة التنبؤات المُنشأة
     */
    public function analyzeStudent(int $studentId): array
    {
        $student = Student::with('schoolClass.subjects')->findOrFail($studentId);
        $semester = $this->getCurrentSemester();
        $academicYear = $this->getAcademicYear();
        $predictions = [];

        $subjects = $this->getStudentSubjects($student);

        foreach ($subjects as $subject) {
            $prediction = $this->analyzeStudentSubject($student, $subject, $semester, $academicYear);
            if ($prediction) {
                if (in_array($prediction->risk_level, ['high', 'critical'])) {
                    $this->sendAlerts($prediction, $student, $subject);
                }
                $predictions[] = $prediction;
            }
        }

        return $predictions;
    }

    /**
     * جلب المواد المعيّنة لصف الطالب.
     *
     * @param Student $student الطالب
     * @return Collection مجموعة المواد
     */
    private function getStudentSubjects(Student $student): Collection
    {
        // جلب المواد من جدول teacher_subjects المعيّنة لصف الطالب
        $subjectIds = DB::table('teacher_subjects')
            ->where('class_id', $student->class_id)
            ->distinct()
            ->pluck('subject_id');

        return Subject::whereIn('id', $subjectIds)->get();
    }

    /**
     * الحصول على نص اتجاه الدرجات بالعربية.
     *
     * @param string $trend كود الاتجاه
     * @return string النص بالعربية
     */
    private function getTrendText(string $trend): string
    {
        return match ($trend) {
            'declining' => 'تراجع ملحوظ في الدرجات',
            'slight_decline' => 'تراجع طفيف في الدرجات',
            'improving' => 'تحسن في الدرجات',
            'stable' => 'أداء مستقر',
            'very_low' => 'مستوى ضعيف جداً',
            'low' => 'مستوى ضعيف',
            default => 'لا توجد بيانات كافية',
        };
    }

    /**
     * الحصول على مسمى مستوى الخطر بالعربية.
     *
     * @param string $level مستوى الخطر
     * @return string المسمى بالعربية
     */
    public function getRiskLevelArabic(string $level): string
    {
        return match ($level) {
            'critical' => 'حرج',
            'high' => 'عالي',
            'medium' => 'متوسط',
            'low' => 'منخفض',
            default => 'غير محدد',
        };
    }

    /**
     * جلب الفصل الدراسي الحالي من الإعدادات.
     *
     * @return string رقم الفصل
     */
    private function getCurrentSemester(): string
    {
        return Setting::where('key', 'current_semester')->value('value_ar') ?? '1';
    }

    /**
     * جلب السنة الدراسية الحالية من الإعدادات.
     *
     * @return string السنة الدراسية
     */
    private function getAcademicYear(): string
    {
        return Setting::where('key', 'academic_year')->value('value_ar') ?? date('Y');
    }
}
