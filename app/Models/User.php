<?php

namespace App\Models;

use App\Notifications\AccountLockedNotification;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

/**
 * نموذج المستخدم - User Model
 * 
 * يمثل جميع حسابات المستخدمين في النظام (مدير، معلم، طالب، ولي أمر).
 * يعتمد على عمود 'role' للتمييز بين أنواع الحسابات.
 * يستخدم مكتبة Spatie لإدارة الصلاحيات الدقيقة.
 * يتم تسجيل جميع التغييرات تلقائياً في سجل التدقيق.
 * 
 * الجدول: users
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity;

    /**
     * الحقول القابلة للتعبئة الجماعية (Mass Assignment).
     * هذه الحقول يمكن ملؤها عبر create() أو update().
     */
    protected $fillable = [
        'name',           // اسم المستخدم للعرض
        'email',          // البريد الإلكتروني (فريد)
        'phone',          // رقم الهاتف
        'password',       // كلمة المرور (مشفرة تلقائياً)
        'full_name_ar',   // الاسم الكامل بالعربية
        'full_name_en',   // الاسم الكامل بالإنجليزية
        'username',       // اسم المستخدم لتسجيل الدخول
        'role',                      // الدور: admin, teacher, student, parent
        'status',                    // الحالة: active, inactive
        'is_super_admin',            // هل هو مدير أعلى (لا يمكن حذفه)
        'two_factor_secret',         // المفتاح السري للمصادقة الثنائية (مشفر)
        'two_factor_recovery_codes', // أكواد الاسترداد الاحتياطية (مشفرة)
        'two_factor_enabled',        // هل المصادقة الثنائية مُفعّلة
        'two_factor_confirmed_at',   // تاريخ تأكيد تفعيل 2FA
        'failed_login_attempts',     // عدد محاولات تسجيل الدخول الفاشلة
        'locked_until',              // تاريخ انتهاء قفل الحساب
    ];

    /**
     * النطاق العام (Global Scope) - ترتيب تلقائي.
     * يتم ترتيب جميع الاستعلامات أبجدياً حسب الاسم تلقائياً.
     */
    protected static function booted()
    {
        static::addGlobalScope('order', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $builder->orderBy('name', 'asc');
        });
    }

    /**
     * الحقول المخفية عند تحويل النموذج إلى JSON.
     * لا يتم إرسال كلمة المرور أو رمز التذكير في استجابات API.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',         // إخفاء المفتاح السري من استجابات JSON
        'two_factor_recovery_codes', // إخفاء أكواد الاسترداد من استجابات JSON
    ];

    /**
     * تحويل أنواع البيانات (Casting).
     * يتم تحويل تاريخ التحقق من البريد إلى كائن تاريخ،
     * وتشفير كلمة المرور تلقائياً عند الحفظ.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',             // تحويل تلقائي لـ boolean
            'two_factor_confirmed_at' => 'datetime',       // تحويل تلقائي لكائن تاريخ
            'locked_until' => 'datetime',                  // تحويل تلقائي لتاريخ القفل
        ];
    }

    /**
     * علاقة: المستخدم ← معلم (واحد لواحد).
     * إذا كان دور المستخدم "teacher"، فله سجل معلم مرتبط.
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    /**
     * علاقة: المستخدم ← طالب (واحد لواحد).
     * إذا كان دور المستخدم "student"، فله سجل طالب مرتبط.
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    /**
     * علاقة: ولي الأمر ← أبناؤه (كثير لكثير).
     * عبر جدول وسيط parent_students يتم ربط ولي الأمر بعدة طلاب.
     */
    public function children()
    {
        return $this->belongsToMany(Student::class, 'parent_students', 'parent_id', 'student_id');
    }

    // ═══════════════════════════════════════════════════════════════════
    // إعدادات سجل التدقيق (Audit Trail)
    // ═══════════════════════════════════════════════════════════════════

    /**
     * إعدادات سجل التدقيق التلقائي.
     * يسجّل التغييرات على بيانات المستخدم (باستثناء كلمة المرور والحقول الحساسة).
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "تم {$eventName} مستخدم");
    }

    // ═══════════════════════════════════════════════════════════════════
    // دوال المصادقة الثنائية (2FA)
    // ═══════════════════════════════════════════════════════════════════

    /**
     * التحقق من أن المصادقة الثنائية مُفعّلة لهذا المستخدم.
     *
     * @return bool هل 2FA مُفعّل
     */
    public function hasTwoFactorEnabled(): bool
    {
        return (bool) $this->two_factor_enabled && $this->two_factor_secret;
    }

    /**
     * التحقق من أن المصادقة الثنائية إلزامية لهذا المستخدم.
     * المصادقة الثنائية إلزامية فقط للمسؤولين (admin).
     *
     * @return bool هل 2FA إلزامي
     */
    public function mustUseTwoFactor(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * توليد مجموعة جديدة من أكواد الاسترداد الاحتياطية.
     * كل كود مكون من 10 أحرف عشوائية، ويمكن استخدامه مرة واحدة فقط.
     *
     * @param int $count عدد الأكواد المراد توليدها (افتراضي: 8)
     * @return array مصفوفة تحتوي على الأكواد
     */
    public function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            // توليد كود بصيغة XXXXX-XXXXX (5 أحرف - 5 أحرف)
            $codes[] = strtoupper(Str::random(5) . '-' . Str::random(5));
        }
        return $codes;
    }

    // ═══════════════════════════════════════════════════════════════════
    // دوال قفل الحساب (Account Lockout)
    // ═══════════════════════════════════════════════════════════════════

    /** الحد الأقصى لمحاولات تسجيل الدخول الفاشلة قبل القفل */
    const MAX_LOGIN_ATTEMPTS = 5;

    /** مدة القفل بالدقائق */
    const LOCKOUT_DURATION = 15;

    /**
     * التحقق من أن الحساب مقفل حالياً.
     * الحساب يكون مقفلاً إذا كان locked_until في المستقبل.
     *
     * @return bool هل الحساب مقفل
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * زيادة عداد محاولات تسجيل الدخول الفاشلة.
     * إذا وصل العدد إلى الحد الأقصى (5)، يتم قفل الحساب لمدة 15 دقيقة
     * وإرسال إشعار بريدي للمستخدم.
     *
     * @param string|null $ipAddress عنوان IP الذي حاول الدخول منه
     * @return bool هل تم قفل الحساب
     */
    public function incrementFailedAttempts(?string $ipAddress = null): bool
    {
        $this->increment('failed_login_attempts');

        // إذا وصل العدد للحد الأقصى → قفل الحساب
        if ($this->failed_login_attempts >= self::MAX_LOGIN_ATTEMPTS) {
            $this->forceFill([
                'locked_until' => now()->addMinutes(self::LOCKOUT_DURATION),
            ])->save();

            // إرسال إشعار بريدي لتنبيه المستخدم
            try {
                $this->notify(new AccountLockedNotification($ipAddress ?? 'غير معروف'));
            } catch (\Exception $e) {
                // تجاهل أخطاء الإرسال (لا توقف العملية)
            }

            // تسجيل الحدث في سجل النشاطات (بدون auth لأن المستخدم غير مسجّل دخوله بعد)
            ActivityLog::create([
                'user_id' => $this->id,
                'action' => 'قفل حساب بعد ' . self::MAX_LOGIN_ATTEMPTS . ' محاولات فاشلة',
                'target_type' => 'User',
                'target_id' => $this->id,
                'details' => 'IP: ' . ($ipAddress ?? 'غير معروف'),
                'ip_address' => request()->ip(),
            ]);

            return true; // تم القفل
        }

        return false; // لم يتم القفل بعد
    }

    /**
     * إعادة تعيين عداد محاولات تسجيل الدخول الفاشلة.
     * يُستدعى بعد تسجيل دخول ناجح.
     */
    public function resetFailedAttempts(): void
    {
        if ($this->failed_login_attempts > 0) {
            $this->forceFill([
                'failed_login_attempts' => 0,
                'locked_until' => null,
            ])->save();
        }
    }

    /**
     * فك قفل الحساب يدوياً (يستخدمه المسؤول).
     * يُعيد تعيين العداد وتاريخ القفل.
     */
    public function unlock(): void
    {
        $this->forceFill([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ])->save();
    }
}
