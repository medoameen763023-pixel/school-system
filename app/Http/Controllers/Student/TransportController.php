<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TransportSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم النقل المدرسي - TransportController (لوحة الطالب)
 * 
 * يتيح للطالب استعراض تفاصيل اشتراكه في حافلات النقل المدرسي (إن وُجدت)،
 * بما في ذلك خط السير، رقم المركبة، وبيانات السائق.
 */
class TransportController extends Controller
{
    /**
     * عرض تفاصيل اشتراك النقل المدرسي الخاص بالطالب الحالي.
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        $subscription = null;
        if ($student) {
            $subscription = TransportSubscriber::with(['route', 'vehicle'])
                ->where('student_id', $student->id)
                ->first();
        }

        return view('student.transport.index', compact('subscription'));
    }
}
