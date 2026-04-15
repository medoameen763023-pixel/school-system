<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم الإعلانات المدرسية - AnnouncementController
 * 
 * يتيح للإدارة نشر إعلانات وتعاميم تستهدف فئات معينة (المعلمين، الطلاب، أولياء الأمور، أو الجميع)،
 * مع إمكانية تخصيص الإعلان لصف دراسي محدد وتحديد فترة ظهوره.
 */
class AnnouncementController extends Controller
{
    /**
     * تطبيق الصلاحيات على دوال المتحكم بناءً على سياسة الإعلانات (Policy).
     */
    public function __construct()
    {
        $this->authorizeResource(Announcement::class, 'announcement');
    }

    /**
     * عرض قائمة الإعلانات المنشورة في لوحة الإعلانات.
     */
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    /**
     * عرض شاشة إنشاء إعلان أو تعميم جديد.
     */
    public function create()
    {
        $classes = SchoolClass::all();
        return view('admin.announcements.create', compact('classes'));
    }

    /**
     * تخزين الإعلان في قاعدة البيانات وإرسال إشعارات فورية للفئة المستهدفة.
     */
    public function store(StoreAnnouncementRequest $request)
    {
        $validated = $request->validated();

        $announcement = Announcement::create([
            'title_ar' => $validated['title_ar'],
            'title_en' => $validated['title_en'],
            'content_ar' => $validated['content_ar'],
            'content_en' => $validated['content_en'],
            'target_audience' => $validated['target_audience'],
            'class_id' => $validated['class_id'] ?? null,
            'priority' => $validated['priority'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'created_by' => Auth::id(),
        ]);

        // إطلاق إشعارات فورية للفئة المستهدفة عبر خدمة الإشعارات
        app(\App\Services\NotificationService::class)->notifyNewAnnouncement($announcement);

        return redirect()->route('admin.announcements.index')->with('success', __('Announcement created successfully.'));
    }

    /**
     * حذف الإعلان.
     */
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->back()->with('success', __('Announcement deleted successfully.'));
    }
}
