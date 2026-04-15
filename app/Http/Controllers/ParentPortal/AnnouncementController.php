<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Carbon\Carbon;

/**
 * متحكم الإعلانات - AnnouncementController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر استعراض الإعلانات والتعاميم المدرسية الموجهة 
 * لأولياء الأمور أو للجميع، مرتبة حسب الأولوية وتاريخ النشر.
 */
class AnnouncementController extends Controller
{
    /**
     * عرض قائمة الإعلانات المدرسية الفعالة حالياً والموجهة لأولياء الأمور.
     */
    public function index()
    {
        // جلب الإعلانات الموجهة للجميع أو لأولياء الأمور تحديداً، والتي تقع ضمن تاريخ الصلاحية
        $announcements = Announcement::whereIn('target_audience', ['all', 'parents'])
            ->where('start_date', '<=', Carbon::today())
            ->where('end_date', '>=', Carbon::today())
            ->orderBy('priority', 'desc')
            ->latest()
            ->paginate(15);

        return view('parent.announcements.index', compact('announcements'));
    }
}
