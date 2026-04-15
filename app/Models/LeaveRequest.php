<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج طلب الإجازة - LeaveRequest Model
 * 
 * يمثل طلب إجازة يقدمه معلم للإدارة.
 * يمر بمراحل: مُقدّم → مراجعة → موافق/مرفوض.
 * 
 * الجدول: leave_requests
 */
class LeaveRequest extends Model
{
    protected $table = 'leave_requests';

    protected $fillable = [
        'teacher_id',  // معرّف المعلم مقدم الطلب
        'start_date',  // تاريخ بداية الإجازة
        'end_date',    // تاريخ نهاية الإجازة
        'leave_type',  // نوع الإجازة: sick (مرضية), personal (شخصية), annual (سنوية)
        'reason',      // سبب طلب الإجازة
        'attachment',  // مرفق (مثل: تقرير طبي)
        'status',      // الحالة: pending (معلق), approved (مقبول), rejected (مرفوض)
        'admin_notes', // ملاحظات المدير
        'reviewed_by', // معرّف المدير الذي راجع الطلب
        'reviewed_at', // تاريخ ووقت المراجعة
    ];

    /** تحويل التواريخ. */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    /** علاقة: الطلب ← المعلم مقدم الطلب (كثير لواحد). */
    public function teacher() { return $this->belongsTo(Teacher::class); }

    /** علاقة: الطلب ← المدير المُراجع (كثير لواحد). */
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
}
