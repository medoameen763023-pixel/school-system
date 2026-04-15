<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;

/**
 * متحكم التقويم المشترك - SharedCalendarController
 * 
 * يختص بعرض أحداث التقويم المدرسي (مثل الإجازات والمناسبات) لجميع 
 * المستخدمين في النظام بغض النظر عن صلاحياتهم (مدير، معلم، طالب، ولي أمر).
 */
class SharedCalendarController extends Controller
{
    /**
     * جلب الفعاليات والأحداث المسجلة وعرضها مرتبة تنازلياً حسب تاريخ البداية.
     */
    public function index()
    {
        $events = CalendarEvent::orderBy('start_date', 'desc')->paginate(20);
        return view('shared.calendar', compact('events'));
    }
}
