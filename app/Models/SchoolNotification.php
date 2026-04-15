<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الإشعارات المدرسية - SchoolNotification Model
 * 
 * يمثل إشعاراً داخلياً يُرسل لمستخدم محدد (مثل: تم قبول طلبك، لديك واجب جديد).
 * يحتوي على رابط اختياري للتوجيه عند النقر على الإشعار.
 * 
 * الجدول: school_notifications
 */
class SchoolNotification extends Model
{
    protected $table = 'school_notifications';

    protected $fillable = [
        'user_id', // معرّف المستخدم المُستلم
        'title',   // عنوان الإشعار
        'message', // نص الإشعار
        'type',    // نوع الإشعار: info, success, warning, danger
        'link',    // رابط للتوجيه عند النقر (اختياري)
        'is_read', // هل تمت القراءة؟
        'read_at', // تاريخ ووقت القراءة
    ];

    /** تحويل أنواع البيانات. */
    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /** علاقة: الإشعار ← المستخدم المُستلم (كثير لواحد). */
    public function user() { return $this->belongsTo(User::class); }

    /** نطاق استعلام: الإشعارات غير المقروءة فقط. */
    public function scopeUnread($query) { return $query->where('is_read', false); }
}
