@extends('layouts.app')
@section('header', __('Settings'))

@section('content')
<!--
    واجهة الإعدادات العامة (General Settings)
    تسمح للمدير بتحديث الإعدادات الأساسية للمدرسة مثل الاسم (عربي/إنجليزي)،
    العام الدراسي الحالي، الفصل الدراسي النشط، ونوع المدرسة (حكومي/أهلي).
    كما تتيح إعداد معلومات الحساب البنكي للدفع اليدوي، وتهيئة رسائل الواتساب للتنبيهات.
-->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-cog"></i> {{ __('General Settings') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="form-group">
                <label>{{ __('School Name') }} ({{ __('Name (Arabic)') }})</label>
                <input type="text" name="school_name_ar" class="form-control" value="{{ $settings['school_name'] ?? '' }}" required>
            </div>
            <div class="form-group">
                <label>{{ __('School Name') }} ({{ __('Name (English)') }})</label>
                <input type="text" name="school_name_en" class="form-control" value="{{ $settings['school_name'] ?? '' }}" required>
            </div>
            <div class="form-group">
                <label>{{ __('Academic Year') }}</label>
                <input type="text" name="academic_year" class="form-control" value="{{ $settings['academic_year'] ?? '' }}" placeholder="2025-2026" required>
            </div>
            <div class="form-group">
                <label>{{ __('Current Semester') }}</label>
                <select name="current_semester" class="form-control" required>
                    <option value="1" {{ ($settings['current_semester'] ?? '') == '1' ? 'selected' : '' }}>{{ __('Semester 1') }}</option>
                    <option value="2" {{ ($settings['current_semester'] ?? '') == '2' ? 'selected' : '' }}>{{ __('Semester 2') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label>{{ __('School Type') }}</label>
                <select name="school_type" class="form-control" required>
                    <option value="private" {{ ($settings['school_type'] ?? 'private') == 'private' ? 'selected' : '' }}>{{ __('Private School') }} (مدرسة خاصة)</option>
                    <option value="government" {{ ($settings['school_type'] ?? '') == 'government' ? 'selected' : '' }}>{{ __('Government School') }} (مدرسة حكومية)</option>
                </select>
                <small class="text-muted">{{ __('Government schools will have financial modules hidden automatically') }}</small>
            </div>

            <hr class="my-4">
            <h4 class="mb-3"><i class="fas fa-university text-success"></i> {{ __('إعدادات التحويل البنكي (الدفع اليدوي)') }}</h4>
            
            <div class="form-group mb-3">
                <label>{{ __('اسم البنك') }}</label>
                <input type="text" name="bank_name" class="form-control" value="{{ $settings['bank_name'] ?? 'بنك الكريمي الإسلامي' }}">
            </div>
            
            <div class="form-group mb-3">
                <label>{{ __('رقم الحساب') }}</label>
                <input type="text" name="bank_account_number" class="form-control" value="{{ $settings['bank_account_number'] ?? '3081539827' }}">
            </div>

            <div class="form-group mb-3">
                <label>{{ __('اسم مالك الحساب') }}</label>
                <input type="text" name="bank_account_name" class="form-control" value="{{ $settings['bank_account_name'] ?? 'محمد أمين الجراش' }}">
            </div>
            
            <div class="form-group mb-4">
                <label>{{ __('رقم الهاتف (للتواصل وإرسال السندات)') }}</label>
                <input type="text" name="bank_contact_phone" class="form-control" value="{{ $settings['bank_contact_phone'] ?? '736023588' }}" dir="ltr">
            </div>

            <hr class="my-4">
            <h4 class="mb-3"><i class="fab fa-whatsapp text-success" style="font-size:1.3rem;"></i> {{ __('إعدادات WhatsApp API') }}</h4>
            <p class="text-muted mb-3" style="font-size:0.85rem;">{{ __('لإرسال رسائل WhatsApp تلقائية لأولياء الأمور (غياب، فواتير). يدعم خدمة Ultramsg أو أي خدمة مشابهة.') }}</p>

            <div class="form-group mb-3">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="whatsapp_enabled" value="1" {{ ($settings['whatsapp_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                    <strong>{{ __('تفعيل إرسال رسائل WhatsApp') }}</strong>
                </label>
            </div>

            <div class="form-group mb-3">
                <label>{{ __('رابط API') }} <small class="text-muted">(مثال: https://api.ultramsg.com/instanceXXX)</small></label>
                <input type="text" name="whatsapp_api_url" class="form-control" value="{{ $settings['whatsapp_api_url'] ?? '' }}" placeholder="https://api.ultramsg.com/instance12345" dir="ltr">
            </div>

            <div class="form-group mb-3">
                <label>{{ __('مفتاح API (Token)') }}</label>
                <input type="text" name="whatsapp_api_token" class="form-control" value="{{ $settings['whatsapp_api_token'] ?? '' }}" placeholder="your-api-token" dir="ltr">
            </div>

            <div class="form-group mb-4">
                <label>{{ __('معرف المثيل (Instance ID)') }} <small class="text-muted">({{ __('اختياري') }})</small></label>
                <input type="text" name="whatsapp_instance_id" class="form-control" value="{{ $settings['whatsapp_instance_id'] ?? '' }}" placeholder="instance12345" dir="ltr">
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
        </form>

        {{-- قسم اختبار واتساب --}}
        <hr class="my-4">
        <h5><i class="fas fa-vial text-info"></i> {{ __('اختبار إرسال رسالة WhatsApp') }}</h5>
        <form method="POST" action="{{ route('admin.settings.testWhatsApp') }}" style="display:flex; gap:10px; align-items:flex-end; margin-top:10px;">
            @csrf
            <div class="form-group mb-0" style="flex:1;">
                <label>{{ __('رقم الهاتف للاختبار') }}</label>
                <input type="text" name="test_phone" class="form-control" placeholder="777123456" dir="ltr" required>
            </div>
            <button type="submit" class="btn btn-success"><i class="fab fa-whatsapp"></i> {{ __('إرسال رسالة تجريبية') }}</button>
        </form>

        {{-- ═══ قسم إعدادات بوابة الرسائل النصية SMS ═══ --}}
        <hr class="my-4">
        <h4 class="mb-3"><i class="fas fa-sms text-primary" style="font-size:1.3rem;"></i> {{ __('إعدادات بوابة الرسائل النصية SMS') }}</h4>
        <p class="text-muted mb-3" style="font-size:0.85rem;">{{ __('لإرسال رسائل SMS تلقائية ويدوية عبر بوابة رسائل نصية خارجية. يمكنك استخدام أي بوابة SMS تدعم HTTP API.') }}</p>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf

            <div class="form-group mb-3">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="sms_enabled" value="1" {{ ($settings['sms_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                    <strong>{{ __('تفعيل إرسال رسائل SMS') }}</strong>
                </label>
            </div>

            <div class="form-group mb-3">
                <label>{{ __('رابط API لبوابة SMS') }} <small class="text-muted">(مثال: https://api.smsgateway.com/send)</small></label>
                <input type="text" name="sms_api_url" class="form-control" value="{{ $settings['sms_api_url'] ?? '' }}" placeholder="https://api.smsgateway.com/send" dir="ltr">
            </div>

            <div class="form-group mb-3">
                <label>{{ __('مفتاح API (API Key)') }}</label>
                <input type="text" name="sms_api_key" class="form-control" value="{{ $settings['sms_api_key'] ?? '' }}" placeholder="your-sms-api-key" dir="ltr">
            </div>

            <div class="form-group mb-4">
                <label>{{ __('اسم المرسل (Sender Name)') }} <small class="text-muted">({{ __('الاسم الذي يظهر للمستلم') }})</small></label>
                <input type="text" name="sms_sender_name" class="form-control" value="{{ $settings['sms_sender_name'] ?? 'SchoolSMS' }}" placeholder="SchoolSMS" dir="ltr">
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
        </form>

        {{-- قسم اختبار الرسائل النصية --}}
        <hr class="my-3">
        <h5><i class="fas fa-vial text-info"></i> {{ __('اختبار إرسال رسالة SMS') }}</h5>
        <form method="POST" action="{{ route('admin.settings.testSms') }}" style="display:flex; gap:10px; align-items:flex-end; margin-top:10px;">
            @csrf
            <div class="form-group mb-0" style="flex:1;">
                <label>{{ __('رقم الهاتف للاختبار') }}</label>
                <input type="text" name="test_phone_sms" class="form-control" placeholder="777123456" dir="ltr" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-sms"></i> {{ __('إرسال SMS تجريبي') }}</button>
        </form>
    </div>
</div>
@endsection
