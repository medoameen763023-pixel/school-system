<?php

namespace App\Services;

use App\Models\AiReport;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentBehavior;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

/**
 * خدمة توليد التقارير الذكية - AiReportService
 *
 * تولّد تقارير أداء احترافية بالعربية تلقائياً لثلاثة مستويات:
 *   1. تقرير الطالب الفردي: تحليل شامل للدرجات والحضور والسلوك مع نص تحليلي
 *   2. تقرير الصف: إحصائيات الصف، أفضل وأضعف الطلاب، توزيع التقديرات
 *   3. الملخص التنفيذي: نظرة شاملة لأداء المدرسة بالكامل للمدير
 *
 * ─── مبدأ العمل ───
 * 1. جمع البيانات الخام (درجات، حضور، سلوك)
 * 2. حساب الإحصائيات والمقارنات (التحسن/التراجع)
 * 3. توليد نص تحليلي بالعربية بناءً على القواعد والأنماط
 * 4. حفظ التقرير في قاعدة البيانات للعرض لاحقاً
 */
class AiReportService
{
    // ══════════════════════════════════════════════════════════════
    //  أسماء الأشهر بالعربية
    // ══════════════════════════════════════════════════════════════

    /**
     * قائمة أسماء الأشهر بالعربية لاستخدامها في التقارير.
     */
    private const MONTHS_AR = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
    ];

    // ══════════════════════════════════════════════════════════════
    //  1. تقرير الطالب الفردي
    // ══════════════════════════════════════════════════════════════

    /**
     * توليد تقرير شهري لطالب واحد.
     *
     * يجمع بيانات الطالب (درجات + حضور + سلوك) ويحسب التحسن/التراجع
     * ثم يولّد نصاً تحليلياً احترافياً بالعربية.
     *
     * @param Student $student الطالب المراد إنشاء تقريره
     * @param string $month الشهر بصيغة YYYY-MM
     * @param int|null $userId معرّف المستخدم الذي طلب التقرير
     * @return AiReport التقرير المُنشأ
     */
    public function generateStudentReport(Student $student, string $month, ?int $userId = null): AiReport
    {
        // جلب الإعدادات العامة (السنة الدراسية والفصل الحالي)
        $settings = Setting::getAllCached();
        $academicYear = $settings['academic_year']['ar'] ?? date('Y');
        $semester = $settings['current_semester']['ar'] ?? '1';

        // ── جمع البيانات ──
        $data = $this->collectStudentData($student, $month, $academicYear, $semester);

        // ── حساب التحسن/التراجع مقارنة بالشهر السابق ──
        $trends = $this->calculateTrends($student, $month, $academicYear, $semester);
        $data['trends'] = $trends;

        // ── توليد النص العربي ──
        $narrative = $this->buildStudentNarrative($student, $data, $month);

        // ── حفظ التقرير ──
        return AiReport::create([
            'type'          => 'student',
            'student_id'    => $student->id,
            'class_id'      => $student->class_id,
            'section_id'    => $student->section_id,
            'month'         => $month,
            'academic_year' => $academicYear,
            'semester'      => $semester,
            'content'       => $data,
            'narrative'     => $narrative,
            'generated_by'  => $userId,
        ]);
    }

    /**
     * جمع كل بيانات الطالب اللازمة للتقرير.
     *
     * يجمع: درجات المواد، نسبة الحضور، سجل السلوك، وترتيب الطالب في الصف.
     *
     * @param Student $student الطالب
     * @param string $month الشهر
     * @param string $academicYear السنة الدراسية
     * @param string $semester الفصل الدراسي
     * @return array البيانات المُجمّعة
     */
    private function collectStudentData(Student $student, string $month, string $academicYear, string $semester): array
    {
        // ── درجات المواد ──
        $grades = Grade::where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->with('subject')
            ->get();

        // تجميع الدرجات حسب المادة
        $subjectGrades = [];
        foreach ($grades as $grade) {
            $subjectName = $grade->subject->name_ar ?? $grade->subject->name ?? 'مادة';
            if (!isset($subjectGrades[$grade->subject_id])) {
                $subjectGrades[$grade->subject_id] = [
                    'name'     => $subjectName,
                    'grades'   => [],
                    'total'    => 0,
                    'max'      => 0,
                ];
            }
            $subjectGrades[$grade->subject_id]['grades'][] = [
                'type'  => $grade->exam_type ?? '',
                'grade' => $grade->grade ?? 0,
                'max'   => method_exists(Grade::class, 'getMaxForType') ? Grade::getMaxForType($grade->exam_type) : 100,
            ];
        }

        // حساب المجموع لكل مادة
        foreach ($subjectGrades as $subjectId => &$sg) {
            if (method_exists(Grade::class, 'calculateSemesterTotal')) {
                $semesterTotal = Grade::calculateSemesterTotal(
                    $student->id, $subjectId, $semester, $academicYear
                );
                $sg['semester_total'] = $semesterTotal;
                $sg['percentage'] = $semesterTotal > 0 ? round(($semesterTotal / 50) * 100, 1) : 0;
            } else {
                // حساب بديل: متوسط كل الدرجات المسجلة
                $gradeValues = array_column($sg['grades'], 'grade');
                $sg['semester_total'] = array_sum($gradeValues);
                $sg['percentage'] = count($gradeValues) > 0 ? round(array_sum($gradeValues) / count($gradeValues), 1) : 0;
            }
            $sg['rating'] = method_exists(Grade::class, 'getRating') ? Grade::getRating($sg['percentage']) : $this->getArabicRating($sg['percentage']);
        }

        // ── الحضور ──
        $monthStart = Carbon::parse($month . '-01');
        $monthEnd = $monthStart->copy()->endOfMonth();

        $attendanceRecords = Attendance::where('attendable_type', Student::class)
            ->where('attendable_id', $student->id)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        $attendanceStats = [
            'total'    => $attendanceRecords->count(),
            'present'  => $attendanceRecords->where('status', 'present')->count(),
            'absent'   => $attendanceRecords->where('status', 'absent')->count(),
            'late'     => $attendanceRecords->where('status', 'late')->count(),
            'excused'  => $attendanceRecords->where('status', 'excused')->count(),
        ];
        $attendanceStats['percentage'] = $attendanceStats['total'] > 0
            ? round(($attendanceStats['present'] / $attendanceStats['total']) * 100, 1)
            : 100;

        // ── السلوك ──
        $behaviorRecords = class_exists(StudentBehavior::class)
            ? StudentBehavior::where('student_id', $student->id)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->get()
            : collect([]);

        $behaviorStats = [
            'positive' => $behaviorRecords->where('type', 'positive')->count(),
            'negative' => $behaviorRecords->where('type', 'negative')->count(),
            'notes'    => $behaviorRecords->pluck('notes')->filter()->values()->toArray(),
        ];

        return [
            'student_name'    => $student->full_name_ar ?? '',
            'class_name'      => $student->schoolClass->name_ar ?? '',
            'section_name'    => $student->section->section_name ?? '',
            'subject_grades'  => $subjectGrades,
            'attendance'      => $attendanceStats,
            'behavior'        => $behaviorStats,
        ];
    }

    /**
     * حساب التحسن أو التراجع مقارنة بالشهر السابق.
     *
     * يقارن درجات الشهر الحالي بالشهر السابق ويحدد نسبة التغيير لكل مادة.
     *
     * @param Student $student الطالب
     * @param string $month الشهر الحالي
     * @param string $academicYear السنة الدراسية
     * @param string $semester الفصل الدراسي
     * @return array بيانات التحسن/التراجع لكل مادة
     */
    private function calculateTrends(Student $student, string $month, string $academicYear, string $semester): array
    {
        $currentMonth = Carbon::parse($month . '-01');
        $prevMonth = $currentMonth->copy()->subMonth();

        // درجات الشهر الحالي
        $currentGrades = Grade::where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->whereMonth('created_at', $currentMonth->month)
            ->whereYear('created_at', $currentMonth->year)
            ->get()
            ->groupBy('subject_id');

        // درجات الشهر السابق
        $prevGrades = Grade::where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->whereMonth('created_at', $prevMonth->month)
            ->whereYear('created_at', $prevMonth->year)
            ->get()
            ->groupBy('subject_id');

        $trends = [];
        foreach ($currentGrades as $subjectId => $currentSubjectGrades) {
            $currentAvg = $currentSubjectGrades->avg('grade');
            $prevSubjectGrades = $prevGrades->get($subjectId);

            if ($prevSubjectGrades && $prevSubjectGrades->count() > 0) {
                $prevAvg = $prevSubjectGrades->avg('grade');
                $change = $currentAvg - $prevAvg;
                $changePercent = $prevAvg > 0 ? round(($change / $prevAvg) * 100, 1) : 0;

                $trends[$subjectId] = [
                    'current_avg'    => round($currentAvg, 1),
                    'previous_avg'   => round($prevAvg, 1),
                    'change'         => round($change, 1),
                    'change_percent' => $changePercent,
                    'direction'      => $change > 0 ? 'improving' : ($change < 0 ? 'declining' : 'stable'),
                ];
            } else {
                $trends[$subjectId] = [
                    'current_avg'    => round($currentAvg, 1),
                    'previous_avg'   => null,
                    'change'         => null,
                    'change_percent' => null,
                    'direction'      => 'new',
                ];
            }
        }

        return $trends;
    }

    /**
     * بناء النص التحليلي العربي لتقرير الطالب.
     *
     * يولّد تقريراً من عدة فقرات:
     *   1. مقدمة عن الطالب والفترة
     *   2. تحليل الأداء الأكاديمي (لكل مادة)
     *   3. تحليل الحضور
     *   4. ملاحظات السلوك
     *   5. التوصيات
     *
     * @param Student $student الطالب
     * @param array $data البيانات المجمّعة
     * @param string $month الشهر
     * @return string النص التحليلي الكامل
     */
    private function buildStudentNarrative(Student $student, array $data, string $month): string
    {
        $monthNum = (int) Carbon::parse($month . '-01')->format('m');
        $monthName = self::MONTHS_AR[$monthNum] ?? $month;
        $studentName = $student->full_name_ar ?? '';

        $lines = [];

        // ── المقدمة ──
        $lines[] = '╔══════════════════════════════════════════════════╗';
        $lines[] = '║         📋 تقرير الأداء الشهري للطالب           ║';
        $lines[] = '╚══════════════════════════════════════════════════╝';
        $lines[] = '';
        $lines[] = "👤 اسم الطالب: {$studentName}";
        $lines[] = "🏫 الصف: {$data['class_name']} — الشعبة: {$data['section_name']}";
        $lines[] = "📅 الفترة: شهر {$monthName}";
        $lines[] = str_repeat('━', 50);
        $lines[] = '';

        // ── تحليل الأداء الأكاديمي ──
        $lines[] = '📚 الأداء الأكاديمي:';

        if (empty($data['subject_grades'])) {
            $lines[] = 'لا توجد درجات مسجّلة لهذا الشهر.';
        } else {
            // حساب المتوسط العام
            $allPercentages = array_column($data['subject_grades'], 'percentage');
            $overallAvg = count($allPercentages) > 0 ? round(array_sum($allPercentages) / count($allPercentages), 1) : 0;

            // وصف المستوى العام
            if ($overallAvg >= 90) {
                $lines[] = "أداء {$studentName} العام ممتاز بنسبة {$overallAvg}%. يُظهر تفوقاً واضحاً في أغلب المواد.";
            } elseif ($overallAvg >= 80) {
                $lines[] = "أداء {$studentName} العام جيد جداً بنسبة {$overallAvg}%. يُظهر مستوى متقدماً في معظم المواد.";
            } elseif ($overallAvg >= 70) {
                $lines[] = "أداء {$studentName} العام جيد بنسبة {$overallAvg}%. هناك مجال للتحسن في بعض المواد.";
            } elseif ($overallAvg >= 60) {
                $lines[] = "أداء {$studentName} العام مقبول بنسبة {$overallAvg}%. يحتاج إلى مزيد من الجهد والمتابعة.";
            } else {
                $lines[] = "⚠️ أداء {$studentName} العام ضعيف بنسبة {$overallAvg}%. يحتاج إلى تدخل عاجل ومتابعة مكثفة.";
            }
            $lines[] = '';

            // تحليل كل مادة
            foreach ($data['subject_grades'] as $subjectId => $sg) {
                $emoji = $sg['percentage'] >= 80 ? '✅' : ($sg['percentage'] >= 60 ? '📊' : '⚠️');
                $line = "  {$emoji} {$sg['name']}: {$sg['percentage']}% ({$sg['rating']})";

                // إضافة التحسن/التراجع إن وُجد
                $trend = $data['trends'][$subjectId] ?? null;
                if ($trend && $trend['direction'] !== 'new' && $trend['change_percent'] !== null) {
                    if ($trend['direction'] === 'improving') {
                        $line .= " — تحسّن ملحوظ (+{$trend['change_percent']}%)";
                    } elseif ($trend['direction'] === 'declining') {
                        $line .= " — تراجع ({$trend['change_percent']}%)";
                    } else {
                        $line .= " — مستقر";
                    }
                }

                $lines[] = $line;
            }
            $lines[] = '';

            // المواد الأقوى والأضعف
            $sorted = $data['subject_grades'];
            uasort($sorted, fn($a, $b) => $b['percentage'] <=> $a['percentage']);
            $best = reset($sorted);
            $worst = end($sorted);

            if (count($sorted) > 1 && $best['name'] !== $worst['name']) {
                $lines[] = "🏆 أقوى مادة: {$best['name']} ({$best['percentage']}%)";
                $lines[] = "📉 أضعف مادة: {$worst['name']} ({$worst['percentage']}%)";
                $lines[] = '';
            }
        }

        // ── تحليل الحضور ──
        $att = $data['attendance'];
        $lines[] = '📅 الحضور والانضباط:';
        if ($att['total'] === 0) {
            $lines[] = 'لا توجد سجلات حضور لهذا الشهر.';
        } else {
            $lines[] = "  إجمالي الأيام: {$att['total']} — حاضر: {$att['present']} — غائب: {$att['absent']} — متأخر: {$att['late']} — معذور: {$att['excused']}";
            $lines[] = "  نسبة الحضور: {$att['percentage']}%";

            if ($att['percentage'] >= 95) {
                $lines[] = '  ✅ انضباط ممتاز في الحضور.';
            } elseif ($att['percentage'] >= 80) {
                $lines[] = '  📊 الحضور جيد مع بعض الغيابات. يُنصح بالمتابعة.';
            } else {
                $lines[] = '  ⚠️ نسبة غياب مرتفعة تؤثر سلباً على التحصيل. يجب التواصل مع ولي الأمر.';
            }
        }
        $lines[] = '';

        // ── السلوك ──
        $beh = $data['behavior'];
        if ($beh['positive'] > 0 || $beh['negative'] > 0) {
            $lines[] = '🎯 السلوك:';
            $lines[] = "  إيجابي: {$beh['positive']} | سلبي: {$beh['negative']}";
            if ($beh['negative'] > $beh['positive']) {
                $lines[] = '  ⚠️ يلاحظ وجود سلوكيات سلبية أكثر من الإيجابية. يُنصح بالتوجيه والإرشاد.';
            } elseif ($beh['positive'] > 0) {
                $lines[] = '  ✅ سلوك إيجابي يستحق التشجيع.';
            }
            $lines[] = '';
        }

        // ── التوصيات ──
        $lines[] = '💡 التوصيات:';
        $recommendations = $this->generateRecommendations($data);
        foreach ($recommendations as $i => $rec) {
            $lines[] = '  ' . ($i + 1) . ". {$rec}";
        }

        return implode("\n", $lines);
    }

    /**
     * توليد التوصيات بناءً على بيانات الطالب.
     *
     * @param array $data بيانات الطالب المجمّعة
     * @return array قائمة التوصيات
     */
    private function generateRecommendations(array $data): array
    {
        $recs = [];

        // توصيات أكاديمية
        foreach ($data['subject_grades'] as $subjectId => $sg) {
            if ($sg['percentage'] < 50) {
                $recs[] = "مراجعة مكثفة لمادة {$sg['name']} — المستوى حرج ويتطلب تدخلاً عاجلاً.";
            } elseif ($sg['percentage'] < 60) {
                $recs[] = "التركيز على تحسين مادة {$sg['name']} عبر حصص تقوية أو واجبات إضافية.";
            }

            // إذا كان هناك تراجع
            $trend = $data['trends'][$subjectId] ?? null;
            if ($trend && $trend['direction'] === 'declining' && abs($trend['change_percent']) > 10) {
                $recs[] = "متابعة سبب التراجع في {$sg['name']} (انخفض {$trend['change_percent']}% عن الشهر السابق).";
            }
        }

        // توصيات الحضور
        if ($data['attendance']['percentage'] < 80) {
            $recs[] = 'التواصل مع ولي الأمر بشأن الغياب المتكرر ومعرفة الأسباب.';
        }
        if ($data['attendance']['late'] > 3) {
            $recs[] = 'معالجة مشكلة التأخر المتكرر (أكثر من 3 مرات هذا الشهر).';
        }

        // توصيات السلوك
        if ($data['behavior']['negative'] > 3) {
            $recs[] = 'جلسة إرشادية مع المرشد الطلابي لمعالجة السلوكيات السلبية المتكررة.';
        }

        // توصية إيجابية إذا كان كل شيء ممتاز
        if (empty($recs)) {
            $recs[] = 'تشجيع الطالب على الاستمرار بنفس المستوى المتميز.';
            $recs[] = 'يمكن ترشيحه للمشاركة في أنشطة إثرائية وبرامج الموهوبين.';
        }

        return $recs;
    }

    // ══════════════════════════════════════════════════════════════
    //  2. تقرير الصف الكامل
    // ══════════════════════════════════════════════════════════════

    /**
     * توليد تقرير أداء صف كامل.
     *
     * يجمع بيانات جميع طلاب الصف ويحسب الإحصائيات:
     *   - متوسط الدرجات لكل مادة
     *   - نسبة النجاح والرسوب
     *   - أفضل وأضعف 5 طلاب
     *   - توزيع التقديرات
     *
     * @param int $classId معرّف الصف
     * @param int $sectionId معرّف الشعبة
     * @param string $month الشهر
     * @param int|null $userId معرّف المستخدم
     * @return AiReport التقرير المُنشأ
     */
    public function generateClassReport(int $classId, int $sectionId, string $month, ?int $userId = null): AiReport
    {
        $settings = Setting::getAllCached();
        $academicYear = $settings['academic_year']['ar'] ?? date('Y');
        $semester = $settings['current_semester']['ar'] ?? '1';

        // جلب طلاب الصف
        $students = Student::where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('status', 'active')
            ->with(['user', 'schoolClass', 'section'])
            ->get();

        $class = SchoolClass::find($classId);
        $section = Section::find($sectionId);

        // جمع المواد المقررة على هذا الصف
        $subjectIds = DB::table('teacher_subjects')
            ->where('class_id', $classId)
            ->pluck('subject_id')
            ->unique();
        $subjects = Subject::whereIn('id', $subjectIds)->get();

        $data = [
            'class_name'     => $class->name_ar ?? '',
            'section_name'   => $section->section_name ?? '',
            'student_count'  => $students->count(),
            'subjects'       => [],
            'top_students'   => [],
            'weak_students'  => [],
            'rating_dist'    => ['ممتاز' => 0, 'جيد جداً' => 0, 'جيد' => 0, 'مقبول' => 0, 'ضعيف' => 0],
        ];

        // ── حساب متوسط كل مادة ──
        $studentTotals = []; // لحساب الترتيب العام
        foreach ($subjects as $subject) {
            $subjectData = ['name' => $subject->name_ar ?? $subject->name, 'grades' => [], 'avg' => 0, 'pass_count' => 0, 'fail_count' => 0];

            foreach ($students as $student) {
                $semTotal = Grade::calculateSemesterTotal($student->id, $subject->id, $semester, $academicYear);
                $pct = $semTotal > 0 ? round(($semTotal / 50) * 100, 1) : 0;
                $subjectData['grades'][] = $pct;

                if ($pct >= 50) {
                    $subjectData['pass_count']++;
                } else {
                    $subjectData['fail_count']++;
                }

                // تجميع إجمالي الطالب
                if (!isset($studentTotals[$student->id])) {
                    $studentTotals[$student->id] = ['name' => $student->full_name_ar, 'total' => 0, 'count' => 0];
                }
                $studentTotals[$student->id]['total'] += $pct;
                $studentTotals[$student->id]['count']++;
            }

            $subjectData['avg'] = count($subjectData['grades']) > 0
                ? round(array_sum($subjectData['grades']) / count($subjectData['grades']), 1) : 0;
            $data['subjects'][$subject->id] = $subjectData;
        }

        // ── حساب متوسطات الطلاب وتصنيفهم ──
        foreach ($studentTotals as $sid => &$st) {
            $st['avg'] = $st['count'] > 0 ? round($st['total'] / $st['count'], 1) : 0;
            $rating = Grade::getRating($st['avg']);
            $data['rating_dist'][$rating] = ($data['rating_dist'][$rating] ?? 0) + 1;
        }

        // ── ترتيب الطلاب (أعلى 5 وأدنى 5) ──
        uasort($studentTotals, fn($a, $b) => $b['avg'] <=> $a['avg']);
        $data['top_students'] = array_slice($studentTotals, 0, 5, true);
        $data['weak_students'] = array_slice(array_reverse($studentTotals, true), 0, 5, true);

        // ── الحضور العام للصف ──
        $monthStart = Carbon::parse($month . '-01');
        $monthEnd = $monthStart->copy()->endOfMonth();
        $classAttendance = Attendance::where('attendable_type', Student::class)
            ->whereIn('attendable_id', $students->pluck('id'))
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $totalAttendance = array_sum($classAttendance);
        $data['attendance'] = [
            'present'    => $classAttendance['present'] ?? 0,
            'absent'     => $classAttendance['absent'] ?? 0,
            'late'       => $classAttendance['late'] ?? 0,
            'percentage' => $totalAttendance > 0 ? round((($classAttendance['present'] ?? 0) / $totalAttendance) * 100, 1) : 100,
        ];

        // ── توليد النص ──
        $narrative = $this->buildClassNarrative($data, $month);

        return AiReport::create([
            'type'          => 'class',
            'class_id'      => $classId,
            'section_id'    => $sectionId,
            'month'         => $month,
            'academic_year' => $academicYear,
            'semester'      => $semester,
            'content'       => $data,
            'narrative'     => $narrative,
            'generated_by'  => $userId,
        ]);
    }

    /**
     * بناء النص التحليلي العربي لتقرير الصف.
     *
     * @param array $data بيانات الصف المجمّعة
     * @param string $month الشهر
     * @return string النص التحليلي
     */
    private function buildClassNarrative(array $data, string $month): string
    {
        $monthNum = (int) Carbon::parse($month . '-01')->format('m');
        $monthName = self::MONTHS_AR[$monthNum] ?? $month;

        $lines = [];
        $lines[] = '╔══════════════════════════════════════════════════╗';
        $lines[] = '║           📋 تقرير أداء الصف الدراسي            ║';
        $lines[] = '╚══════════════════════════════════════════════════╝';
        $lines[] = '';
        $lines[] = "🏫 الصف: {$data['class_name']} — الشعبة: {$data['section_name']}";
        $lines[] = "📅 الفترة: شهر {$monthName}";
        $lines[] = "👥 عدد الطلاب: {$data['student_count']}";
        $lines[] = str_repeat('━', 50);
        $lines[] = '';

        // ── أداء المواد ──
        $lines[] = '📚 متوسط الأداء لكل مادة:';
        foreach ($data['subjects'] as $sd) {
            $emoji = $sd['avg'] >= 80 ? '✅' : ($sd['avg'] >= 60 ? '📊' : '⚠️');
            $passRate = ($sd['pass_count'] + $sd['fail_count']) > 0
                ? round(($sd['pass_count'] / ($sd['pass_count'] + $sd['fail_count'])) * 100) : 0;
            $lines[] = "  {$emoji} {$sd['name']}: متوسط {$sd['avg']}% — نسبة النجاح: {$passRate}% ({$sd['pass_count']} ناجح / {$sd['fail_count']} راسب)";
        }
        $lines[] = '';

        // ── أفضل الطلاب ──
        $lines[] = '🏆 أفضل 5 طلاب:';
        $rank = 1;
        foreach ($data['top_students'] as $ts) {
            $lines[] = "  {$rank}. {$ts['name']} — {$ts['avg']}%";
            $rank++;
        }
        $lines[] = '';

        // ── الطلاب الأضعف ──
        $lines[] = '⚠️ الطلاب الذين يحتاجون متابعة:';
        foreach ($data['weak_students'] as $ws) {
            if ($ws['avg'] < 60) {
                $lines[] = "  • {$ws['name']} — {$ws['avg']}%";
            }
        }
        $lines[] = '';

        // ── توزيع التقديرات ──
        $lines[] = '📊 توزيع التقديرات:';
        foreach ($data['rating_dist'] as $rating => $count) {
            if ($count > 0) {
                $bar = str_repeat('█', min($count, 20));
                $lines[] = "  {$rating}: {$bar} ({$count})";
            }
        }
        $lines[] = '';

        // ── الحضور ──
        $lines[] = "📅 الحضور العام: {$data['attendance']['percentage']}%";
        if ($data['attendance']['percentage'] < 85) {
            $lines[] = '  ⚠️ نسبة الحضور منخفضة. يُنصح بمتابعة الطلاب المتغيبين.';
        }

        return implode("\n", $lines);
    }

    // ══════════════════════════════════════════════════════════════
    //  3. الملخص التنفيذي للمدير
    // ══════════════════════════════════════════════════════════════

    /**
     * توليد ملخص تنفيذي شامل عن أداء المدرسة.
     *
     * يجمع إحصائيات على مستوى المدرسة بالكامل:
     *   - عدد الطلاب والصفوف
     *   - متوسط الأداء العام
     *   - نسبة الحضور
     *   - الصفوف الأفضل والأضعف
     *   - تنبيهات مهمة
     *
     * @param string $month الشهر
     * @param int|null $userId معرّف المستخدم
     * @return AiReport التقرير المُنشأ
     */
    public function generateExecutiveReport(string $month, ?int $userId = null): AiReport
    {
        $settings = Setting::getAllCached();
        $academicYear = $settings['academic_year']['ar'] ?? date('Y');
        $semester = $settings['current_semester']['ar'] ?? '1';

        $monthStart = Carbon::parse($month . '-01');
        $monthEnd = $monthStart->copy()->endOfMonth();

        // ── إحصائيات عامة ──
        $totalStudents = Student::where('status', 'active')->count();
        $totalClasses = SchoolClass::count();

        // ── الحضور العام ──
        $attendanceAll = Attendance::where('attendable_type', Student::class)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        $totalAtt = array_sum($attendanceAll);
        $presentPct = $totalAtt > 0 ? round((($attendanceAll['present'] ?? 0) / $totalAtt) * 100, 1) : 0;

        // ── أداء كل صف ──
        $classPerformance = [];
        $classes = SchoolClass::with('sections')->get();

        foreach ($classes as $class) {
            foreach ($class->sections as $section) {
                $classStudents = Student::where('class_id', $class->id)
                    ->where('section_id', $section->id)
                    ->where('status', 'active')
                    ->pluck('id');

                if ($classStudents->isEmpty()) continue;

                // متوسط درجات الصف
                $allGrades = Grade::whereIn('student_id', $classStudents)
                    ->where('academic_year', $academicYear)
                    ->where('semester', $semester)
                    ->get();

                $avgGrade = $allGrades->count() > 0
                    ? round(($allGrades->avg('grade') / 40) * 100, 1)
                    : 0;

                // حضور الصف
                $classAtt = Attendance::where('attendable_type', Student::class)
                    ->whereIn('attendable_id', $classStudents)
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->get();
                $classPresent = $classAtt->where('status', 'present')->count();
                $classTotalAtt = $classAtt->count();
                $classAttPct = $classTotalAtt > 0 ? round(($classPresent / $classTotalAtt) * 100, 1) : 0;

                $classPerformance[] = [
                    'class'         => $class->name_ar,
                    'section'       => $section->section_name,
                    'student_count' => $classStudents->count(),
                    'avg_grade'     => $avgGrade,
                    'attendance'    => $classAttPct,
                ];
            }
        }

        // ترتيب حسب المتوسط
        usort($classPerformance, fn($a, $b) => $b['avg_grade'] <=> $a['avg_grade']);

        // ── تنبيهات ──
        $alerts = [];
        if ($presentPct < 85) {
            $alerts[] = "⚠️ نسبة الحضور العامة ({$presentPct}%) أقل من المعيار (85%).";
        }
        foreach ($classPerformance as $cp) {
            if ($cp['avg_grade'] < 50) {
                $alerts[] = "⚠️ الصف {$cp['class']} - {$cp['section']} متوسط أداؤه ضعيف ({$cp['avg_grade']}%).";
            }
        }

        $data = [
            'total_students'    => $totalStudents,
            'total_classes'     => $totalClasses,
            'attendance'        => ['present_pct' => $presentPct, 'absent' => $attendanceAll['absent'] ?? 0],
            'class_performance' => $classPerformance,
            'alerts'            => $alerts,
        ];

        $narrative = $this->buildExecutiveNarrative($data, $month);

        return AiReport::create([
            'type'          => 'executive',
            'month'         => $month,
            'academic_year' => $academicYear,
            'semester'      => $semester,
            'content'       => $data,
            'narrative'     => $narrative,
            'generated_by'  => $userId,
        ]);
    }

    /**
     * بناء النص التحليلي العربي للملخص التنفيذي.
     *
     * @param array $data بيانات المدرسة
     * @param string $month الشهر
     * @return string النص التحليلي
     */
    private function buildExecutiveNarrative(array $data, string $month): string
    {
        $monthNum = (int) Carbon::parse($month . '-01')->format('m');
        $monthName = self::MONTHS_AR[$monthNum] ?? $month;

        $lines = [];
        $lines[] = '╔══════════════════════════════════════════════════╗';
        $lines[] = '║      📋 الملخص التنفيذي — أداء المدرسة          ║';
        $lines[] = '╚══════════════════════════════════════════════════╝';
        $lines[] = '';
        $lines[] = "📅 الفترة: شهر {$monthName}";
        $lines[] = str_repeat('━', 50);
        $lines[] = '';

        // ── نظرة عامة ──
        $lines[] = '🏫 نظرة عامة:';
        $lines[] = "  • عدد الطلاب الفعّالين: {$data['total_students']}";
        $lines[] = "  • عدد الصفوف: {$data['total_classes']}";
        $lines[] = "  • نسبة الحضور العامة: {$data['attendance']['present_pct']}%";
        $lines[] = '';

        // ── أداء الصفوف ──
        $lines[] = '📊 أداء الصفوف (مرتبة من الأفضل):';
        foreach ($data['class_performance'] as $i => $cp) {
            $emoji = $cp['avg_grade'] >= 80 ? '🟢' : ($cp['avg_grade'] >= 60 ? '🟡' : '🔴');
            $lines[] = "  {$emoji} {$cp['class']} - {$cp['section']}: متوسط {$cp['avg_grade']}% | حضور {$cp['attendance']}% | {$cp['student_count']} طالب";
        }
        $lines[] = '';

        // ── تنبيهات ──
        if (!empty($data['alerts'])) {
            $lines[] = '🚨 تنبيهات مهمة:';
            foreach ($data['alerts'] as $alert) {
                $lines[] = "  {$alert}";
            }
            $lines[] = '';
        }

        // ── التوصيات ──
        $lines[] = '💡 التوصيات:';
        if ($data['attendance']['present_pct'] < 85) {
            $lines[] = '  1. تفعيل نظام المتابعة اليومية للغياب.';
        }
        $weakClasses = array_filter($data['class_performance'], fn($c) => $c['avg_grade'] < 60);
        if (count($weakClasses) > 0) {
            $lines[] = '  2. عقد اجتماع مع معلمي الصفوف ذات الأداء المنخفض لوضع خطط تحسين.';
        }
        $lines[] = '  3. تكريم الصفوف والطلاب المتميزين لتحفيز الآخرين.';

        return implode("\n", $lines);
    }

    // ══════════════════════════════════════════════════════════════
    //  مساعدات (Helpers)
    // ══════════════════════════════════════════════════════════════

    /**
     * تحديد التقدير بالعربية لنسبة معينة (احتياطي).
     *
     * @param float $percentage النسبة المئوية
     * @return string التقدير بالعربية
     */
    private function getArabicRating(float $percentage): string
    {
        if ($percentage >= 90) return 'ممتاز';
        if ($percentage >= 80) return 'جيد جداً';
        if ($percentage >= 70) return 'جيد';
        if ($percentage >= 60) return 'مقبول';
        return 'ضعيف';
    }

    // ══════════════════════════════════════════════════════════════
    //  4. توليد تقارير جماعية
    // ══════════════════════════════════════════════════════════════

    /**
     * توليد تقارير لجميع طلاب صف معين.
     *
     * @param int $classId معرّف الصف
     * @param int $sectionId معرّف الشعبة
     * @param string $month الشهر
     * @param int|null $userId معرّف المستخدم
     * @return array عدد التقارير المولّدة
     */
    public function batchGenerateStudentReports(int $classId, int $sectionId, string $month, ?int $userId = null): array
    {
        $students = Student::where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('status', 'active')
            ->get();

        $generated = 0;
        $errors = 0;

        foreach ($students as $student) {
            try {
                $this->generateStudentReport($student, $month, $userId);
                $generated++;
            } catch (\Exception $e) {
                Log::error("فشل توليد تقرير الطالب {$student->id}: " . $e->getMessage());
                $errors++;
            }
        }

        return [
            'total'     => $students->count(),
            'generated' => $generated,
            'errors'    => $errors,
        ];
    }
}
