<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeeklyPlan;
use App\Models\Teacher;
use Illuminate\Http\Request;

/**
 * متحكم إدارة الخطط الأسبوعية - WeeklyPlanController
 * 
 * يتيح للإدارة الاطلاع على الخطط الأسبوعية المرفوعة من المعلمين.
 * يمكن للإدارة مراجعة الخطط واعتمادها (Approved) أو رفضها إعادتها للمسودة (Draft).
 */
class WeeklyPlanController extends Controller
{
    /**
     * عرض قائمة الخطط الأسبوعية مع إمكانية الفلترة.
     * يدعم الفلترة حسب المعلم وحسب حالة الخطة (مسودة، معتمدة، مقدمة).
     */
    public function index(Request $request)
    {
        $query = WeeklyPlan::with(['teacher', 'subject', 'schoolClass', 'section']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        $plans = $query->orderBy('created_at', 'desc')->paginate(20);
        $teachers = Teacher::all();

        return view('admin.weekly-plans.index', compact('plans', 'teachers'));
    }

    /**
     * عرض تفاصيل خطة أسبوعية محددة.
     */
    public function show(WeeklyPlan $weeklyPlan)
    {
        $weeklyPlan->load(['teacher', 'subject', 'schoolClass', 'section']);
        return view('admin.weekly-plans.show', compact('weeklyPlan'));
    }

    /**
     * اعتماد (الموافقة على) خطة أسبوعية.
     */
    public function approve(WeeklyPlan $weeklyPlan)
    {
        $weeklyPlan->update(['status' => 'approved']);
        return back()->with('success', __('Approved'));
    }

    /**
     * رفض خطة أسبوعية (إعادتها لحالة المسودة ليتمكن المعلم من تعديلها).
     */
    public function reject(Request $request, WeeklyPlan $weeklyPlan)
    {
        $weeklyPlan->update(['status' => 'draft']);
        return back()->with('success', __('Rejected'));
    }
}
