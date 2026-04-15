<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\BorrowBookRequest;
use App\Models\Book;
use App\Models\BookBorrowing;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * متحكم إدارة مكتبة المدرسة - LibraryController
 * 
 * يتيح للإدارة تسجيل الكتب، فئات الكتب، وتتبع عمليات الاستعارة والإرجاع.
 * يحسب آلياً النسخ المتاحة و المتأخرة (Overdue).
 */
class LibraryController extends Controller
{
    /**
     * عرض الصفحة الرئيسية للمكتبة (الكتب، سجلات الاستعارة، والإحصائيات).
     */
    public function index(Request $request)
    {
        $subjects = Subject::all();
        $tab      = $request->get('tab', 'books');

        $query = Book::with('subject');
        if ($request->subject_id) $query->where('subject_id', $request->subject_id);
        if ($request->category)   $query->where('category', $request->category);

        $books = $query->latest()->paginate(12);

        // جلب الاستعارات النشطة وتحديث الحالات المتأخرة آلياً
        BookBorrowing::where('status', 'borrowed')
                     ->where('due_date', '<', today())
                     ->update(['status' => 'overdue']);

        $borrowings = BookBorrowing::with(['book', 'student'])
            ->whereIn('status', ['borrowed', 'overdue'])
            ->orderBy('due_date', 'asc')
            ->get();

        // إحصائيات سريعة للوحة تحكم المكتبة
        $stats = [
            'total_books'    => Book::count(),
            'total_copies'   => Book::sum('total_copies'),
            'borrowed'       => BookBorrowing::where('status', 'borrowed')->count(),
            'overdue'        => BookBorrowing::where('status', 'overdue')->count(),
            'returned_total' => BookBorrowing::where('status', 'returned')->count(),
        ];

        $mostBorrowed = BookBorrowing::select('book_id', DB::raw('count(*) as borrow_count'))
            ->with('book')
            ->groupBy('book_id')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        // جلب الطلاب النشطين لتسهيل عملية الاستعارة في النافذة المنبثقة (Modal)
        $students = Student::with('user')->where('status', 'active')->get();

        return view('admin.library.index', compact(
            'books', 'subjects', 'tab', 'borrowings', 'stats', 'mostBorrowed', 'students'
        ));
    }

    /**
     * عرض شاشة إضافة كتاب جديد למكتبة.
     */
    public function create()
    {
        $subjects = Subject::all();
        return view('admin.library.create', compact('subjects'));
    }

    /**
     * التقاط بيانات الكتاب الجديد وتخزينه في المكتبة (بما فيه رفع صور الغلاف والملفات المرفقة).
     */
    public function store(StoreBookRequest $request)
    {
        $book = new Book();
        $book->title_ar          = $request->title_ar;
        $book->title_en          = $request->title_en ?? $request->title_ar;
        $book->author            = $request->author;
        $book->isbn              = $request->isbn;
        $book->category          = $request->category;
        $book->subject_id        = $request->subject_id;
        $book->description_ar    = $request->description_ar;
        $book->description_en    = $request->description_en;
        $book->total_copies      = $request->total_copies ?? 1;
        $book->available_copies  = $request->total_copies ?? 1;
        $book->added_by          = Auth::id();
        $book->file_path         = '';

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('library/files', 'public');
            $book->file_path = $path;
        }
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('library/covers', 'public');
            $book->cover_image = $path;
        }

        $book->save();

        return redirect()->route('admin.library.index')->with('success', __('Book added successfully.'));
    }

    /**
     * حذف كتاب من المكتبة. يمنع الحذف إذا كانت هناك نسخ مستعارة منه حالياً.
     */
    public function destroy(Book $library)
    {
        if ($library->activeBorrowings()->count() > 0) {
            return redirect()->back()->with('error', __('Cannot delete - book has active borrowings.'));
        }

        if ($library->file_path)  Storage::disk('public')->delete($library->file_path);
        if ($library->cover_image) Storage::disk('public')->delete($library->cover_image);

        $library->delete();
        return redirect()->back()->with('success', __('Book deleted successfully.'));
    }

    /**
     * إضافة سجل استعارة جديد لطالب محدد، وتقليل عدد النسخ المتاحة (Available Copies) للكتاب.
     * يُستخدم Transaction لضمان سلامة قاعدة البيانات والاحتفاظ بتزامن العدد.
     */
    public function borrow(BorrowBookRequest $request)
    {
        $book = Book::findOrFail($request->book_id);

        if (($book->available_copies ?? 0) <= 0) {
            return redirect()->back()->with('error', __('No available copies of this book.'));
        }

        DB::beginTransaction();
        try {
            BookBorrowing::create([
                'book_id'     => $book->id,
                'student_id'  => $request->student_id,
                'borrow_date' => today(),
                'due_date'    => $request->due_date,
                'status'      => 'borrowed',
                'issued_by'   => Auth::id(),
            ]);
            $book->decrement('available_copies');
            DB::commit();
            return redirect()->back()->with('success', __('Book borrowed successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('An error occurred during borrowing.'));
        }
    }

    /**
     * إرجاع كتاب مستعار، وتحديث حالته لـ 'returned'، مع إضافة نسخة للจำนวน المتاح من الكتاب.
     */
    public function returnBook(Request $request)
    {
        $borrowing = BookBorrowing::findOrFail($request->borrowing_id);

        if ($borrowing->status === 'returned') {
            return redirect()->back()->with('error', __('This book is already returned.'));
        }

        DB::beginTransaction();
        try {
            $borrowing->update([
                'status'      => 'returned',
                'return_date' => today(),
            ]);
            Book::where('id', $borrowing->book_id)->increment('available_copies');
            DB::commit();
            return redirect()->back()->with('success', __('Book returned successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('An error occurred during return.'));
        }
    }
}
