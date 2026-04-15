<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج طلب القبول الإلكتروني - AdmissionApplication Model
 * 
 * يمثل طلب تسجيل طالب جديد في المدرسة عبر النموذج الإلكتروني العام.
 * يحتوي على بيانات الطالب وولي الأمر والمرفقات المطلوبة.
 * يمر بمراحل: مُقدّم → قيد المراجعة → مقبول/مرفوض.
 * 
 * الجدول: admission_applications
 */
class AdmissionApplication extends Model
{
    protected $fillable = [
        'student_first_name',    // الاسم الأول للطالب
        'student_last_name',     // اسم العائلة
        'level',                 // المرحلة: elementary, middle, high
        'grade_level',           // الصف المطلوب
        'date_of_birth',         // تاريخ الميلاد
        'gender',                // الجنس: male, female
        'parent_first_name',     // الاسم الأول لولي الأمر
        'parent_last_name',      // اسم عائلة ولي الأمر
        'parent_phone',          // هاتف ولي الأمر
        'parent_email',          // بريد ولي الأمر الإلكتروني
        'previous_school',       // المدرسة السابقة
        'medical_history',       // التاريخ الطبي / الحالات الصحية
        'address',               // العنوان
        'status',                // الحالة: pending, reviewing, accepted, rejected
        'student_photo',         // مسار صورة الطالب
        'birth_certificate',     // مسار شهادة الميلاد
        'payment_receipt',       // مسار إيصال دفع رسوم التسجيل
        'payment_method',        // طريقة الدفع: cash, bank_transfer, online
        'payment_reference',     // رقم مرجع الدفع
        'registration_fee_paid', // هل تم دفع رسوم التسجيل؟ (true/false)
    ];

    /** تحويل أنواع البيانات. */
    protected $casts = [
        'registration_fee_paid' => 'boolean',
        'date_of_birth' => 'date',
    ];

    /**
     * خاصية محسوبة: رابط صورة الطالب الكامل.
     * يحوّل المسار النسبي إلى رابط عام قابل للعرض.
     */
    public function getStudentPhotoUrlAttribute()
    {
        return $this->student_photo ? asset('storage/' . $this->student_photo) : null;
    }

    /** خاصية محسوبة: رابط شهادة الميلاد. */
    public function getBirthCertificateUrlAttribute()
    {
        return $this->birth_certificate ? asset('storage/' . $this->birth_certificate) : null;
    }

    /** خاصية محسوبة: رابط إيصال الدفع. */
    public function getPaymentReceiptUrlAttribute()
    {
        return $this->payment_receipt ? asset('storage/' . $this->payment_receipt) : null;
    }
}
