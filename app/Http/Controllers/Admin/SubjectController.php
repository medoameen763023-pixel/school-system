<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubjectRequest;
use App\Models\Subject;

/**
 * متحكم إدارة المواد الدراسية - SubjectController
 * 
 * يتعامل مع عمليات CRUD للمواد الدراسية (رياضيات، علوم، إلخ).
 */
class SubjectController extends Controller
{
    /**
     * عرض قائمة جميع المواد الدراسية مرتبة أبجدياً.
     */
    public function index()
    {
        $subjects = Subject::orderBy('name_ar')->get();
        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * حفظ مادة دراسية جديدة.
     */
    public function store(StoreSubjectRequest $request)
    {
        Subject::create($request->validated());

        return redirect()->back()->with('success', __('Subject created successfully.'));
    }

    /**
     * تحديث بيانات مادة دراسية.
     */
    public function update(StoreSubjectRequest $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $subject->update($request->validated());

        return redirect()->back()->with('success', __('Subject updated successfully.'));
    }

    /**
     * حذف مادة دراسية.
     */
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->back()->with('success', __('Subject deleted successfully.'));
    }
}
