@extends('layouts.app')
@section('header', __('Activity Logs'))

@section('content')
<!--
    واجهة سجل النشاطات والتدقيق (Activity & Audit Logs)
    تعرض للأدمن سجلاً كاملاً بجميع الإجراءات والعمليات التي تمت في النظام.
-->

@php
    // قاموس ترجمة أسماء الأعمدة من الإنجليزية إلى العربية
    $columnTranslations = [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'phone' => 'رقم الهاتف',
        'password' => 'كلمة المرور', 'role' => 'الدور', 'status' => 'الحالة',
        'username' => 'اسم المستخدم', 'full_name_ar' => 'الاسم بالعربية',
        'full_name_en' => 'الاسم بالإنجليزية', 'is_super_admin' => 'مدير أعلى',
        'failed_login_attempts' => 'المحاولات الفاشلة', 'locked_until' => 'مقفل حتى',
        'two_factor_enabled' => 'المصادقة الثنائية', 'two_factor_confirmed_at' => 'تأكيد المصادقة الثنائية',
        'email_verified_at' => 'تاريخ تأكيد البريد',
        'created_at' => 'تاريخ الإنشاء', 'updated_at' => 'تاريخ التحديث',
        'student_id' => 'معرّف الطالب', 'user_id' => 'معرّف المستخدم',
        'class_id' => 'معرّف الصف', 'section_id' => 'معرّف الشعبة',
        'admission_date' => 'تاريخ القبول', 'national_id' => 'رقم الهوية',
        'birth_date' => 'تاريخ الميلاد', 'gender' => 'الجنس',
        'subject_id' => 'معرّف المادة', 'exam_type' => 'نوع الامتحان',
        'grade' => 'الدرجة', 'max_grade' => 'الدرجة العظمى',
        'semester' => 'الفصل الدراسي', 'academic_year' => 'السنة الدراسية',
        'notes' => 'ملاحظات', 'recorded_by' => 'سجّلها',
        'fee_type_id' => 'نوع الرسوم', 'amount' => 'المبلغ',
        'invoice_date' => 'تاريخ الفاتورة', 'description' => 'الوصف',
        'discount_id' => 'معرّف الخصم', 'discount_amount' => 'مبلغ الخصم',
        'receipt_date' => 'تاريخ الإيصال', 'fee_invoice_id' => 'معرّف الفاتورة',
        'book_id' => 'معرّف الكتاب', 'borrow_date' => 'تاريخ الاستعارة',
        'due_date' => 'الموعد النهائي', 'return_date' => 'تاريخ الإعادة',
        'issued_by' => 'أصدرها',
    ];

    // ترجمة أسماء النماذج
    $modelNames = [
        'App\\Models\\User' => 'مستخدم',
        'App\\Models\\Student' => 'طالب',
        'App\\Models\\Grade' => 'درجة',
        'App\\Models\\FeeInvoice' => 'فاتورة',
        'App\\Models\\Receipt' => 'إيصال',
        'App\\Models\\BookBorrowing' => 'استعارة كتاب',
    ];

    // دالة تنسيق القيم — تحويل التواريخ والقيم الخاصة لشكل مقروء
    $formatValue = function($value) {
        if (is_null($value)) return 'فارغ';
        if (is_array($value)) return json_encode($value, JSON_UNESCAPED_UNICODE);
        if ($value === true || $value === '1') return '✅ نعم';
        if ($value === false || $value === '0') return '❌ لا';

        // كشف التواريخ بصيغة ISO (مثل 2026-03-03T00:39:48.000000Z)
        $val = (string) $value;
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/', $val)) {
            try {
                return \Carbon\Carbon::parse($val)->format('Y-m-d h:i A');
            } catch (\Exception $e) {}
        }

        return $val;
    };
@endphp

{{-- رابط لصفحة الحسابات المقفلة --}}
<div style="margin-bottom: 16px; display: flex; gap: 12px; flex-wrap: wrap;">
    <a href="{{ route('admin.locked-accounts') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; background: #fef2f2; color: #dc2626; border-radius: 8px; font-weight: 600; text-decoration: none; border: 1px solid #fecaca; transition: all 0.2s;">
        <i class="fas fa-user-lock"></i> {{ __('Locked Accounts') }}
    </a>
</div>

{{-- سجل التدقيق التلقائي (spatie) — قائمة منسدلة --}}
@if(isset($spatieActivities) && $spatieActivities->count() > 0)
<div class="card" style="margin-bottom: 24px;">
    <div class="card-header" style="background: #eff6ff;">
        <h3><i class="fas fa-shield-alt" style="color: #2563eb;"></i> {{ __('Audit Trail') }} — {{ __('Automatic Changes Log') }}</h3>
    </div>
    <div class="card-body" style="padding: 16px;">
        <div class="audit-list">
            @foreach($spatieActivities as $index => $activity)
                @php
                    // ألوان وأيقونات حسب نوع الحدث
                    $eventStyles = [
                        'created' => ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#bbf7d0', 'icon' => 'plus-circle', 'label' => 'إنشاء'],
                        'updated' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'border' => '#bfdbfe', 'icon' => 'edit', 'label' => 'تعديل'],
                        'deleted' => ['bg' => '#fef2f2', 'text' => '#dc2626', 'border' => '#fecaca', 'icon' => 'trash', 'label' => 'حذف'],
                    ];
                    $es = $eventStyles[$activity->event] ?? ['bg' => '#f3f4f6', 'text' => '#374151', 'border' => '#e5e7eb', 'icon' => 'info-circle', 'label' => $activity->event];

                    // جلب اسم الهدف (بدلاً من الرقم فقط)
                    $targetLabel = $modelNames[$activity->subject_type] ?? class_basename($activity->subject_type ?? '');
                    $targetName = '';
                    if ($activity->subject_type && $activity->subject_id) {
                        try {
                            $subject = $activity->subject_type::withoutGlobalScopes()->find($activity->subject_id);
                            if ($subject) {
                                $targetName = $subject->name ?? $subject->full_name_ar ?? $subject->title ?? '';
                            }
                        } catch (\Exception $e) {}
                    }
                @endphp

                {{-- عنصر القائمة المنسدلة --}}
                <div class="audit-item" style="border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 10px; overflow: hidden; border-right: 4px solid {{ $es['border'] }};">
                    {{-- رأس العنصر (قابل للنقر) --}}
                    <div class="audit-header" onclick="toggleAudit({{ $index }})" style="padding: 14px 18px; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: background 0.2s; background: #fafbfc;"
                         onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#fafbfc'">

                        {{-- أيقونة الحدث --}}
                        <span style="padding: 5px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; background: {{ $es['bg'] }}; color: {{ $es['text'] }}; white-space: nowrap;">
                            <i class="fas fa-{{ $es['icon'] }}"></i> {{ $es['label'] }}
                        </span>

                        {{-- نوع الهدف واسمه --}}
                        <span style="font-weight: 600; color: #1e293b; font-size: 0.9rem;">
                            {{ $targetLabel }}{{ $targetName ? ': ' . $targetName : '' }}
                        </span>

                        {{-- مَن فعل --}}
                        <span style="color: #64748b; font-size: 0.82rem; display: flex; align-items: center; gap: 4px;">
                            <i class="fas fa-user" style="font-size: 0.7rem;"></i>
                            {{ $activity->causer?->name ?? __('System') }}
                        </span>

                        {{-- التاريخ --}}
                        <span style="color: #94a3b8; font-size: 0.78rem; margin-right: auto;">
                            <i class="fas fa-clock" style="font-size: 0.7rem;"></i>
                            {{ $activity->created_at->format('Y-m-d H:i') }}
                        </span>

                        {{-- سهم الفتح/الإغلاق --}}
                        <i class="fas fa-chevron-down audit-chevron" id="chevron-{{ $index }}" style="color: #94a3b8; transition: transform 0.3s; font-size: 0.8rem;"></i>
                    </div>

                    {{-- محتوى القائمة المنسدلة (مخفي افتراضياً) --}}
                    <div class="audit-body" id="audit-body-{{ $index }}" style="display: none; padding: 16px 18px; background: #fff; border-top: 1px solid #f1f5f9;">
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            {{-- القيم القديمة --}}
                            @if($activity->properties->has('old'))
                                <div style="flex: 1; min-width: 200px;">
                                    <div style="font-size: 0.82rem; font-weight: 700; color: #dc2626; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-minus-circle"></i> {{ __('Old Values') }}
                                    </div>
                                    @foreach($activity->properties['old'] as $key => $value)
                                        <div style="margin-bottom: 4px; padding: 6px 10px; background: #fef2f2; border-radius: 6px; font-size: 0.82rem;">
                                            <span style="color: #94a3b8; font-weight: 600;">{{ $columnTranslations[$key] ?? $key }}:</span>
                                            <span style="color: #dc2626; font-weight: 500;">{{ $formatValue($value) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- القيم الجديدة --}}
                            @if($activity->properties->has('attributes'))
                                <div style="flex: 1; min-width: 200px;">
                                    <div style="font-size: 0.82rem; font-weight: 700; color: #16a34a; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-plus-circle"></i> {{ __('New Values') }}
                                    </div>
                                    @foreach($activity->properties['attributes'] as $key => $value)
                                        <div style="margin-bottom: 4px; padding: 6px 10px; background: #f0fdf4; border-radius: 6px; font-size: 0.82rem;">
                                            <span style="color: #94a3b8; font-weight: 600;">{{ $columnTranslations[$key] ?? $key }}:</span>
                                            <span style="color: #16a34a; font-weight: 500;">{{ $formatValue($value) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- سجل النشاطات المخصص --}}
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h3><i class="fas fa-history"></i> {{ __('Activity Logs') }}</h3>

        {{-- زر محو السجل — فقط للمدير الرئيسي --}}
        @if(auth()->user()->is_super_admin)
        <form method="POST" action="{{ route('admin.logs.clear') }}" id="clearLogsForm" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="button" onclick="confirmClearLogs()" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.2s;"
                    onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">
                <i class="fas fa-trash-alt"></i> {{ __('Clear All Logs') }}
            </button>
        </form>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Action') }}</th>
                        <th>{{ __('Target') }}</th>
                        <th>{{ __('Details') }}</th>
                        <th>{{ __('IP Address') }}</th>
                        <th>{{ __('Date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    @php
                        // ترجمة الحدث (action)
                        $actionTranslations = [
                            'user_updated' => 'تحديث مستخدم',
                            'user_created' => 'إنشاء مستخدم',
                            'user_deleted' => 'حذف مستخدم',
                            'student_created' => 'إنشاء طالب',
                            'student_updated' => 'تحديث طالب',
                            'student_deleted' => 'حذف طالب',
                            'grade_created' => 'إنشاء درجة',
                            'grade_updated' => 'تحديث درجة',
                            'grade_deleted' => 'حذف درجة',
                            'login' => 'تسجيل دخول',
                            'logout' => 'تسجيل خروج',
                            'login_failed' => 'فشل تسجيل الدخول',
                            'created' => 'إنشاء',
                            'updated' => 'تحديث',
                            'deleted' => 'حذف',
                        ];
                        $translatedAction = $actionTranslations[$log->action] ?? $log->action;

                        // ترجمة الهدف (target_type)
                        $targetTypeMap = [
                            'User' => 'مستخدم',
                            'Student' => 'طالب',
                            'Grade' => 'درجة',
                            'FeeInvoice' => 'فاتورة',
                            'Receipt' => 'إيصال',
                            'BookBorrowing' => 'استعارة كتاب',
                            'App\\Models\\User' => 'مستخدم',
                            'App\\Models\\Student' => 'طالب',
                            'App\\Models\\Grade' => 'درجة',
                            'App\\Models\\FeeInvoice' => 'فاتورة',
                            'App\\Models\\Receipt' => 'إيصال',
                            'App\\Models\\BookBorrowing' => 'استعارة كتاب',
                        ];
                        $translatedTarget = $targetTypeMap[$log->target_type] ?? $log->target_type;

                        // جلب اسم الهدف الفعلي
                        $targetDisplayName = '';
                        if ($log->target_type && $log->target_id) {
                            $fullClass = str_contains($log->target_type, '\\') ? $log->target_type : 'App\\Models\\' . $log->target_type;
                            try {
                                if (class_exists($fullClass)) {
                                    $targetObj = $fullClass::withoutGlobalScopes()->find($log->target_id);
                                    if ($targetObj) {
                                        $targetDisplayName = $targetObj->name ?? $targetObj->full_name_ar ?? '';
                                    }
                                }
                            } catch (\Exception $e) {}
                        }

                        // ترجمة التفاصيل
                        $translatedDetails = $log->details;
                        if ($translatedDetails) {
                            $translatedDetails = str_replace(['User updated:', 'User created:', 'User deleted:', 'Changed:', 'Student updated:', 'Student created:'], ['تحديث مستخدم:', 'إنشاء مستخدم:', 'حذف مستخدم:', 'التغييرات:', 'تحديث طالب:', 'إنشاء طالب:'], $translatedDetails);
                            // ترجمة أسماء الحقول في التفاصيل
                            foreach ($columnTranslations as $en => $ar) {
                                $translatedDetails = str_replace($en, $ar, $translatedDetails);
                            }
                        }
                    @endphp
                    <tr>
                        <td>{{ $log->user->name ?? '-' }}</td>
                        <td>
                            @php
                                $actionColors = [
                                    'إنشاء' => ['bg' => '#dcfce7', 'text' => '#166534'],
                                    'تحديث' => ['bg' => '#dbeafe', 'text' => '#1e40af'],
                                    'حذف' => ['bg' => '#fef2f2', 'text' => '#dc2626'],
                                ];
                                // اكتشاف نوع العملية للتلوين
                                $actionType = 'تحديث';
                                if (str_contains($translatedAction, 'إنشاء')) $actionType = 'إنشاء';
                                if (str_contains($translatedAction, 'حذف')) $actionType = 'حذف';
                                if (str_contains($translatedAction, 'قفل')) $actionType = 'حذف';
                                $ac = $actionColors[$actionType] ?? ['bg' => '#f3f4f6', 'text' => '#374151'];
                            @endphp
                            <span style="padding: 4px 8px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; background: {{ $ac['bg'] }}; color: {{ $ac['text'] }};">
                                {{ $translatedAction }}
                            </span>
                        </td>
                        <td>{{ $translatedTarget }}{{ $targetDisplayName ? ': ' . $targetDisplayName : '' }}</td>
                        <td style="font-size: 0.85rem; max-width: 250px;">{{ \Illuminate\Support\Str::limit($translatedDetails, 80) }}</td>
                        <td style="font-size: 0.85rem;">{{ $log->ip_address }}</td>
                        <td style="font-size: 0.85rem;">{{ $log->created_at ? $log->created_at->format('Y-m-d h:i A') : '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</div>

{{-- سكريبت فتح/إغلاق القائمة المنسدلة + تأكيد المحو --}}
<script>
function toggleAudit(index) {
    var body = document.getElementById('audit-body-' + index);
    var chevron = document.getElementById('chevron-' + index);
    if (body.style.display === 'none') {
        body.style.display = 'block';
        chevron.style.transform = 'rotate(180deg)';
    } else {
        body.style.display = 'none';
        chevron.style.transform = 'rotate(0deg)';
    }
}

function confirmClearLogs() {
    if (confirm('⚠️ هل أنت متأكد من محو جميع السجلات؟\n\nهذا الإجراء لا يمكن التراجع عنه!')) {
        document.getElementById('clearLogsForm').submit();
    }
}
</script>
@endsection
