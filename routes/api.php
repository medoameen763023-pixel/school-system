<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| مسارات واجهة برمجة التطبيقات (API Routes)
|--------------------------------------------------------------------------
| يتم تحميل هذه المسارات ضمن مجموعة وسطاء "web" وتستخدم
| مصادقة قائمة على الجلسة (مثل التطبيق الرئيسي).
| البادئة: /api/v1
| ملاحظة: لتطبيقات الهاتف المحمول، قم بتثبيت laravel/sanctum واستخدم مصادقة الرموز (token).
*/

Route::middleware(['auth', 'throttle:60,1'])->prefix('api/v1')->name('api.')->group(function () {

    // ─── Students (الطلاب) ───────────────────────────
    Route::get('students', function () {
        $students = \App\Models\Student::with(['user', 'schoolClass', 'section'])
            ->paginate(request('per_page', 20));
        return response()->json($students);
    })->name('students.index');

    Route::get('students/{student}', function (\App\Models\Student $student) {
        $student->load(['user', 'schoolClass', 'section']);
        return response()->json($student);
    })->name('students.show');

    // ─── Teachers (المعلمون) ───────────────────────────
    Route::get('teachers', function () {
        $teachers = \App\Models\Teacher::with('user')->paginate(request('per_page', 20));
        return response()->json($teachers);
    })->name('teachers.index');

    // ─── Classes (الصفوف) ────────────────────────────
    Route::get('classes', function () {
        $classes = \App\Models\SchoolClass::withCount(['sections', 'students'])->get();
        return response()->json($classes);
    })->name('classes.index');

    // ─── Sections (by class) (الفصول حسب الصف) ────────────────
    Route::get('classes/{classId}/sections', function ($classId) {
        $sections = \App\Models\Section::where('class_id', $classId)->get();
        return response()->json($sections);
    })->name('sections.byClass');

    // ─── Subjects (المواد الدراسية) ───────────────────────────
    Route::get('subjects', function () {
        return response()->json(\App\Models\Subject::all());
    })->name('subjects.index');

    // ─── Attendance (الحضور والغياب) ─────────────────────────
    Route::get('attendance', function () {
        $query = \App\Models\Attendance::with('attendable');
        if (request('date')) $query->where('date', request('date'));
        if (request('class_id')) {
            $studentIds = \App\Models\Student::where('class_id', request('class_id'))->pluck('id');
            $query->where('attendable_type', \App\Models\Student::class)
                  ->whereIn('attendable_id', $studentIds);
        }
        return response()->json($query->paginate(request('per_page', 50)));
    })->name('attendance.index');

    // ─── Grades (الدرجات) ─────────────────────────────
    Route::get('grades', function () {
        $query = \App\Models\Grade::with(['student', 'subject']);
        if (request('student_id')) $query->where('student_id', request('student_id'));
        if (request('subject_id')) $query->where('subject_id', request('subject_id'));
        if (request('semester')) $query->where('semester', request('semester'));
        return response()->json($query->paginate(request('per_page', 50)));
    })->name('grades.index');

    // ─── Announcements (الإعلانات) ──────────────────────
    Route::get('announcements', function () {
        return response()->json(
            \App\Models\Announcement::orderBy('created_at', 'desc')
                ->paginate(request('per_page', 10))
        );
    })->name('announcements.index');

    // ─── Dashboard Stats (إحصائيات لوحة التحكم) ────────────────────
    Route::get('dashboard/stats', function () {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        return response()->json([
            'students' => \App\Models\Student::count(),
            'teachers' => \App\Models\Teacher::count(),
            'classes'  => \App\Models\SchoolClass::count(),
            'parents'  => \App\Models\User::where('role', 'parent')->count(),
        ]);
    })->name('dashboard.stats');

    // ─── Notifications (الإشعارات) ──────────────────────
    // يدمج إشعارات Laravel الداخلية مع إشعارات school_notifications في قائمة واحدة
    Route::get('notifications', function () {
        $user = auth()->user();

        // 1. جلب إشعارات Laravel الداخلية (من جدول notifications)
        $laravelNotifs = $user->notifications()->limit(20)->get()->map(function ($n) {
            return [
                'id' => $n->id,
                'source' => 'laravel',
                'title' => $n->data['title'] ?? ($n->data['message'] ?? 'إشعار'),
                'message' => $n->data['message'] ?? $n->data['title'] ?? '',
                'type' => $n->data['type'] ?? 'info',
                'link' => $n->data['link'] ?? null,
                'is_read' => !is_null($n->read_at),
                'created_at' => $n->created_at->toISOString(),
            ];
        });

        // 2. جلب إشعارات school_notifications
        $schoolNotifs = \App\Models\SchoolNotification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => 'school_' . $n->id,
                    'source' => 'school',
                    'title' => $n->title,
                    'message' => $n->message,
                    'type' => $n->type ?? 'info',
                    'link' => $n->link,
                    'is_read' => (bool) $n->is_read,
                    'created_at' => $n->created_at->toISOString(),
                ];
            });

        // 3. دمج وترتيب حسب الأحدث
        $all = $laravelNotifs->merge($schoolNotifs)->sortByDesc('created_at')->values();

        // 4. حساب غير المقروءة
        $unreadCount = $all->where('is_read', false)->count();

        return response()->json([
            'data' => $all->take(20),
            'unread_count' => $unreadCount,
        ]);
    })->name('notifications.index');

    Route::post('notifications/mark-read', function () {
        $user = auth()->user();
        // تحديد إشعارات Laravel كمقروءة
        $user->unreadNotifications->markAsRead();
        // تحديد إشعارات school_notifications كمقروءة
        \App\Models\SchoolNotification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        return response()->json(['success' => true]);
    })->name('notifications.markRead');

    Route::post('notifications/{id}/read', function ($id) {
        $user = auth()->user();
        // التحقق من مصدر الإشعار
        if (str_starts_with($id, 'school_')) {
            $schoolId = str_replace('school_', '', $id);
            \App\Models\SchoolNotification::where('id', $schoolId)
                ->where('user_id', $user->id)
                ->update(['is_read' => true]);
        } else {
            $notification = $user->notifications()->findOrFail($id);
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    })->name('notifications.read');

    // حذف إشعار معين عبر المعرف
    Route::delete('notifications/{id}', function ($id) {
        $user = auth()->user();
        // التحقق من مصدر الإشعار
        if (str_starts_with($id, 'school_')) {
            $schoolId = str_replace('school_', '', $id);
            \App\Models\SchoolNotification::where('id', $schoolId)
                ->where('user_id', $user->id)
                ->delete();
        } else {
            $user->notifications()->where('id', $id)->delete();
        }
        return response()->json(['success' => true]);
    })->name('notifications.destroy');

    // ─── Settings (الإعدادات) ───────────────────────────
    Route::get('settings', function () {
        return response()->json(\App\Models\Setting::getAllCached());
    })->name('settings.index');
});
