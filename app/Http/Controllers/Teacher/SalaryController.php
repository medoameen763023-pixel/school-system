<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

/**
 * متحكم استعراض الرواتب - SalaryController (لوحة المعلم)
 * 
 * يسمح للمعلم بعرض تفاصيل راتبه الشهري، السلف المخصومة، والمفردات الأخرى 
 * التي تديرها إدارة الموارد البشرية.
 */
class SalaryController extends Controller
{
    /**
     * عرض تفاصيل راتب المعلم الحالي.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        return view('teacher.salaries.index', compact('teacher'));
    }
}
