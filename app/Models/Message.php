<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الرسائل الداخلية - Message Model
 * 
 * يمثل رسالة بين مستخدمَين داخل النظام.
 * يدعم نظام المحادثات المتسلسلة (ردود على رسالة أصلية).
 * 
 * الجدول: messages
 */
class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',        // معرّف المُرسِل
        'receiver_id',      // معرّف المُستقبِل
        'receiver_type',    // نوع المستقبل (للتوسع المستقبلي)
        'subject',          // عنوان الرسالة
        'message',          // نص الرسالة
        'is_read',          // هل تمت قراءتها؟
        'read_at',          // وقت القراءة
        'sent_at',          // وقت الإرسال
        'parent_id',        // معرّف الرسالة الأصلية (للردود)
        'send_whatsapp',    // هل تم إرسالها عبر واتساب؟
        'send_sms',         // هل تم إرسالها عبر SMS؟
        'external_phone',   // رقم هاتف خارجي (خارج النظام)
        'delivery_status',  // حالة التسليم: pending, sent, failed, none
        'delivery_notes',   // ملاحظات التسليم (خطأ مثلاً)
    ];

    /** تحويل أنواع البيانات تلقائياً. */
    protected $casts = [
        'is_read'        => 'boolean',
        'send_whatsapp'  => 'boolean',
        'send_sms'       => 'boolean',
        'read_at'        => 'datetime',
    ];

    /** علاقة: الرسالة ← المُرسِل (كثير لواحد). */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /** علاقة: الرسالة ← المُستقبِل (كثير لواحد). */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /** علاقة: الرد ← الرسالة الأصلية (كثير لواحد - ذاتية). */
    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    /** علاقة: الرسالة الأصلية ← الردود عليها (واحد لكثير - ذاتية). */
    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id')->orderBy('created_at', 'asc');
    }

    /**
     * خاصية محسوبة: سلسلة المحادثة الكاملة.
     * تعيد الرسالة الأصلية + جميع الردود مرتبة زمنياً.
     */
    public function getThreadAttribute()
    {
        $root = $this->parent_id ? $this->parent : $this;
        return collect([$root])->merge($root->replies)->sortBy('created_at');
    }
}
