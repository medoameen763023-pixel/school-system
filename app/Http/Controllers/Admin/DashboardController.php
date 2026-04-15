<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\LeaveRequest;
use App\Models\WeeklyPlan;
use App\Models\CalendarEvent;
use App\Models\Announcement;
use App\Models\Homework;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Message;
use App\Models\SchoolNotification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * متحكم لوحة التحكم - DashboardController
 * 
 * يعرض لوحة التحكم المناسبة لكل دور (مدير، معلم، طالب، ولي أمر).
 * يتضمن إحصائيات وبيانات الرسوم البيانية مع التخزين المؤقت للأداء.
 */
class DashboardController extends Controller
{
    /**
     * توجيه المستخدم للوحة التحكم المناسبة لدوره.
     * يستخدم match expression لتوجيه كل دور لدالة مختلفة.
     */
    public function index()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'admin'   => $this->adminDashboard(),   // لوحة المدير
            'teacher' => $this->teacherDashboard(), // لوحة المعلم
            'student' => $this->studentDashboard(), // لوحة الطالب
            'parent'  => $this->parentDashboard(),  // لوحة ولي الأمر
            default   => view('dashboard'),
        };
    }

    /**
     * لوحة تحكم المدير — إحصائيات مُخزّنة مؤقتاً لمدة 5 دقائق.
     * 
     * تعرض:
     * - إحصائيات عامة (عدد الطلاب، المعلمين، الصفوف، أولياء الأمور)
     * - طلبات الإجازة والخطط المعلقة
     * - غياب اليوم (معلمين + طلاب)
     * - أحدث الإعلانات والأحداث القادمة
     * - رسوم بيانية: الحضور الأسبوعي، توزيع الطلاب، أفضل الصفوف
     */
    private function adminDashboard()
    {
        // إحصائيات أساسية مُخزّنة مؤقتاً لمدة 5 دقائق (300 ثانية)
        $stats = Cache::remember('admin_dashboard_stats', 300, function () {
            return [
                'students_count' => Student::count(),               // عدد الطلاب
                'teachers_count' => Teacher::count(),               // عدد المعلمين
                'classes_count'  => SchoolClass::count(),           // عدد الصفوف
                'parents_count'  => User::where('role', 'parent')->count(), // عدد أولياء الأمور
                'pending_leaves' => LeaveRequest::where('status', 'pending')->count(), // طلبات إجازة معلقة
                'pending_plans'  => WeeklyPlan::where('status', 'submitted')->count(), // خطط بانتظار الموافقة
                'new_students_week' => Student::where('created_at', '>=', now()->subWeek())->count(), // طلاب جدد هذا الأسبوع
                'new_parents_week'  => User::where('role', 'parent')->where('created_at', '>=', now()->subWeek())->count(), // أولياء جدد هذا الأسبوع
            ];
        });

        // إحصائيات حساسة للوقت (مُخزّنة لمدة دقيقتين فقط)
        $stats['today_teacher_absent'] = Cache::remember('today_teacher_absent_' . today()->format('Y-m-d'), 120, function () {
            return Attendance::where('attendable_type', Teacher::class)->where('date', today())->where('status', 'absent')->count();
        });
        $stats['today_student_absent'] = Cache::remember('today_student_absent_' . today()->format('Y-m-d'), 120, function () {
            return Attendance::where('attendable_type', Student::class)->where('date', today())->where('status', 'absent')->count();
        });

        // الأحداث القادمة في التقويم (أقرب 5 أحداث)
        $upcomingEvents = Cache::remember('upcoming_events', 600, function () {
            return CalendarEvent::where('start_date', '>=', today())
                ->orderBy('start_date')
                ->take(5)
                ->get();
        });

        // أحدث 5 إعلانات
        $latestAnnouncements = Announcement::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // ═══ بيانات الرسوم البيانية (Charts) ═══

        // مخطط الحضور الأسبوعي (آخر 7 أيام) — حاضر vs غائب
        $weeklyAttendance = Cache::remember('weekly_attendance_' . today()->format('Y-m-d'), 300, function () {
            $data = ['labels' => [], 'present' => [], 'absent' => []];
            for ($i = 6; $i >= 0; $i--) {
                $date = today()->subDays($i);
                $data['labels'][] = $date->locale('ar')->translatedFormat('D'); // اسم اليوم بالعربية
                $data['present'][] = Attendance::where('attendable_type', Student::class)
                    ->where('date', $date)->where('status', 'present')->count();
                $data['absent'][] = Attendance::where('attendable_type', Student::class)
                    ->where('date', $date)->where('status', 'absent')->count();
            }
            return $data;
        });

        // مخطط توزيع الطلاب حسب الصفوف (أكبر 8 صفوف)
        $studentsByClass = Cache::remember('students_by_class', 600, function () {
            return SchoolClass::withCount('students')
                ->orderBy('students_count', 'desc')
                ->take(8)
                ->get()
                ->map(fn($c) => [
                    'name' => $c->{'name_' . app()->getLocale()} ?? $c->name_ar,
                    'count' => $c->students_count,
                ]);
        });

        // مخطط أفضل الصفوف حسب متوسط الدرجات
        $topClasses = Cache::remember('top_classes_grades', 600, function () {
            return DB::table('grades')
                ->join('students', 'grades.student_id', '=', 'students.id')
                ->join('classes', 'students.class_id', '=', 'classes.id')
                ->select('classes.name_ar as name', DB::raw('ROUND(AVG(grades.grade), 1) as avg_grade'))
                ->groupBy('classes.id', 'classes.name_ar')
                ->orderByDesc('avg_grade')
                ->take(6)
                ->get();
        });

        // ═══ بيانات إضافية للداشبورد الفاخر ═══

        // أحدث 5 طلاب مسجلين (للـ Activity Cards)
        $recentStudents = Cache::remember('recent_students_dashboard', 300, function () {
            return Student::with(['user', 'schoolClass'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        });

        // نسبة الحضور اليوم (لحلقة Progress الدائرية)
        $attendanceRate = Cache::remember('attendance_rate_' . today()->format('Y-m-d'), 120, function () {
            $todayPresent = Attendance::where('attendable_type', Student::class)
                ->where('date', today())->where('status', 'present')->count();
            $todayTotal = Attendance::where('attendable_type', Student::class)
                ->where('date', today())->count();
            return $todayTotal > 0 ? round(($todayPresent / $todayTotal) * 100) : 0;
        });

        // عدد الرسائل غير المقروءة
        $unreadMessages = Message::where('receiver_id', Auth::id())
            ->whereNull('read_at')->count();

        return view('dashboard', compact(
            'stats', 'upcomingEvents', 'latestAnnouncements',
            'weeklyAttendance', 'studentsByClass', 'topClasses',
            'recentStudents', 'attendanceRate', 'unreadMessages'
        ));
    }

    /**
     * لوحة تحكم المعلم.
     * 
     * تعرض: عدد المواد والصفوف التي يُدرّسها، الواجبات، الاختبارات،
     * الخطط المعلقة، طلبات الإجازة، وأحدث الإعلانات الموجهة للمعلمين.
     */
    private function teacherDashboard()
    {
        $teacher = auth()->user()->teacher;
        $teacherId = $teacher->id ?? 0;

        // حساب عدد المواد والصفوف من جدول teacher_subjects
        $subjectsCount = DB::table('teacher_subjects')
            ->where('teacher_id', $teacherId)
            ->distinct('subject_id')
            ->count('subject_id');

        $classesCount = DB::table('teacher_subjects')
            ->where('teacher_id', $teacherId)
            ->distinct('class_id')
            ->count('class_id');

        $stats = [
            'subjects_count' => $subjectsCount,                                                          // عدد المواد
            'classes_count'  => $classesCount,                                                           // عدد الصفوف
            'homework_count' => Homework::where('teacher_id', $teacherId)->count(),                      // عدد الواجبات
            'quizzes_count'  => Quiz::where('teacher_id', $teacherId)->count(),                          // عدد الاختبارات
            'pending_plans'  => WeeklyPlan::where('teacher_id', $teacherId)->where('status', 'draft')->count(),  // خطط مسودة
            'pending_leaves' => LeaveRequest::where('teacher_id', $teacherId)->where('status', 'pending')->count(), // إجازات معلقة
        ];

        // إعلانات موجهة للمعلمين أو للجميع
        $announcements = Announcement::whereIn('target_audience', ['all', 'teachers'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('teacher.dashboard', compact('stats', 'announcements'));
    }

    /**
     * لوحة تحكم الطالب.
     * 
     * تعرض: الدرجات، الواجبات القادمة، الاختبارات المتاحة،
     * أحداث التقويم، والإعلانات الموجهة للطلاب.
     */
    private function studentDashboard()
    {
        $student = auth()->user()->student;
        $studentId = $student->id ?? 0;
        $sectionId = $student->section_id ?? 0;
        $classId = $student->class_id ?? 0;

        // جلب اسم الصف والشعبة حسب اللغة الحالية
        $className = '-';
        $sectionName = '-';
        if ($student) {
            $className = $student->schoolClass->{'name_' . app()->getLocale()} ?? '-';
            $sectionName = $student->section->section_name ?? '-';
        }

        $gradesCount = Grade::where('student_id', $studentId)->count();
        $pendingHomework = Homework::where('section_id', $sectionId)
            ->where('due_date', '>=', today())->count();

        // الاختبارات المتاحة (لم يحلها الطالب بعد)
        $availableQuizzes = Quiz::where('class_id', $classId)
            ->whereNotIn('id', function ($q) use ($studentId) {
                $q->select('quiz_id')->from('quiz_results')->where('student_id', $studentId);
            })
            ->with('subject')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // أقرب 5 واجبات قادمة
        $upcomingHomework = Homework::where('section_id', $sectionId)
            ->where('due_date', '>=', today())
            ->with('subject')
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // أقرب 5 أحداث تقويم
        $upcomingEvents = Cache::remember('upcoming_events', 600, function () {
            return CalendarEvent::where('start_date', '>=', today())
                ->orderBy('start_date')
                ->take(5)
                ->get();
        });

        // إعلانات موجهة للطلاب
        $announcements = Announcement::whereIn('target_audience', ['all', 'students'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $stats = [
            'grades_count'     => $gradesCount,             // عدد الدرجات المسجلة
            'pending_homework' => $pendingHomework,          // عدد الواجبات القادمة
            'quizzes_count'    => count($availableQuizzes), // عدد الاختبارات المتاحة
        ];

        return view('student.dashboard', compact(
            'stats', 'student', 'className', 'sectionName',
            'upcomingHomework', 'availableQuizzes', 'upcomingEvents', 'announcements'
        ));
    }

    /**
     * لوحة تحكم ولي الأمر.
     * 
     * تعرض: قائمة الأبناء مع إمكانية التبديل بينهم،
     * إحصائيات الحضور للابن المختار، أحدث الدرجات،
     * الواجبات القادمة، والإعلانات.
     */
    private function parentDashboard()
    {
        $user = auth()->user();
        $parent = $user;

        // جلب جميع الأبناء مع بيانات الصف والشعبة
        $children = $parent
            ? $parent->children()->with(['schoolClass', 'section'])->get()
            : collect();

        // تحديد الابن المختار (من الطلب أو أول ابن)
        $selectedChildId = (int) request('child_id', $children->first()?->id ?? 0);
        $child = $children->firstWhere('id', $selectedChildId) ?? $children->first();

        $attendanceStats = [];
        $recentGrades = collect();
        $upcomingHomework = collect();
        $attPercentage = 0;

        if ($child) {
            // حساب إحصائيات الحضور للابن المختار
            $attRaw = Attendance::where('attendable_type', Student::class)
                ->where('attendable_id', $child->id)
                ->select('status', DB::raw('COUNT(*) as cnt'))
                ->groupBy('status')
                ->pluck('cnt', 'status')
                ->toArray();

            $present = $attRaw['present'] ?? 0;  // حاضر
            $absent  = $attRaw['absent'] ?? 0;   // غائب
            $late    = $attRaw['late'] ?? 0;     // متأخر
            $excused = $attRaw['excused'] ?? 0;  // معذور
            $total   = $present + $absent + $late + $excused;
            $attPercentage = $total > 0 ? round(($present / $total) * 100, 1) : 0; // نسبة الحضور %

            $attendanceStats = [
                'present'  => $present,
                'absent'   => $absent,
                'late'     => $late,
                'excused'  => $excused,
                'total'    => $total,
            ];

            // أحدث 5 درجات للابن
            $recentGrades = Grade::where('student_id', $child->id)
                ->with('subject')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // أقرب 5 واجبات قادمة لشعبة الابن
            $upcomingHomework = Homework::where('section_id', $child->section_id)
                ->where('due_date', '>=', today())
                ->with('subject')
                ->orderBy('due_date', 'asc')
                ->take(5)
                ->get();
        }

        // إعلانات موجهة لأولياء الأمور
        $announcements = Announcement::whereIn('target_audience', ['all', 'parents'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // إشعارات ولي الأمر من school_notifications
        $parentNotifications = SchoolNotification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('parent.dashboard', compact(
            'children', 'child', 'selectedChildId',
            'attendanceStats', 'attPercentage', 'recentGrades', 'upcomingHomework', 'announcements',
            'parentNotifications'
        ));
    }
}
