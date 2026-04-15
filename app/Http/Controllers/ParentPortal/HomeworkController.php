<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\Student;

/**
 * متحكم وظائف وواجبات الأبناء - HomeworkController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر متابعة الواجبات المنزلية والمهام المطلوبة من أبنائه
 * حسب شعبهم وموادهم الدراسية لمتابعة إنجازهم المستمر.
 */
class HomeworkController extends Controller
{
    /**
     * عرض قائمة بأحدث الواجبات المطلوبة من كل ابن على حدة.
     */
    public function index()
    {
        $user = auth()->user();
        $parent = $user;
        $students = $parent ? $parent->children : collect();
        $homeworkData = [];

        foreach ($students as $student) {
            // جلب أحدث 20 واجب منزلي مقرر على شعبة هذا الابن
            $homeworkData[$student->full_name_ar] = Homework::with(['subject', 'teacher'])
                ->where('section_id', $student->section_id)
                ->orderBy('due_date', 'desc')
                ->take(20)
                ->get();
        }

        return view('parent.homework.index', compact('homeworkData', 'students'));
    }
}
