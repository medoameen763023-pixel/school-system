<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\TransportSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم النقل المدرسي للأبناء - TransportController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر استعراض تفاصيل اشتراكات حافلات النقل المدرسي لجميع أبنائه،
 * كالخطوط الزمنية، وبيانات المركبة المستقلة لكل ابن.
 */
class TransportController extends Controller
{
    /**
     * عرض قائمة باشتراكات النقل الحالية لجميع أبناء ولي الأمر الحالي.
     */
    public function index()
    {
        $parentUserId = Auth::id();
        
        // جمع أرقام (ID) جميع الأبناء المرتبطين بولي الأمر
        $childrenIds = \App\Models\Student::whereHas('parents', function($query) use ($parentUserId) {
            $query->where('users.id', $parentUserId);
        })->pluck('id')->toArray();
        
        $subscriptions = [];
        if (!empty($childrenIds)) {
            // جلب تفاصيل الاستراكات الحالية لهؤلاء الأبناء
            $subscriptions = TransportSubscriber::with(['student', 'route', 'vehicle'])
                ->whereIn('student_id', $childrenIds)
                ->get();
        }

        return view('parent.transport.index', compact('subscriptions'));
    }
}
