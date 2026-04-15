<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookBorrowing;

/**
 * متحكم استعراض المكتبة - LibraryController (لوحة الطالب)
 * 
 * يتيح للطالب استعراض الكتب المتاحة في مكتبة المدرسة، 
 * ومتابعة الكتب التي قام باستعارتها حالياً.
 */
class LibraryController extends Controller
{
    /**
     * عرض قائمة الكتب المتاحة، وسجل استعارات الطالب النشطة.
     */
    public function index()
    {
        $student = auth()->user()->student;
        $books = Book::with('subject')->latest()->paginate(20);
        $borrowed = collect();
        if ($student) {
            $borrowed = BookBorrowing::with('book')
                ->where('student_id', $student->id)
                ->where('status', 'borrowed')
                ->get();
        }

        return view('student.library.index', compact('books', 'borrowed'));
    }
}
