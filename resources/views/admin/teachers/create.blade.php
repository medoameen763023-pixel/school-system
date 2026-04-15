@extends('layouts.app')

@section('header')
    <i class="fas fa-user-plus"></i> {{ __('Add New Teacher') }}
@endsection

@section('content')
<!--
    واجهة إضافة معلم جديد (Add New Teacher)
    نموذج يسمح للإدارة بإنشاء حساب جديد لمعلم، يتضمن:
    البيانات الشخصية والمهنية (الاسمين عربي وإنجليزي، الهاتف، التخصص، وتاريخ التعيين)،
    وبيئة معلومات الحساب (اسم المستخدم، البريد الإلكتروني، وكلمة المرور).
-->
<div class="admin-page crud-form">

    {{-- مسار التنقل --}}
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-size: 0.88rem; color: #94a3b8;">
        <a href="{{ route('admin.teachers.index') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
            <i class="fas fa-chalkboard-teacher"></i> {{ __('Teachers') }}
        </a>
        <i class="fas fa-chevron-left" style="font-size: 0.7rem;"></i>
        <span>{{ __('Add New Teacher') }}</span>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.teachers.store') }}">
        @csrf

        {{-- المعلومات الشخصية --}}
        <div class="card" style="border-top: 3px solid; border-image: linear-gradient(135deg, #6366f1, #818cf8) 1;">
            <div class="card-header">
                <i class="fas fa-id-card"></i> {{ __('Personal Information') }}
            </div>
            <div class="card-body">
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-font" style="color: var(--primary-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('First Name (Arabic)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="first_name_ar" class="form-control" value="{{ old('first_name_ar') }}" required placeholder="{{ __('Enter first name in Arabic') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-font" style="color: var(--primary-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Last Name (Arabic)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="last_name_ar" class="form-control" value="{{ old('last_name_ar') }}" required placeholder="{{ __('Enter last name in Arabic') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-language" style="color: var(--info-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('First Name (English)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="first_name_en" class="form-control" value="{{ old('first_name_en') }}" required placeholder="Enter first name in English">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-language" style="color: var(--info-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Last Name (English)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="last_name_en" class="form-control" value="{{ old('last_name_en') }}" required placeholder="Enter last name in English">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone" style="color: var(--success-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Phone') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="{{ __('Phone number') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-award" style="color: #a855f7; margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Specialization') }}
                        </label>
                        <input type="text" name="specialization" class="form-control" value="{{ old('specialization') }}" placeholder="{{ __('Specialization') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-alt" style="color: var(--warning-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Hire Date') }}
                        </label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- معلومات الحساب --}}
        <div class="card" style="border-top: 3px solid; border-image: linear-gradient(135deg, #f59e0b, #fbbf24) 1;">
            <div class="card-header">
                <i class="fas fa-shield-alt" style="color: var(--warning-color) !important;"></i> {{ __('Account Information') }}
            </div>
            <div class="card-body">
                <div class="form-grid form-grid-3">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user-circle" style="color: #a855f7; margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Username') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope" style="color: var(--primary-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Email') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock" style="color: var(--warning-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Password') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                </div>
            </div>
        </div>

        {{-- الإجراءات --}}
        <div class="form-actions">
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> {{ __('Back') }}
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 0.95rem;">
                <i class="fas fa-save"></i> {{ __('Save Teacher') }}
            </button>
        </div>
    </form>
</div>
@endsection
