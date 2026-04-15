<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplication;
use Illuminate\Http\Request;

/**
 * متحكم طلبات القبول والتسجيل - AdmissionController
 * 
 * يختص بمراجعة طلبات الانضمام للمدرسة المقدمة عبر الموقع الإلكتروني (الواجهة الأمامية).
 * يتيح للإدارة قبول الطلب (مما ينشئ حساب مستخدم وطالب آلياً) أو رفضه/حذفه.
 */
class AdmissionController extends Controller
{
    /**
     * عرض قائمة طلبات القبول الواردة.
     */
    public function index()
    {
        $applications = AdmissionApplication::latest()->paginate(20);
        return view('admin.admissions.index', compact('applications'));
    }

    /**
     * عرض تفاصيل طلب قبول محدد (البيانات الشخصية للطالب وولي الأمر).
     */
    public function show(AdmissionApplication $admission)
    {
        return view('admin.admissions.show', compact('admission'));
    }

    /**
     * الموافقة على طلب القبول (تسجيل طالب جديد).
     * يقوم النظام بتوليد اسم مستخدم عشوائي وكلمة مرور افتراضية (12345678)،
     * وإنشاء سجل مستخدم (User) وسجل طالب (Student) وربطهم معاً باستخدام Transaction.
     */
    public function approve(Request $request, AdmissionApplication $admission)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            // توليد اسم مستخدم عشوائي بناءً على التاريخ ورقم عشوائي
            $fullName = $admission->student_first_name . ' ' . $admission->student_last_name;
            $parentName = $admission->parent_first_name . ' ' . $admission->parent_last_name;
            
            // إنشاء حساب المستخدم للدخول إلى النظام
            $user = \App\Models\User::create([
                'name' => $fullName,
                'username' => $username,
                'email' => $username . '@school.local',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'role' => 'student',
                'full_name_ar' => $fullName,
                'full_name_en' => $fullName,
                'status' => 'active',
            ]);

            // إنشاء السجل الأكاديمي للطالب وربطه بالمستخدم والصف الدراسي
            \App\Models\Student::create([
                'user_id' => $user->id,
                'student_id' => 'STU-' . strtoupper(substr(uniqid(), -5)),
                'full_name_ar' => $fullName,
                'full_name_en' => $fullName,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'date_of_birth' => $admission->date_of_birth,
                'gender' => $admission->gender,
                'parent_name' => $parentName,
                'parent_phone' => $admission->parent_phone,
                'address' => $admission->address,
                'status' => 'active',
            ]);

            // تحديث حالة الطلب إلى "مقبول"
            $admission->update(['status' => 'approved']);

            \Illuminate\Support\Facades\DB::commit();

            return back()->with('success', __('Application approved and Student created successfully. Username:') . ' ' . $username . ' ' . __('Password:') . ' 12345678');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error', __('Error approving application: ') . $e->getMessage());
        }
    }

    /**
     * رفض طلب القبول (تحديث حالته إلى مرفوض).
     */
    public function reject(AdmissionApplication $admission)
    {
        $admission->update(['status' => 'rejected']);
        return back()->with('success', __('Application rejected'));
    }

    /**
     * حذف طلب القبول نهائياً من قاعدة البيانات.
     */
    public function destroy(AdmissionApplication $admission)
    {
        $admission->delete();
        return redirect()->route('admin.admissions.index')->with('success', __('Application deleted'));
    }
}
