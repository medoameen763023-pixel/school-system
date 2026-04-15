<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * نموذج استعارة الكتب - BookBorrowing Model
 * 
 * يسجّل عملية استعارة كتاب من مكتبة المدرسة.
 * يحتوي على تاريخ الاستعارة، الموعد النهائي، وتاريخ الإعادة.
 * يتم تسجيل جميع التغييرات تلقائياً في سجل التدقيق.
 * 
 * الجدول: book_borrowings
 */
class BookBorrowing extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'book_borrowings';

    protected $fillable = [
        'book_id',     // معرّف الكتاب المُستعار
        'student_id',  // معرّف الطالب المُستعير
        'borrow_date', // تاريخ الاستعارة
        'due_date',    // الموعد النهائي للإعادة
        'return_date', // تاريخ الإعادة الفعلي (فارغ إذا لم يُعاد بعد)
        'status',      // الحالة: borrowed (مُستعار), returned (مُعاد), overdue (متأخر)
        'notes',       // ملاحظات إضافية
        'issued_by',   // معرّف المسؤول الذي أصدر الاستعارة
    ];

    /** تحويل التواريخ لكائنات Carbon. */
    protected $casts = [
        'borrow_date' => 'date',
        'due_date'    => 'date',
        'return_date' => 'date',
    ];

    /** علاقة: الاستعارة ← الكتاب (كثير لواحد). */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    /** علاقة: الاستعارة ← الطالب المُستعير (كثير لواحد). */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /** علاقة: الاستعارة ← المسؤول الذي أصدرها (كثير لواحد). */
    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * إعدادات سجل التدقيق التلقائي.
     * يسجّل جميع التغييرات على سجلات استعارة الكتب.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "تم {$eventName} استعارة كتاب");
    }
}
