<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\TimetableGeneration;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

/**
 * خدمة توليد الجداول الذكي - SmartTimetableService
 *
 * خوارزمية ذكية لتوليد جدول الحصص الأسبوعي تلقائياً مع مراعاة:
 *   1. عدم تضارب القاعات - نفس القاعة لا تُستخدم في نفس الوقت
 *   2. عدم تضارب المعلمين - المعلم لا يُعيّن في حصتين متزامنتين
 *   3. عدم تضارب الشُعب - الشعبة لا يكون لها حصتان في نفس الوقت
 *   4. توزيع عادل لحصص المعلمين - تقريب عدد حصص كل معلم لبعضها
 *   5. تجنب الحصص المتتالية المرهقة - الحد من الحصص المتتالية لكل معلم
 *   6. تنويع المواد خلال اليوم - عدم تكرار نفس المادة بشكل متتالي
 *
 * الخوارزمية تعمل بطريقة الجدولة الجشعة (Greedy) مع تقنيات التحسين:
 *   - المرحلة 1: توزيع أولي باستخدام الخوارزمية الجشعة
 *   - المرحلة 2: تحسين عبر التبديل المحلي (Local Swap) لتقليل التضاربات
 *   - المرحلة 3: التحقق النهائي من عدم وجود أي تعارض
 */
class SmartTimetableService
{
    // ═══ إعدادات افتراضية للجدول ═══

    /** عدد الحصص في اليوم الواحد */
    protected int $periodsPerDay = 7;

    /** أيام العمل (1=أحد، 2=إثنين، ...، 5=خميس) */
    protected array $workDays = [1, 2, 3, 4, 5];

    /** الحد الأقصى للحصص المتتالية لمعلم واحد */
    protected int $maxConsecutivePeriods = 3;

    /** أوقات الحصص الافتراضية (بداية ونهاية كل حصة) */
    protected array $periodTimes = [
        1 => ['start' => '07:30', 'end' => '08:15'],
        2 => ['start' => '08:20', 'end' => '09:05'],
        3 => ['start' => '09:10', 'end' => '09:55'],
        4 => ['start' => '10:10', 'end' => '10:55'],
        5 => ['start' => '11:00', 'end' => '11:45'],
        6 => ['start' => '11:50', 'end' => '12:35'],
        7 => ['start' => '12:40', 'end' => '13:25'],
    ];

    /** القاعات المتاحة */
    protected array $rooms = [];

    /** الفصل الدراسي الحالي */
    protected string $semester;

    /** السنة الدراسية الحالية */
    protected string $academicYear;

    /**
     * ═══ خريطة الجدول الداخلية ═══
     * مصفوفة ثلاثية الأبعاد: [يوم][حصة] = قائمة التعيينات
     * كل تعيين يحتوي على: class_id, section_id, subject_id, teacher_id, room
     */
    protected array $schedule = [];

    /**
     * ═══ خرائط التتبع لمنع التضاربات ═══
     *
     * تتبع انشغال المعلم: [teacher_id][day][period] = true/false
     * تتبع انشغال الشعبة: [section_id][day][period] = true/false
     * تتبع انشغال القاعة: [room][day][period] = true/false
     */
    protected array $teacherBusy = [];
    protected array $sectionBusy = [];
    protected array $roomBusy = [];

    /** عدد حصص كل معلم (للتوزيع العادل) */
    protected array $teacherLoad = [];

    /** إحصائيات التوليد */
    protected array $stats = [];

    /**
     * تهيئة الخدمة بالإعدادات المخصصة.
     *
     * @param array $config إعدادات تخصيص الجدول
     */
    public function configure(array $config = []): self
    {
        // تطبيق الإعدادات المخصصة (إن وُجدت)
        if (isset($config['periods_per_day'])) {
            $this->periodsPerDay = (int) $config['periods_per_day'];
        }
        if (isset($config['work_days'])) {
            $this->workDays = $config['work_days'];
        }
        if (isset($config['max_consecutive'])) {
            $this->maxConsecutivePeriods = (int) $config['max_consecutive'];
        }
        if (isset($config['rooms']) && !empty($config['rooms'])) {
            $this->rooms = $config['rooms'];
        }
        if (isset($config['period_times'])) {
            $this->periodTimes = $config['period_times'];
        }

        // جلب إعدادات الفصل والسنة الدراسية
        $this->semester = $config['semester'] ?? Setting::where('key', 'current_semester')->value('value_ar') ?? '1';
        $this->academicYear = $config['academic_year'] ?? Setting::where('key', 'academic_year')->value('value_ar') ?? date('Y');

        return $this;
    }

    /**
     * توليد الجدول الذكي - الدالة الرئيسية.
     * تُنشئ سجل عملية التوليد ثم تشغّل الخوارزمية.
     *
     * @param string $name اسم عملية التوليد
     * @param int $userId معرّف المستخدم الذي طلب التوليد
     * @param array $config إعدادات مخصصة
     * @return TimetableGeneration نتيجة عملية التوليد
     */
    public function generate(string $name, int $userId, array $config = []): TimetableGeneration
    {
        // تهيئة الإعدادات
        $this->configure($config);

        // إنشاء سجل عملية التوليد
        $generation = TimetableGeneration::create([
            'name' => $name,
            'semester' => $this->semester,
            'academic_year' => $this->academicYear,
            'status' => 'generating',
            'config' => $config,
            'generated_by' => $userId,
        ]);

        Log::info("بدء توليد الجدول الذكي: {$name}");

        try {
            $startTime = microtime(true);

            // ── المرحلة 1: جمع البيانات المطلوبة ──
            $requirements = $this->gatherRequirements();

            if (empty($requirements)) {
                throw new \Exception('لا توجد تعيينات مواد/معلمين. يرجى تعيين المواد للمعلمين أولاً.');
            }

            // ── المرحلة 2: تهيئة الجدول الفارغ ──
            $this->initializeSchedule();

            // ── المرحلة 3: التوزيع الأولي (خوارزمية جشعة) ──
            $this->greedyAssignment($requirements);

            // ── المرحلة 4: التحسين (تبديل محلي) ──
            $this->localOptimization();

            // ── المرحلة 5: حساب الإحصائيات ──
            $elapsedMs = round((microtime(true) - $startTime) * 1000);
            $this->calculateStats($elapsedMs);

            // حفظ النتائج
            $generation->update([
                'status' => 'completed',
                'generated_data' => $this->schedule,
                'stats' => $this->stats,
            ]);

            Log::info("اكتمل توليد الجدول الذكي بنجاح - الوقت: {$elapsedMs}ms");

        } catch (\Exception $e) {
            Log::error("فشل توليد الجدول الذكي: " . $e->getMessage());

            $generation->update([
                'status' => 'failed',
                'error_log' => $e->getMessage(),
            ]);
        }

        return $generation;
    }

    /**
     * جمع متطلبات الجدول من قاعدة البيانات.
     * يجلب جميع تعيينات المعلمين للمواد في الصفوف والشُعب.
     *
     * @return array قائمة المتطلبات [class_id, section_id, subject_id, teacher_id, periods_needed]
     */
    private function gatherRequirements(): array
    {
        $requirements = [];

        // جلب جميع تعيينات المعلمين (من جدول teacher_subjects)
        $assignments = DB::table('teacher_subjects')
            ->join('subjects', 'teacher_subjects.subject_id', '=', 'subjects.id')
            ->join('teachers', 'teacher_subjects.teacher_id', '=', 'teachers.id')
            ->join('classes', 'teacher_subjects.class_id', '=', 'classes.id')
            ->join('sections', 'teacher_subjects.section_id', '=', 'sections.id')
            ->where('teachers.status', 'active')
            ->select(
                'teacher_subjects.class_id',
                'teacher_subjects.section_id',
                'teacher_subjects.subject_id',
                'teacher_subjects.teacher_id',
                'subjects.name_ar as subject_name'
            )
            ->get();

        foreach ($assignments as $assignment) {
            // تحديد عدد الحصص المطلوبة أسبوعياً لكل مادة (افتراضي: 4 حصص)
            $periodsNeeded = $this->getPeriodsNeededForSubject($assignment->subject_name);

            $requirements[] = [
                'class_id' => $assignment->class_id,
                'section_id' => $assignment->section_id,
                'subject_id' => $assignment->subject_id,
                'teacher_id' => $assignment->teacher_id,
                'periods_needed' => $periodsNeeded,
                'periods_assigned' => 0,
            ];
        }

        // ترتيب المتطلبات: الأكثر حصصاً أولاً (لضمان توزيعها أولاً)
        usort($requirements, fn($a, $b) => $b['periods_needed'] <=> $a['periods_needed']);

        return $requirements;
    }

    /**
     * تحديد عدد الحصص الأسبوعية المطلوبة لمادة بناءً على اسمها.
     * يمكن تخصيصها لاحقاً من إعدادات المادة.
     *
     * @param string $subjectName اسم المادة
     * @return int عدد الحصص الأسبوعية
     */
    private function getPeriodsNeededForSubject(string $subjectName): int
    {
        // المواد الأساسية تحتاج حصص أكثر
        $coreSubjects = ['رياضيات', 'لغة عربية', 'لغة إنجليزية', 'علوم', 'فيزياء', 'كيمياء', 'أحياء'];
        $subjectLower = mb_strtolower($subjectName);

        foreach ($coreSubjects as $core) {
            if (mb_strpos($subjectLower, mb_strtolower($core)) !== false) {
                return 5; // 5 حصص أسبوعياً للمواد الأساسية
            }
        }

        return 3; // 3 حصص أسبوعياً للمواد الأخرى
    }

    /**
     * تهيئة الجدول الفارغ وخرائط التتبع.
     * يُنشئ مصفوفة فارغة لكل يوم وحصة.
     */
    private function initializeSchedule(): void
    {
        $this->schedule = [];
        $this->teacherBusy = [];
        $this->sectionBusy = [];
        $this->roomBusy = [];
        $this->teacherLoad = [];

        // إنشاء الهيكل الأساسي
        foreach ($this->workDays as $day) {
            for ($period = 1; $period <= $this->periodsPerDay; $period++) {
                $this->schedule[$day][$period] = [];
            }
        }
    }

    /**
     * المرحلة الرئيسية: التوزيع الجشع (Greedy Assignment).
     * يمر على كل متطلب ويحاول وضعه في أفضل خانة متاحة.
     *
     * @param array $requirements قائمة المتطلبات
     */
    private function greedyAssignment(array &$requirements): void
    {
        foreach ($requirements as &$req) {
            $periodsToAssign = $req['periods_needed'];
            $assigned = 0;

            // توزيع الحصص على الأيام بالتساوي (لتجنب التركيز في يوم واحد)
            $dayOrder = $this->getOptimalDayOrder($req['teacher_id'], $req['section_id']);

            foreach ($dayOrder as $day) {
                if ($assigned >= $periodsToAssign) break;

                // البحث عن أفضل حصة متاحة في هذا اليوم
                $bestPeriod = $this->findBestPeriod($day, $req);

                if ($bestPeriod !== null) {
                    // تعيين الحصة
                    $room = $this->findAvailableRoom($day, $bestPeriod);
                    $this->assignSlot($day, $bestPeriod, $req, $room);
                    $assigned++;
                }
            }

            // إذا لم يُوزّع الكل في المرور الأول، نحاول مرة أخرى
            if ($assigned < $periodsToAssign) {
                for ($attempt = 0; $attempt < 2 && $assigned < $periodsToAssign; $attempt++) {
                    foreach ($this->workDays as $day) {
                        if ($assigned >= $periodsToAssign) break;

                        for ($period = 1; $period <= $this->periodsPerDay; $period++) {
                            if ($assigned >= $periodsToAssign) break;
                            if ($this->canAssign($day, $period, $req)) {
                                $room = $this->findAvailableRoom($day, $period);
                                $this->assignSlot($day, $period, $req, $room);
                                $assigned++;
                            }
                        }
                    }
                }
            }

            $req['periods_assigned'] = $assigned;
        }
    }

    /**
     * ترتيب الأيام بشكل أمثل لمعلم وشعبة.
     * يُعطي أولوية للأيام الأقل اكتظاظاً.
     *
     * @param int $teacherId معرّف المعلم
     * @param int $sectionId معرّف الشعبة
     * @return array الأيام مرتبة من الأفضل للأسوأ
     */
    private function getOptimalDayOrder(int $teacherId, int $sectionId): array
    {
        $dayLoad = [];

        foreach ($this->workDays as $day) {
            // حساب عدد الحصص الموزعة لهذا المعلم وهذه الشعبة في هذا اليوم
            $teacherDayLoad = 0;
            $sectionDayLoad = 0;

            for ($p = 1; $p <= $this->periodsPerDay; $p++) {
                if (!empty($this->teacherBusy[$teacherId][$day][$p])) {
                    $teacherDayLoad++;
                }
                if (!empty($this->sectionBusy[$sectionId][$day][$p])) {
                    $sectionDayLoad++;
                }
            }

            // الأولوية للأيام الأقل اكتظاظاً
            $dayLoad[$day] = $teacherDayLoad + $sectionDayLoad;
        }

        // ترتيب تصاعدي (الأقل أولاً)
        asort($dayLoad);

        return array_keys($dayLoad);
    }

    /**
     * البحث عن أفضل حصة متاحة في يوم معين.
     * يراعي عدم التتالي المرهق وتنوع المواد.
     *
     * @param int $day رقم اليوم
     * @param array $req المتطلب المراد تعيينه
     * @return int|null رقم الحصة الأفضل أو null إذا لم تتوفر
     */
    private function findBestPeriod(int $day, array $req): ?int
    {
        $bestPeriod = null;
        $bestScore = -1;

        for ($period = 1; $period <= $this->periodsPerDay; $period++) {
            if (!$this->canAssign($day, $period, $req)) {
                continue;
            }

            // حساب نقاط الجودة لهذه الخانة
            $score = $this->calculateSlotScore($day, $period, $req);

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestPeriod = $period;
            }
        }

        return $bestPeriod;
    }

    /**
     * التحقق من إمكانية تعيين حصة في خانة معينة.
     * يفحص جميع قيود عدم التضارب.
     *
     * @param int $day رقم اليوم
     * @param int $period رقم الحصة
     * @param array $req المتطلب
     * @return bool هل يمكن التعيين؟
     */
    private function canAssign(int $day, int $period, array $req): bool
    {
        $teacherId = $req['teacher_id'];
        $sectionId = $req['section_id'];

        // ── فحص 1: المعلم مشغول في هذا الوقت؟ ──
        if (!empty($this->teacherBusy[$teacherId][$day][$period])) {
            return false;
        }

        // ── فحص 2: الشعبة مشغولة في هذا الوقت؟ ──
        if (!empty($this->sectionBusy[$sectionId][$day][$period])) {
            return false;
        }

        // ── فحص 3: المعلم لديه حصص متتالية كثيرة؟ ──
        if ($this->hasExcessiveConsecutive($teacherId, $day, $period)) {
            return false;
        }

        // ── فحص 4: نفس المادة مكررة في هذا اليوم لنفس الشعبة؟ ──
        if ($this->isSubjectRepeatedInDay($day, $req['section_id'], $req['subject_id'])) {
            return false;
        }

        return true;
    }

    /**
     * فحص ما إذا كان المعلم سيتجاوز الحد الأقصى للحصص المتتالية.
     *
     * @param int $teacherId معرّف المعلم
     * @param int $day رقم اليوم
     * @param int $period رقم الحصة المراد إضافتها
     * @return bool هل هناك تجاوز؟
     */
    private function hasExcessiveConsecutive(int $teacherId, int $day, int $period): bool
    {
        $consecutive = 1; // الحصة الحالية

        // العد للأمام
        for ($p = $period + 1; $p <= $this->periodsPerDay; $p++) {
            if (!empty($this->teacherBusy[$teacherId][$day][$p])) {
                $consecutive++;
            } else {
                break;
            }
        }

        // العد للخلف
        for ($p = $period - 1; $p >= 1; $p--) {
            if (!empty($this->teacherBusy[$teacherId][$day][$p])) {
                $consecutive++;
            } else {
                break;
            }
        }

        return $consecutive > $this->maxConsecutivePeriods;
    }

    /**
     * فحص ما إذا كانت المادة مكررة في نفس اليوم لنفس الشعبة.
     *
     * @param int $day رقم اليوم
     * @param int $sectionId معرّف الشعبة
     * @param int $subjectId معرّف المادة
     * @return bool هل المادة مكررة؟
     */
    private function isSubjectRepeatedInDay(int $day, int $sectionId, int $subjectId): bool
    {
        if (!isset($this->schedule[$day])) return false;

        foreach ($this->schedule[$day] as $entries) {
            foreach ($entries as $entry) {
                if ($entry['section_id'] == $sectionId && $entry['subject_id'] == $subjectId) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * حساب نقاط جودة خانة معينة.
     * كلما ارتفعت النقاط، كانت الخانة أفضل.
     *
     * === Smart Scheduling v2 ===
     * تمت إضافة عامل الذروة الذهنية: المواد الصعبة تحصل على مكافأة
     * في الحصص الصباحية (1-3)، والمواد الخفيفة في الحصص المتأخرة.
     *
     * @param int $day رقم اليوم
     * @param int $period رقم الحصة
     * @param array $req المتطلب
     * @return float نقاط الجودة
     */
    private function calculateSlotScore(int $day, int $period, array $req): float
    {
        $score = 100.0;

        $teacherId = $req['teacher_id'];

        // ── [v2] الذروة الذهنية: المواد الصعبة في الصباح ──
        $subjectName = Subject::find($req['subject_id'])->name_ar ?? '';
        $difficulty = $this->getSubjectDifficulty($subjectName);

        if ($difficulty === 'hard') {
            // المواد الصعبة: مكافأة كبيرة في الحصص 1-3 (ذروة التركيز)
            if ($period <= 3) {
                $score += 25;
            } elseif ($period >= 5) {
                // عقوبة وضع مادة صعبة في حصص متأخرة
                $score -= 15;
            }
        } elseif ($difficulty === 'light') {
            // المواد الخفيفة: مكافأة في الحصص المتأخرة (بعد الاستراحة)
            if ($period >= 5) {
                $score += 15;
            } elseif ($period <= 2) {
                // عقوبة خفيفة لوضع مادة خفيفة في أوقات الذروة
                $score -= 5;
            }
        }

        // ── عقوبة: إذا كان المعلم لديه حصص كثيرة في هذا اليوم ──
        $teacherDayLoad = 0;
        for ($p = 1; $p <= $this->periodsPerDay; $p++) {
            if (!empty($this->teacherBusy[$teacherId][$day][$p])) {
                $teacherDayLoad++;
            }
        }
        $score -= $teacherDayLoad * 10;

        // ── مكافأة: إذا لم تكن الحصة مجاورة لحصة أخرى للمعلم (فترة راحة) ──
        $hasPrevious = !empty($this->teacherBusy[$teacherId][$day][$period - 1] ?? false);
        $hasNext = !empty($this->teacherBusy[$teacherId][$day][$period + 1] ?? false);

        if (!$hasPrevious && !$hasNext) {
            $score += 15; // حصة معزولة = فترة راحة قبلها وبعدها
        }

        // ── مكافأة: توزيع متساوي لحصص المعلم عبر الأيام ──
        $totalTeacherLoad = $this->teacherLoad[$teacherId] ?? 0;
        $idealDailyLoad = max(1, $totalTeacherLoad / count($this->workDays));
        if ($teacherDayLoad < $idealDailyLoad) {
            $score += 10;
        }

        return $score;
    }

    /**
     * البحث عن قاعة متاحة في يوم وحصة معينة.
     *
     * @param int $day رقم اليوم
     * @param int $period رقم الحصة
     * @return string|null اسم القاعة أو null
     */
    private function findAvailableRoom(int $day, int $period): ?string
    {
        if (empty($this->rooms)) {
            return null;
        }

        foreach ($this->rooms as $room) {
            if (empty($this->roomBusy[$room][$day][$period])) {
                return $room;
            }
        }

        return null; // لا توجد قاعات متاحة
    }

    /**
     * تعيين حصة في خانة معينة وتحديث خرائط التتبع.
     *
     * @param int $day رقم اليوم
     * @param int $period رقم الحصة
     * @param array $req المتطلب
     * @param string|null $room القاعة
     */
    private function assignSlot(int $day, int $period, array $req, ?string $room): void
    {
        $entry = [
            'class_id' => $req['class_id'],
            'section_id' => $req['section_id'],
            'subject_id' => $req['subject_id'],
            'teacher_id' => $req['teacher_id'],
            'room' => $room,
        ];

        // إضافة التعيين للجدول
        $this->schedule[$day][$period][] = $entry;

        // تحديث خرائط التتبع
        $this->teacherBusy[$req['teacher_id']][$day][$period] = true;
        $this->sectionBusy[$req['section_id']][$day][$period] = true;

        if ($room) {
            $this->roomBusy[$room][$day][$period] = true;
        }

        // تحديث حمل المعلم
        $this->teacherLoad[$req['teacher_id']] = ($this->teacherLoad[$req['teacher_id']] ?? 0) + 1;
    }

    /**
     * المرحلة التحسينية: التبديل المحلي (Local Swap Optimization).
     * تحاول تبديل حصتين لتحسين جودة الجدول (تقليل الحصص المتتالية، تحسين التوزيع).
     */
    private function localOptimization(): void
    {
        $improvements = 0;
        $maxIterations = 100;

        for ($i = 0; $i < $maxIterations; $i++) {
            $improved = false;

            foreach ($this->workDays as $day) {
                for ($p1 = 1; $p1 <= $this->periodsPerDay; $p1++) {
                    for ($p2 = $p1 + 1; $p2 <= $this->periodsPerDay; $p2++) {
                        // محاولة تبديل كل زوج من الحصص في نفس اليوم
                        if ($this->trySwap($day, $p1, $day, $p2)) {
                            $improved = true;
                            $improvements++;
                        }
                    }
                }
            }

            // إذا لم يحدث أي تحسن، نتوقف
            if (!$improved) break;
        }

        Log::info("التحسين المحلي: تم {$improvements} تبديل");
    }

    /**
     * محاولة تبديل حصتين والتحقق إذا كان التبديل يُحسّن الجودة.
     *
     * @param int $day1 يوم الحصة الأولى
     * @param int $period1 رقم الحصة الأولى
     * @param int $day2 يوم الحصة الثانية
     * @param int $period2 رقم الحصة الثانية
     * @return bool هل تم التبديل؟
     */
    private function trySwap(int $day1, int $period1, int $day2, int $period2): bool
    {
        $entries1 = $this->schedule[$day1][$period1] ?? [];
        $entries2 = $this->schedule[$day2][$period2] ?? [];

        // لا يمكن تبديل خانة فارغة مع فارغة
        if (empty($entries1) && empty($entries2)) return false;

        // حساب الجودة الحالية
        $currentScore = $this->calculateOverallScore();

        // تنفيذ التبديل مؤقتاً
        $this->schedule[$day1][$period1] = $entries2;
        $this->schedule[$day2][$period2] = $entries1;

        // إعادة بناء خرائط التتبع
        $savedTeacherBusy = $this->teacherBusy;
        $savedSectionBusy = $this->sectionBusy;
        $savedRoomBusy = $this->roomBusy;

        $this->rebuildTrackingMaps();

        // فحص التضاربات بعد التبديل
        if ($this->hasConflicts()) {
            // التبديل يسبب تضارب - التراجع
            $this->schedule[$day1][$period1] = $entries1;
            $this->schedule[$day2][$period2] = $entries2;
            $this->teacherBusy = $savedTeacherBusy;
            $this->sectionBusy = $savedSectionBusy;
            $this->roomBusy = $savedRoomBusy;
            return false;
        }

        // حساب الجودة الجديدة
        $newScore = $this->calculateOverallScore();

        if ($newScore <= $currentScore) {
            // التبديل لم يُحسّن - التراجع
            $this->schedule[$day1][$period1] = $entries1;
            $this->schedule[$day2][$period2] = $entries2;
            $this->teacherBusy = $savedTeacherBusy;
            $this->sectionBusy = $savedSectionBusy;
            $this->roomBusy = $savedRoomBusy;
            return false;
        }

        return true; // التبديل أدّى لتحسين
    }

    /**
     * إعادة بناء خرائط التتبع من الجدول الحالي.
     */
    private function rebuildTrackingMaps(): void
    {
        $this->teacherBusy = [];
        $this->sectionBusy = [];
        $this->roomBusy = [];

        foreach ($this->schedule as $day => $periods) {
            foreach ($periods as $period => $entries) {
                foreach ($entries as $entry) {
                    $this->teacherBusy[$entry['teacher_id']][$day][$period] = true;
                    $this->sectionBusy[$entry['section_id']][$day][$period] = true;
                    if ($entry['room']) {
                        $this->roomBusy[$entry['room']][$day][$period] = true;
                    }
                }
            }
        }
    }

    /**
     * فحص وجود تضاربات في الجدول الحالي.
     *
     * @return bool هل توجد تضاربات؟
     */
    private function hasConflicts(): bool
    {
        foreach ($this->schedule as $day => $periods) {
            foreach ($periods as $period => $entries) {
                $teachers = [];
                $sections = [];
                $rooms = [];

                foreach ($entries as $entry) {
                    // تضارب معلم
                    if (in_array($entry['teacher_id'], $teachers)) return true;
                    $teachers[] = $entry['teacher_id'];

                    // تضارب شعبة
                    if (in_array($entry['section_id'], $sections)) return true;
                    $sections[] = $entry['section_id'];

                    // تضارب قاعة
                    if ($entry['room'] && in_array($entry['room'], $rooms)) return true;
                    if ($entry['room']) $rooms[] = $entry['room'];
                }
            }
        }

        return false;
    }

    /**
     * حساب نقاط الجودة الإجمالية للجدول.
     * أعلى = أفضل.
     *
     * @return float نقاط الجودة
     */
    private function calculateOverallScore(): float
    {
        $score = 1000.0;

        foreach ($this->schedule as $day => $periods) {
            foreach ($periods as $period => $entries) {
                foreach ($entries as $entry) {
                    $teacherId = $entry['teacher_id'];

                    // عقوبة الحصص المتتالية
                    $consecutive = $this->countConsecutive($teacherId, $day, $period);
                    if ($consecutive > $this->maxConsecutivePeriods) {
                        $score -= ($consecutive - $this->maxConsecutivePeriods) * 20;
                    }
                }
            }
        }

        // مكافأة التوزيع العادل لحصص المعلمين
        if (!empty($this->teacherLoad)) {
            $loads = array_values($this->teacherLoad);
            $avgLoad = array_sum($loads) / count($loads);
            $variance = 0;
            foreach ($loads as $load) {
                $variance += pow($load - $avgLoad, 2);
            }
            $variance /= count($loads);
            $score -= $variance * 5; // عقوبة عدم التوازن
        }

        return $score;
    }

    /**
     * عد الحصص المتتالية لمعلم في يوم معين تشمل حصة محددة.
     *
     * @param int $teacherId معرّف المعلم
     * @param int $day رقم اليوم
     * @param int $period رقم الحصة
     * @return int عدد الحصص المتتالية
     */
    private function countConsecutive(int $teacherId, int $day, int $period): int
    {
        $count = 1;

        for ($p = $period + 1; $p <= $this->periodsPerDay; $p++) {
            if (!empty($this->teacherBusy[$teacherId][$day][$p])) {
                $count++;
            } else {
                break;
            }
        }

        for ($p = $period - 1; $p >= 1; $p--) {
            if (!empty($this->teacherBusy[$teacherId][$day][$p])) {
                $count++;
            } else {
                break;
            }
        }

        return $count;
    }

    /**
     * حساب إحصائيات عملية التوليد.
     *
     * @param float $elapsedMs وقت التنفيذ بالملي ثانية
     */
    private function calculateStats(float $elapsedMs): void
    {
        $totalSlots = 0;
        $filledSlots = 0;
        $conflicts = 0;

        // حساب معدل الملء
        foreach ($this->schedule as $day => $periods) {
            foreach ($periods as $period => $entries) {
                $totalSlots++;
                if (!empty($entries)) {
                    $filledSlots += count($entries);
                }
            }
        }

        // حساب توازن حصص المعلمين
        $teacherBalance = 1.0;
        if (!empty($this->teacherLoad)) {
            $loads = array_values($this->teacherLoad);
            $maxLoad = max($loads);
            $minLoad = min($loads);
            $teacherBalance = $maxLoad > 0 ? round($minLoad / $maxLoad, 2) : 1.0;
        }

        // فحص التضاربات النهائية
        $conflicts = $this->hasConflicts() ? 1 : 0;

        $this->stats = [
            'total_available_slots' => $totalSlots,
            'filled_slots' => $filledSlots,
            'fill_rate' => $totalSlots > 0 ? round(($filledSlots / ($totalSlots * 1.0)) * 100, 1) : 0,
            'conflicts' => $conflicts,
            'teacher_balance' => $teacherBalance,
            'teacher_loads' => $this->teacherLoad,
            'time_ms' => $elapsedMs,
        ];
    }

    /**
     * نشر الجدول المُولّد إلى جدول الحصص الرسمي.
     * يحذف الجدول القديم ويحفظ الجديد في جدول timetables.
     *
     * @param TimetableGeneration $generation عملية التوليد المكتملة
     * @return int عدد الحصص المُنشأة
     */
    public function publish(TimetableGeneration $generation): int
    {
        if ($generation->status !== 'completed') {
            throw new \Exception('لا يمكن نشر جدول لم يكتمل توليده.');
        }

        $scheduleData = $generation->generated_data;
        if (empty($scheduleData)) {
            throw new \Exception('لا توجد بيانات جدول للنشر.');
        }

        $count = 0;

        DB::transaction(function () use ($scheduleData, $generation, &$count) {
            // حذف الجدول القديم للفصل والسنة
            Timetable::where('semester', $generation->semester)
                ->where('academic_year', $generation->academic_year)
                ->delete();

            // إدراج الجدول الجديد
            foreach ($scheduleData as $day => $periods) {
                foreach ($periods as $period => $entries) {
                    foreach ($entries as $entry) {
                        // تحديد أوقات الحصة
                        $times = $this->periodTimes[$period] ?? ['start' => '08:00', 'end' => '08:45'];

                        Timetable::create([
                            'class_id' => $entry['class_id'],
                            'section_id' => $entry['section_id'],
                            'subject_id' => $entry['subject_id'],
                            'teacher_id' => $entry['teacher_id'],
                            'day_of_week' => $day,
                            'period_number' => $period,
                            'start_time' => $times['start'],
                            'end_time' => $times['end'],
                            'room' => $entry['room'],
                            'semester' => $generation->semester,
                            'academic_year' => $generation->academic_year,
                        ]);
                        $count++;
                    }
                }
            }

            // تحديث حالة عملية التوليد
            $generation->update([
                'status' => 'published',
                'published_at' => now(),
            ]);
        });

        Log::info("تم نشر الجدول الذكي: {$count} حصة");

        return $count;
    }

    // ══════════════════════════════════════════════════════════════
    //  [v2] تصنيف صعوبة المواد — Smart Scheduling v2
    // ══════════════════════════════════════════════════════════════

    /**
     * [v2] تحديد مستوى صعوبة المادة بناءً على اسمها.
     * يُستخدم لتحديد الحصة المثالية (المواد الصعبة صباحاً، الخفيفة مساءً).
     *
     * @param string $subjectName اسم المادة بالعربية
     * @return string مستوى الصعوبة: hard, medium, light
     */
    public function getSubjectDifficulty(string $subjectName): string
    {
        $name = mb_strtolower($subjectName);

        // المواد الصعبة — تحتاج تركيزاً ذهنياً عالياً
        $hardSubjects = ['رياضيات', 'فيزياء', 'كيمياء', 'أحياء', 'علوم', 'إحصاء', 'هندسة'];
        foreach ($hardSubjects as $hard) {
            if (mb_strpos($name, $hard) !== false) {
                return 'hard';
            }
        }

        // المواد الخفيفة — أنشطة وحركة
        $lightSubjects = ['رياضة', 'تربية بدنية', 'فنية', 'تربية فنية', 'نشاط', 'مهارات حياتية'];
        foreach ($lightSubjects as $light) {
            if (mb_strpos($name, $light) !== false) {
                return 'light';
            }
        }

        // المواد المتوسطة — كل ما لم يُصنّف
        return 'medium';
    }

    // ══════════════════════════════════════════════════════════════
    //  [v2] اقتراح معلم بديل عند الغياب — Smart Scheduling v2
    // ══════════════════════════════════════════════════════════════

    /**
     * [v2] اقتراح معلمين بدلاء عند غياب معلم.
     *
     * الخوارزمية:
     *   1. البحث عن معلمين يدرّسون نفس المادة
     *   2. التحقق من أنهم متاحون (ليسوا مشغولين في نفس الحصة)
     *   3. ترتيبهم حسب العبء (الأقل عبءاً أولاً)
     *   4. إعطاء أولوية لمن يدرّس نفس الصف سابقاً
     *
     * @param int $absentTeacherId معرّف المعلم الغائب
     * @param int $day رقم اليوم (0=أحد ... 4=خميس)
     * @param int $period رقم الحصة
     * @return array قائمة البدلاء المقترحين مع تفاصيلهم
     */
    public function suggestSubstitute(int $absentTeacherId, int $day, int $period): array
    {
        // ── الخطوة 1: جلب حصص المعلم الغائب في هذا اليوم وهذه الحصة ──
        $settings = Setting::getAllCached();
        $semester = $settings['current_semester']['ar'] ?? '1';
        $academicYear = $settings['academic_year']['ar'] ?? date('Y');

        $absentSlots = Timetable::where('teacher_id', $absentTeacherId)
            ->where('day_of_week', $day)
            ->where('period_number', $period)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->with(['subject'])
            ->get();

        if ($absentSlots->isEmpty()) {
            return [];
        }

        $substitutes = [];

        // جمع معرّفات المواد والصفوف للحصص المتأثرة
        $slotSubjectIds = $absentSlots->pluck('subject_id')->unique()->toArray();
        $slotClassIds = $absentSlots->pluck('class_id')->unique()->toArray();
        $firstSlot = $absentSlots->first();

        // ── الخطوة 2: جلب جميع المعلمين النشطين (ما عدا الغائب) ──
        $allTeachers = DB::table('teachers')
            ->where('teachers.id', '!=', $absentTeacherId)
            ->where('teachers.status', 'active')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->select('teachers.id as teacher_id', 'users.full_name_ar')
            ->get();

        foreach ($allTeachers as $candidate) {
            // ── الخطوة 3: التحقق من التوفر (ليس مشغولاً في نفس الحصة) ──
            $isBusy = Timetable::where('teacher_id', $candidate->teacher_id)
                ->where('day_of_week', $day)
                ->where('period_number', $period)
                ->where('semester', $semester)
                ->where('academic_year', $academicYear)
                ->exists();

            if ($isBusy) continue;

            // ── الخطوة 4: حساب العبء (عدد حصصه في هذا اليوم) ──
            $dayLoad = Timetable::where('teacher_id', $candidate->teacher_id)
                ->where('day_of_week', $day)
                ->where('semester', $semester)
                ->where('academic_year', $academicYear)
                ->count();

            // ── الخطوة 5: هل يدرّس نفس المادة؟ ──
            $teachesSameSubject = DB::table('teacher_subjects')
                ->where('teacher_id', $candidate->teacher_id)
                ->whereIn('subject_id', $slotSubjectIds)
                ->exists();

            // ── الخطوة 6: هل يعرف نفس الصف؟ ──
            $teachesSameClass = DB::table('teacher_subjects')
                ->where('teacher_id', $candidate->teacher_id)
                ->whereIn('class_id', $slotClassIds)
                ->exists();

            // حساب نقاط الأولوية
            $priority = 0;
            $priority += $teachesSameClass ? 100 : 0;
            $priority += $teachesSameSubject ? 50 : 0;
            $priority -= $dayLoad * 10;

            // جلب المادة التي يدرّسها هذا المعلم
            $candidateSubject = DB::table('teacher_subjects')
                ->where('teacher_id', $candidate->teacher_id)
                ->join('subjects', 'teacher_subjects.subject_id', '=', 'subjects.id')
                ->value('subjects.name_ar');

            $substitutes[] = [
                'teacher_id'           => $candidate->teacher_id,
                'teacher_name'         => $candidate->full_name_ar,
                'subject_name'         => $candidateSubject ?? 'غير محدد',
                'day_load'             => $dayLoad,
                'teaches_same_class'   => $teachesSameClass,
                'teaches_same_subject' => $teachesSameSubject,
                'class_id'             => $firstSlot->class_id,
                'section_id'           => $firstSlot->section_id,
                'priority_score'       => $priority,
            ];
        }

        // ترتيب حسب الأولوية (الأعلى أولاً)
        usort($substitutes, fn($a, $b) => $b['priority_score'] <=> $a['priority_score']);

        return $substitutes;
    }
}
