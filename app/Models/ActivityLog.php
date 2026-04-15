<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج سجل النشاط - ActivityLog Model
 * 
 * يسجّل أنشطة المستخدمين في النظام (إضافة، تعديل، حذف، تسجيل دخول...).
 * يُنشأ تلقائياً عبر الدالة الثابتة log() بدون timestamps تلقائية.
 * 
 * الجدول: activity_logs
 */
class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    /** تعطيل timestamps التلقائية (يستخدم created_at فقط). */
    public $timestamps = false;

    protected $fillable = [
        'user_id',     // معرّف المستخدم الذي قام بالعملية
        'action',      // وصف العملية (مثل: "إضافة طالب", "تعديل درجة")
        'target_type', // نوع الكيان المتأثر (مثل: Student, Grade)
        'target_id',   // معرّف الكيان المتأثر
        'details',     // تفاصيل إضافية (نص حر)
        'ip_address',  // عنوان IP الخاص بالمستخدم
    ];

    /** تحويل created_at لكائن datetime. */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /** علاقة: السجل ← المستخدم (كثير لواحد). */
    public function user() { return $this->belongsTo(User::class); }

    /**
     * دالة مساعدة لتسجيل نشاط جديد بسهولة.
     * يتم تسجيل المستخدم الحالي وعنوان IP تلقائياً.
     * 
     * الاستخدام: ActivityLog::log('حذف طالب', 'Student', 15, 'تم حذف الطالب أحمد');
     */
    public static function log(string $action, ?string $targetType = null, ?int $targetId = null, ?string $details = null): self
    {
        return static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);
    }
}
