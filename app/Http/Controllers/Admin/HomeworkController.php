<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHomeworkRequest;
use App\Models\Homework;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم إدارة الواجبات المدرسية - HomeworkController
 * 
 * يتيح للمعلمين (أو الإدارة نيابة عنهم) إضافة الواجبات للطلاب.
 * يتضمن إمكانية إرفاق ملفات، وتحديد تاريخ الاستحقاق، وعرض الواجبات المفلترة.
 */
class HomeworkController extends Controller
{
    /**
     * تفعيل نظام الصلاحيات تلقائياً لجميع الدوال (Resource Policies).
     * المعلم يرى واجباته فقط، بينما المدير يرى كل شيء.
     */
    public function __construct()
    {
        $this->authorizeResource(Homework::class, 'homework');
    }

    /**
     * عرض قائمة الواجبات المدرسية مع إمكانية الفلترة.
     * يدعم الفلترة حسب الصف والشعبة.
     */
    public function index(Request $request)
    {
        $classes = SchoolClass::all(); // جلب جميع الصفوف لقائمة الفلترة
        $subjects = Subject::all(); // Subjects list for the create form inside the index view
        
        $query = Homework::with(['schoolClass', 'section', 'subject', 'teacher']);

        // تطبيق فلتر الصف إذا تم اختياره
        if ($request->class_id) {
            $query->where('class_id', $request->class_id);
        }
        // تطبيق فلتر الشعبة إذا تم اختياره
        if ($request->section_id) {
            $query->where('section_id', $request->section_id);
        }

        // عرض 10 واجبات في الصفحة مرتبة من الأحدث للأقدم
        $homeworks = $query->latest()->paginate(10);

        return view('admin.homework.index', compact('homeworks', 'classes', 'subjects'));
    }

    /**
     * عرض نموذج إضافة واجب مدرسي جديد.
     */
    public function create()
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        return view('admin.homework.create', compact('classes', 'subjects'));
    }

    /**
     * حفظ الواجب المدرسي في قاعدة البيانات ورفع المرفق (إن وُجد).
     */
    public function store(StoreHomeworkRequest $request)
    {
        $validated = $request->validated();

        $teacherId = 1;
        // التحقق مما إذا كان المستخدم الحالي معلماً ليتم ربط الواجب به
        if (Auth::user()->role == 'teacher') {
            $teacher = Teacher::where('user_id', Auth::id())->first();
            $teacherId = $teacher ? $teacher->id : 1;
        } else {
             // حالة مؤقتة: إذا كان المدير هو من يضيف الواجب يتم تعيين أول معلم (يمكن تحسينها لاختيار المعلم من القائمة)
             $teacher = Teacher::first();
             $teacherId = $teacher->id ?? 1;
        }

        $homework = new Homework();
        $homework->title = $validated['title'];
        $homework->description = $validated['description'];
        $homework->class_id = $validated['class_id'];
        $homework->section_id = $validated['section_id'];
        $homework->subject_id = $validated['subject_id'];
        $homework->teacher_id = $teacherId;
        $homework->due_date = $validated['due_date'];
        $homework->status = 'active';

        // رفع الملف المرفق وتخزين مساره (في مجلد public/storage/homeworks)
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('homeworks', 'public');
            $homework->attachment = $path;
        }

        $homework->save();

        return redirect()->route('admin.homework.index')->with('success', __('Homework assigned successfully.'));
    }

    /**
     * حذف الواجب المدرسي.
     * ملاحظة: يفضل تفعيل الحذف الناعم (SoftDeletes) لاحقاً إذا احتجنا لاسترجاعه.
     */
    public function destroy(Homework $homework)
    {
        $homework->delete();
        return redirect()->back()->with('success', __('Homework deleted successfully.'));
    }
}
