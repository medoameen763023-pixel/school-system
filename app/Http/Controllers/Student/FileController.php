<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\FileUpload;

/**
 * متحكم إدارة الملفات والموارد الدراسية - FileController (لوحة الطالب)
 * 
 * يتيح للطالب استعراض وتنزيل الملفات والمواد التعليمية المرفوعة بواسطة
 * معلميه أو الإدارة والمخصصة لصفه بشكل محدد أو الملفات العامة.
 */
class FileController extends Controller
{
    /**
     * استعراض قائمة بجميع الملفات المتاحة لهذا الطالب.
     */
    public function index()
    {
        $student = auth()->user()->student;
        // جلب الملفات الخاصة بصف هذا الطالب بالإضافة لتلك المتاحة للجميع (null)
        $files = FileUpload::with('media')->where(function ($q) use ($student) {
            $q->where('class_id', $student->class_id ?? 0)
              ->orWhereNull('class_id');
        })->orderBy('created_at', 'desc')->paginate(20);

        return view('student.files.index', compact('files'));
    }

    /**
     * تنزيل الملف المحدد من الخادم إلى جهاز الطالب.
     */
    public function download(FileUpload $file)
    {
        $media = $file->getFirstMedia('default');
        if (!$media) {
            return back()->with('error', 'File not found');
        }
        return response()->download($media->getPath(), $media->file_name);
    }
}
