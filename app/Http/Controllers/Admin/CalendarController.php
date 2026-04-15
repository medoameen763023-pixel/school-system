<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\CalendarEvent;

/**
 * متحكم إدارة التقويم المدرسي الفعاليات - CalendarController
 * 
 * يتيح للإدارة إضافة الفعاليات والأنشطة والعطلات الرسمية للتقويم المدرسي.
 */
class CalendarController extends Controller
{
    /**
     * عرض قائمة الفعاليات والأحداث المجدولة.
     */
    public function index()
    {
        $events = CalendarEvent::orderBy('start_date', 'desc')->paginate(20);
        return view('admin.calendar.index', compact('events'));
    }

    /**
     * عرض شاشة إضافة فعالية جديدة في التقويم.
     */
    public function create()
    {
        return view('admin.calendar.create');
    }

    /**
     * حفظ الفعالية الجديدة في التقويم.
     * يسجل النظام هوية من قام بإنشائها (مدير النظام).
     */
    public function store(StoreEventRequest $request)
    {
        CalendarEvent::create(array_merge($request->validated(), ['created_by' => auth()->id()]));

        return redirect()->route('admin.calendar.index')->with('success', __('Created successfully'));
    }

    /**
     * حذف موعد فعالية مسجلة بالتقويم المدرسي.
     */
    public function destroy(CalendarEvent $calendar)
    {
        $calendar->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
