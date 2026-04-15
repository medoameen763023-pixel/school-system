<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Setting;
use App\Models\TransportSubscriber;
use App\Models\FeeInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * متحكم إدارة الطلاب - StudentController
 * 
 * يتعامل مع جميع عمليات CRUD للطلاب (عرض، إضافة، تعديل، حذف).
 * يتضمن أيضاً إنشاء شهادة الطالب وبطاقة الهوية المدرسية PDF.
 * يستخدم Form Requests للتحقق من المدخلات.
 */
class StudentController extends Controller
{
    /**
     * تفعيل نظام الصلاحيات تلقائياً لجميع الدوال.
     * يتحقق من صلاحية المستخدم لكل عملية (view, create, update, delete).
     */
    public function __construct()
    {
        $this->authorizeResource(Student::class, 'student');
    }

    /**
     * عرض قائمة الطلاب مع إمكانية التصفية حسب الصف.
     * يعرض 15 طالب في كل صفحة مع ترقيم الصفحات.
     */
    public function index(Request $request)
    {
        $query = Student::with(['user', 'schoolClass', 'section'])->orderBy('full_name_ar');

        // تصفية حسب الصف إذا تم تحديده
        if ($request->has('class_id') && $request->class_id != '') {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->paginate(15);
        $classes = SchoolClass::orderBy('grade_level')->orderBy('name_ar')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    /**
     * عرض نموذج إضافة طالب جديد.
     */
    public function create()
    {
        $classes = SchoolClass::orderBy('grade_level')->orderBy('name_ar')->get();
        return view('admin.students.create', compact('classes'));
    }

    /**
     * حفظ طالب جديد في قاعدة البيانات.
     * 
     * العملية تتم داخل Transaction لضمان إنشاء كلا السجلين معاً:
     * 1. إنشاء حساب مستخدم (User) بدور "student"
     * 2. إنشاء سجل طالب (Student) مرتبط بالحساب
     * إذا فشلت أي خطوة يتم التراجع عن الكل (Rollback).
     */
    public function store(StoreStudentRequest $request)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            // الخطوة 1: إنشاء حساب المستخدم لتسجيل الدخول
            $user = User::create([
                'name' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student',
                'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'status' => 'active',
            ]);

            // الخطوة 2: إنشاء بيانات الطالب المدرسية
            Student::create([
                'user_id' => $user->id,
                'student_id' => $validated['student_id'],
                'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'class_id' => $validated['class_id'],
                'section_id' => $validated['section_id'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'parent_name' => $validated['parent_name'],
                'parent_phone' => $validated['parent_phone'],
                'address' => $validated['address'] ?? null,
                'status' => 'active',
            ]);

            DB::commit();

            return redirect()->route('admin.students.index')->with('success', __('Student added successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error adding student: ' . $e->getMessage()))->withInput();
        }
    }

    /**
     * عرض نموذج تعديل بيانات طالب.
     */
    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('grade_level')->orderBy('name_ar')->get();
        $sections = Section::where('class_id', $student->class_id)->orderBy('section_name')->get();
        return view('admin.students.edit', compact('student', 'classes', 'sections'));
    }

    /**
     * تحديث بيانات طالب في قاعدة البيانات.
     * يحدّث حساب المستخدم وبيانات الطالب معاً داخل Transaction.
     * كلمة المرور تُحدّث فقط إذا تم تقديم كلمة مرور جديدة.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            // تحديث حساب المستخدم
            $user = $student->user;
            if ($user) {
                $user->update([
                    'name' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                    'email' => $validated['email'],
                    'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                    'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                ]);

                // تحديث كلمة المرور فقط إذا تم إدخال واحدة جديدة
                if (!empty($validated['password'])) {
                    $user->update(['password' => Hash::make($validated['password'])]);
                }
            }

            // تحديث بيانات الطالب المدرسية
            $student->update([
                'student_id' => $validated['student_id'],
                'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'class_id' => $validated['class_id'],
                'section_id' => $validated['section_id'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'parent_name' => $validated['parent_name'],
                'parent_phone' => $validated['parent_phone'],
                'address' => $validated['address'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('admin.students.index')->with('success', __('Student updated successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error updating student: ' . $e->getMessage()))->withInput();
        }
    }

    /**
     * حذف طالب من قاعدة البيانات.
     * يحذف سجل الطالب وحساب المستخدم المرتبط به معاً.
     */
    public function destroy(Student $student)
    {
        try {
            DB::beginTransaction();
            $user = $student->user;
            $student->delete();
            if ($user) $user->delete();
            DB::commit();
            return redirect()->back()->with('success', __('Student deleted successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error deleting student.'));
        }
    }

    /**
     * إنشاء شهادة درجات الطالب (PDF).
     * 
     * تحسب مجاميع الفصلين والمجموع الكلي والنسبة المئوية والتقدير
     * لجميع المواد التي درسها الطالب في السنة الدراسية الحالية.
     */
    public function certificate(Student $student)
    {
        $student->load(['user', 'schoolClass', 'section']);
        $settings = Setting::getAllCached();
        $academic_year = $settings['academic_year']['ar'] ?? date('Y');

        // جلب المواد التي لديه درجات فيها
        $subjects = Subject::whereHas('grades', function ($q) use ($student, $academic_year) {
            $q->where('student_id', $student->id)->where('academic_year', $academic_year);
        })->get();

        $gradeData = [];
        $grandTotal = 0;    // المجموع الكلي لجميع المواد
        $maxPossible = 0;   // أقصى مجموع ممكن

        foreach ($subjects as $subject) {
            $sem1 = Grade::calculateSemesterTotal($student->id, $subject->id, '1', $academic_year);
            $sem2 = Grade::calculateSemesterTotal($student->id, $subject->id, '2', $academic_year);
            $yearTotal = Grade::calculateYearTotal($student->id, $subject->id, $academic_year);

            $gradeData[] = [
                'subject' => $subject,
                'sem1_total' => $sem1,      // مجموع الفصل الأول (من 50)
                'sem2_total' => $sem2,      // مجموع الفصل الثاني (من 50)
                'year_total' => $yearTotal, // المجموع الكلي (من 100)
            ];

            $grandTotal += $yearTotal;
            $maxPossible += Grade::MAX_TOTAL;
        }

        // حساب النسبة المئوية والتقدير
        $percentage = $maxPossible > 0 ? round(($grandTotal / $maxPossible) * 100, 1) : 0;
        $rating = Grade::getRating($percentage);

        return view('pdf.student_certificate', compact(
            'student', 'academic_year', 'gradeData',
            'grandTotal', 'maxPossible', 'percentage', 'rating'
        ));
    }

    /**
     * إنشاء بطاقة هوية الطالب المدرسية (PDF).
     * 
     * تتضمن: بيانات الطالب، حالة اشتراك النقل، حالة سداد الرسوم،
     * ورمز QR يحتوي على معلومات الطالب لمسحها بالقارئ.
     */
    public function idCard(Student $student)
    {
        $student->load(['user', 'schoolClass', 'section']);
        $settings = Setting::getAllCached();
        $academic_year = $settings['academic_year']['ar'] ?? date('Y');

        // التحقق من اشتراك النقل المدرسي
        $hasTransport = TransportSubscriber::where('student_id', $student->id)
            ->exists();

        // التحقق من حالة سداد الرسوم
        $totalFees = FeeInvoice::where('student_id', $student->id)
            ->where('academic_year', $academic_year)->sum('amount');
        $totalDiscount = FeeInvoice::where('student_id', $student->id)
            ->where('academic_year', $academic_year)->sum('discount_amount');
        $invoiceIds = FeeInvoice::where('student_id', $student->id)
            ->where('academic_year', $academic_year)->pluck('id');
        $totalPaid = \App\Models\Receipt::whereIn('fee_invoice_id', $invoiceIds)->sum('amount');
        $netFees = $totalFees - ($totalDiscount ?? 0);
        $feesPaid = $totalPaid >= $netFees; // هل تم السداد بالكامل؟

        // بيانات رمز QR (JSON مشفر بالعربية)
        $qrData = json_encode([
            'name' => $student->full_name_ar,
            'id' => $student->student_id,
            'class' => $student->schoolClass->name_ar ?? '',
            'section' => $student->section->name ?? '',
            'year' => $academic_year,
            'transport' => $hasTransport ? 'مشترك' : 'غير مشترك',
            'fees' => $feesPaid ? 'مسدد' : 'غير مكتمل',
        ], JSON_UNESCAPED_UNICODE);

        return view('pdf.student_id_card', compact(
            'student', 'academic_year', 'qrData', 'hasTransport', 'feesPaid'
        ));
    }
}
