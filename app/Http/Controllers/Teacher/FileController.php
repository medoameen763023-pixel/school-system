<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\FileUpload;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

/**
 * متحكم إدارة الملفات السحابية للمعلم - FileController (لوحة المعلم)
 * 
 * يتيح للمعلم رفع ومشاركة ملفات وموارد دراسية (مناهج، واجبات، عروض تقديمية)
 * وإتاحتها لطلابه بناءً على الصف أو المادة المحددة.
 */
class FileController extends Controller
{
    /**
     * استعراض قائمة الملفات التي قام هذا المعلم برفعها مسبقاً.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $files = FileUpload::with('media')->where('uploaded_by', $teacher->user_id ?? $teacher->id ?? 0)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('teacher.files.index', compact('files'));
    }

    /**
     * شاشة رفع ملف دراسي جديد، تتطلب تحديد مساره ضمن التصنيفات (مادة/صف).
     */
    public function create()
    {
        $classes = SchoolClass::with('sections')->get();
        $subjects = Subject::all();
        return view('teacher.files.create', compact('classes', 'subjects'));
    }

    /**
     * حفظ وتوثيق الملف المرفوع في قاعدة البيانات وربطه بمكتبة MediaLibrary.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
            'category' => 'required|in:curriculum,homework,exam,presentation',
            'class_id' => 'nullable|exists:classes,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $fileUpload = FileUpload::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'category' => $request->category,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'uploaded_by' => auth()->id(),
        ]);

        $fileUpload->addMedia($request->file('file'))->toMediaCollection('default');

        return redirect()->route('teacher.files.index')->with('success', __('Created successfully'));
    }

    /**
     * حذف الملف المرفوع نهائياً. يتم التأكد من أن حذفه مقصور على رافعه فقط.
     */
    public function destroy(FileUpload $file)
    {
        if ($file->uploaded_by != auth()->id()) {
            abort(403);
        }
        $file->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
