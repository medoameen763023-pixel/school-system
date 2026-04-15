@extends('layouts.app')

@section('header')
    <i class="fas fa-user-plus"></i> {{ __('تفاصيل طلب القبول') }}
@endsection

@section('content')
<!--
    واجهة استعراض تفاصيل طلب القبول (Admission Show)
    تعرض كافة المعلومات المدخلة في طلب التسجيل مقسمة إلى أقسام:
    1. بيانات الطالب الشخصية + صورته
    2. بيانات ولي الأمر
    3. معلومات أكاديمية وصحية
    4. المرفقات (شهادة الميلاد + إيصال الدفع)
    5. بيانات الدفع
    تتضمن أزراراً سريعة للقبول أو الرفض إذا كان الطلب قيد الانتظار.
-->
<div class="admin-page">

    {{-- Header with Status --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary btn-sm" style="border-radius: 10px; padding: 8px 16px;">
                <i class="fas fa-arrow-right"></i> {{ __('رجوع') }}
            </a>
            <h3 style="margin: 0; font-weight: 700; color: var(--dark-color, #1e293b);">
                {{ __('تفاصيل طلب القبول') }} #{{ $admission->id }}
            </h3>
        </div>
        <div>
            @if($admission->status == 'pending')
                <span style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.08)); color: #92400e; padding: 8px 20px; border-radius: 20px; font-weight: 700; font-size: 0.95rem; border: 1px solid rgba(245,158,11,0.3);">
                    <i class="fas fa-clock" style="margin-inline-end: 6px;"></i>{{ __('قيد الانتظار') }}
                </span>
            @elseif($admission->status == 'approved')
                <span style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.08)); color: #065f46; padding: 8px 20px; border-radius: 20px; font-weight: 700; font-size: 0.95rem; border: 1px solid rgba(16,185,129,0.3);">
                    <i class="fas fa-check-circle" style="margin-inline-end: 6px;"></i>{{ __('مقبول') }}
                </span>
            @else
                <span style="background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.08)); color: #991b1b; padding: 8px 20px; border-radius: 20px; font-weight: 700; font-size: 0.95rem; border: 1px solid rgba(239,68,68,0.3);">
                    <i class="fas fa-times-circle" style="margin-inline-end: 6px;"></i>{{ __('مرفوض') }}
                </span>
            @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

        {{-- Student Info Card --}}
        <div class="card" style="border-radius: 16px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden;">
            <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); padding: 20px 24px; color: #fff;">
                <h5 style="margin: 0; font-weight: 700;"><i class="fas fa-user-graduate" style="margin-inline-end: 8px;"></i>{{ __('بيانات الطالب') }}</h5>
            </div>
            <div style="padding: 24px;">
                {{-- Student Photo --}}
                <div style="text-align: center; margin-bottom: 20px;">
                    @if($admission->student_photo)
                        <div style="width: 120px; height: 120px; margin: 0 auto 12px; border-radius: 50%; overflow: hidden; border: 4px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                            <img src="{{ $admission->student_photo_url }}" alt="{{ __('صورة الطالب') }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <a href="{{ $admission->student_photo_url }}" target="_blank" style="font-size: 0.8rem; color: #6366f1; text-decoration: none;">
                            <i class="fas fa-external-link-alt"></i> {{ __('عرض الصورة بالحجم الكامل') }}
                        </a>
                    @else
                        <div style="width: 120px; height: 120px; margin: 0 auto; border-radius: 50%; background: linear-gradient(135deg, #e2e8f0, #cbd5e1); display: flex; align-items: center; justify-content: center; border: 4px solid #e2e8f0;">
                            <i class="fas fa-user" style="font-size: 3rem; color: #94a3b8;"></i>
                        </div>
                        <p style="font-size: 0.8rem; color: #94a3b8; margin-top: 8px;">{{ __('لم يتم رفع صورة') }}</p>
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-user" style="margin-inline-end: 6px; color: #6366f1;"></i>{{ __('الاسم الكامل') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->student_first_name }} {{ $admission->student_last_name }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-birthday-cake" style="margin-inline-end: 6px; color: #f59e0b;"></i>{{ __('تاريخ الميلاد') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->date_of_birth?->format('Y-m-d') ?? '-' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-venus-mars" style="margin-inline-end: 6px; color: #ec4899;"></i>{{ __('الجنس') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">
                            @if($admission->gender == 'male')
                                <i class="fas fa-mars" style="color: #3b82f6;"></i> {{ __('ذكر') }}
                            @else
                                <i class="fas fa-venus" style="color: #ec4899;"></i> {{ __('أنثى') }}
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-graduation-cap" style="margin-inline-end: 6px; color: #8b5cf6;"></i>{{ __('المرحلة') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">
                            @if($admission->level == 'elementary')
                                {{ __('ابتدائي') }}
                            @elseif($admission->level == 'middle')
                                {{ __('إعدادي') }}
                            @elseif($admission->level == 'high')
                                {{ __('ثانوي') }}
                            @else
                                {{ $admission->level ?? '-' }}
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-layer-group" style="margin-inline-end: 6px; color: #0ea5e9;"></i>{{ __('الصف المطلوب') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->grade_level ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Parent Info Card --}}
        <div class="card" style="border-radius: 16px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden;">
            <div style="background: linear-gradient(135deg, #0ea5e9, #06b6d4); padding: 20px 24px; color: #fff;">
                <h5 style="margin: 0; font-weight: 700;"><i class="fas fa-user-tie" style="margin-inline-end: 8px;"></i>{{ __('بيانات ولي الأمر') }}</h5>
            </div>
            <div style="padding: 24px;">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-user" style="margin-inline-end: 6px; color: #0ea5e9;"></i>{{ __('اسم ولي الأمر') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->parent_first_name }} {{ $admission->parent_last_name }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-phone" style="margin-inline-end: 6px; color: #10b981;"></i>{{ __('رقم الهاتف') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);" dir="ltr">
                            <a href="tel:{{ $admission->parent_phone }}" style="color: inherit; text-decoration: none;">{{ $admission->parent_phone }}</a>
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-envelope" style="margin-inline-end: 6px; color: #f59e0b;"></i>{{ __('البريد الإلكتروني') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->parent_email ?? '-' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-map-marker-alt" style="margin-inline-end: 6px; color: #ef4444;"></i>{{ __('العنوان') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->address ?? '-' }}</span>
                    </div>
                </div>

                {{-- Additional Info Section --}}
                <div style="margin-top: 24px; border-top: 2px solid var(--border-color, #e2e8f0); padding-top: 20px;">
                    <h6 style="font-weight: 700; color: var(--dark-color, #1e293b); margin-bottom: 14px;"><i class="fas fa-info-circle" style="margin-inline-end: 6px; color: #6366f1;"></i>{{ __('معلومات إضافية') }}</h6>
                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                            <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-school" style="margin-inline-end: 6px; color: #8b5cf6;"></i>{{ __('المدرسة السابقة') }}</span>
                            <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->previous_school ?? '-' }}</span>
                        </div>
                        <div style="padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                            <span style="color: #64748b; font-weight: 600; font-size: 0.9rem; display: block; margin-bottom: 6px;"><i class="fas fa-heartbeat" style="margin-inline-end: 6px; color: #ef4444;"></i>{{ __('التاريخ الطبي') }}</span>
                            <span style="font-weight: 600; color: var(--dark-color, #1e293b); line-height: 1.7;">{{ $admission->medical_history ?? __('لا يوجد') }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                            <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-calendar" style="margin-inline-end: 6px; color: #0ea5e9;"></i>{{ __('تاريخ تقديم الطلب') }}</span>
                            <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->created_at?->format('Y-m-d H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Documents & Payment Section --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">

        {{-- Documents Card --}}
        <div class="card" style="border-radius: 16px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden;">
            <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 20px 24px; color: #fff;">
                <h5 style="margin: 0; font-weight: 700;"><i class="fas fa-paperclip" style="margin-inline-end: 8px;"></i>{{ __('المرفقات والوثائق') }}</h5>
            </div>
            <div style="padding: 24px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    {{-- Birth Certificate --}}
                    <div style="border: 2px dashed var(--border-color, #e2e8f0); border-radius: 12px; padding: 16px; text-align: center;">
                        <div style="margin-bottom: 8px;">
                            <i class="fas fa-file-alt" style="font-size: 2rem; color: {{ $admission->birth_certificate ? '#10b981' : '#94a3b8' }};"></i>
                        </div>
                        <p style="font-weight: 700; color: var(--dark-color, #1e293b); margin: 0 0 8px; font-size: 0.9rem;">{{ __('شهادة الميلاد') }}</p>
                        @if($admission->birth_certificate)
                            <a href="{{ $admission->birth_certificate_url }}" target="_blank" class="btn btn-sm" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; border-radius: 8px; padding: 6px 16px; font-size: 0.8rem;">
                                <i class="fas fa-eye"></i> {{ __('عرض') }}
                            </a>
                        @else
                            <span style="font-size: 0.8rem; color: #94a3b8;">{{ __('لم يتم الرفع') }}</span>
                        @endif
                    </div>

                    {{-- Payment Receipt --}}
                    <div style="border: 2px dashed var(--border-color, #e2e8f0); border-radius: 12px; padding: 16px; text-align: center;">
                        <div style="margin-bottom: 8px;">
                            <i class="fas fa-receipt" style="font-size: 2rem; color: {{ $admission->payment_receipt ? '#10b981' : '#94a3b8' }};"></i>
                        </div>
                        <p style="font-weight: 700; color: var(--dark-color, #1e293b); margin: 0 0 8px; font-size: 0.9rem;">{{ __('إيصال الدفع') }}</p>
                        @if($admission->payment_receipt)
                            <a href="{{ $admission->payment_receipt_url }}" target="_blank" class="btn btn-sm" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; border-radius: 8px; padding: 6px 16px; font-size: 0.8rem;">
                                <i class="fas fa-eye"></i> {{ __('عرض') }}
                            </a>
                        @else
                            <span style="font-size: 0.8rem; color: #94a3b8;">{{ __('لم يتم الرفع') }}</span>
                        @endif
                    </div>
                </div>

                {{-- Image Preview Area --}}
                @if($admission->birth_certificate || $admission->payment_receipt)
                <div style="margin-top: 16px; padding: 16px; background: var(--layer-hover, #f8fafc); border-radius: 12px;">
                    <h6 style="font-weight: 600; color: #64748b; margin-bottom: 12px; font-size: 0.85rem;">{{ __('معاينة المرفقات') }}</h6>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        @if($admission->birth_certificate)
                        <div style="flex: 1; min-width: 150px;">
                            <p style="font-size: 0.75rem; font-weight: 600; color: #64748b; margin-bottom: 6px;">{{ __('شهادة الميلاد') }}</p>
                            <a href="{{ $admission->birth_certificate_url }}" target="_blank">
                                <img src="{{ $admission->birth_certificate_url }}" alt="{{ __('شهادة الميلاد') }}" style="width: 100%; max-height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0); cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                            </a>
                        </div>
                        @endif
                        @if($admission->payment_receipt)
                        <div style="flex: 1; min-width: 150px;">
                            <p style="font-size: 0.75rem; font-weight: 600; color: #64748b; margin-bottom: 6px;">{{ __('إيصال الدفع') }}</p>
                            <a href="{{ $admission->payment_receipt_url }}" target="_blank">
                                <img src="{{ $admission->payment_receipt_url }}" alt="{{ __('إيصال الدفع') }}" style="width: 100%; max-height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0); cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Payment Info Card --}}
        <div class="card" style="border-radius: 16px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden;">
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 20px 24px; color: #fff;">
                <h5 style="margin: 0; font-weight: 700;"><i class="fas fa-credit-card" style="margin-inline-end: 8px;"></i>{{ __('بيانات الدفع') }}</h5>
            </div>
            <div style="padding: 24px;">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-check-circle" style="margin-inline-end: 6px; color: {{ $admission->registration_fee_paid ? '#10b981' : '#ef4444' }};"></i>{{ __('حالة الدفع') }}</span>
                        <span style="font-weight: 700;">
                            @if($admission->registration_fee_paid)
                                <span style="background: rgba(16,185,129,0.1); color: #059669; padding: 4px 12px; border-radius: 8px; font-size: 0.85rem;">{{ __('تم الدفع') }}</span>
                            @else
                                <span style="background: rgba(239,68,68,0.1); color: #dc2626; padding: 4px 12px; border-radius: 8px; font-size: 0.85rem;">{{ __('لم يتم الدفع') }}</span>
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-wallet" style="margin-inline-end: 6px; color: #f59e0b;"></i>{{ __('طريقة الدفع') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">
                            @if($admission->payment_method == 'cash')
                                {{ __('نقداً') }}
                            @elseif($admission->payment_method == 'bank_transfer')
                                {{ __('تحويل بنكي') }}
                            @elseif($admission->payment_method == 'online')
                                {{ __('دفع إلكتروني') }}
                            @else
                                {{ $admission->payment_method ?? '-' }}
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 14px; background: var(--layer-hover, #f8fafc); border-radius: 10px;">
                        <span style="color: #64748b; font-weight: 600; font-size: 0.9rem;"><i class="fas fa-hashtag" style="margin-inline-end: 6px; color: #6366f1;"></i>{{ __('رقم مرجع الدفع') }}</span>
                        <span style="font-weight: 700; color: var(--dark-color, #1e293b);">{{ $admission->payment_reference ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            @if($admission->status == 'pending')
            <div style="padding: 20px 24px; border-top: 2px solid var(--border-color, #e2e8f0); background: var(--layer-hover, #f8fafc);">
                <h6 style="font-weight: 700; color: var(--dark-color, #1e293b); margin-bottom: 14px;"><i class="fas fa-gavel" style="margin-inline-end: 6px; color: #6366f1;"></i>{{ __('اتخاذ إجراء') }}</h6>
                <div style="display: flex; gap: 12px;">
                    <form action="{{ route('admin.admissions.approve', $admission->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-success" style="width: 100%; border-radius: 10px; padding: 10px; font-weight: 700; font-size: 1rem;">
                            <i class="fas fa-check-circle" style="margin-inline-end: 6px;"></i>{{ __('قبول الطالب') }}
                        </button>
                    </form>
                    <form action="{{ route('admin.admissions.reject', $admission->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width: 100%; border-radius: 10px; padding: 10px; font-weight: 700; font-size: 1rem;">
                            <i class="fas fa-times-circle" style="margin-inline-end: 6px;"></i>{{ __('رفض الطلب') }}
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .admin-page > div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection
