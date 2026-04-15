@extends('layouts.app')

@section('header')
    <i class="fas fa-user-plus"></i> {{ __('Add New Parent') }}
@endsection

@section('content')
<!--
    واجهة إضافة ولي أمر جديد (Create Parent)
    تسمح للإدارة بإضافة حساب ولي أمر جديد، وتعبئة بياناته الشخصية (الاسم، الهاتف)،
    وبيانات حسابه (اسم المستخدم، البريد، كلمة المرور)، بالإضافة إلى ربطه بأبنائه
    من الطلاب المسجلين بالمدارس.
-->
<div class="admin-page crud-form">

    {{-- Breadcrumb --}}
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-size: 0.88rem; color: #94a3b8;">
        <a href="{{ route('admin.parents.index') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
            <i class="fas fa-user-friends"></i> {{ __('Parents') }}
        </a>
        <i class="fas fa-chevron-left" style="font-size: 0.7rem;"></i>
        <span>{{ __('Add New Parent') }}</span>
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

    <form method="POST" action="{{ route('admin.parents.store') }}">
        @csrf

        {{-- Personal Information --}}
        <div class="card" style="border-top: 3px solid; border-image: linear-gradient(135deg, #6366f1, #818cf8) 1;">
            <div class="card-header">
                <i class="fas fa-id-card"></i> {{ __('Personal Information') }}
            </div>
            <div class="card-body">
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user" style="color: var(--primary-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Full Name') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required placeholder="{{ __('Full Name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone" style="color: var(--success-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Phone') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="{{ __('Phone number') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Account Information --}}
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

        {{-- Link Students --}}
        <div class="card" style="border-top: 3px solid; border-image: linear-gradient(135deg, #10b981, #34d399) 1;">
            <div class="card-header">
                <i class="fas fa-user-graduate" style="color: var(--success-color) !important;"></i> {{ __('Link Students (Children)') }}
            </div>
            <div class="card-body">
                @if($students->count())
                    <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 16px;">
                        <i class="fas fa-info-circle"></i> {{ __('Select the students belonging to this parent.') }}
                    </p>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px;">
                        @foreach($students as $student)
                            <label style="display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-radius: var(--radius-sm); background: #f8fafc; border: 1.5px solid var(--border-color); cursor: pointer; transition: var(--transition);">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" {{ in_array($student->id, old('student_ids', [])) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--success-color);">
                                <div>
                                    <div style="font-weight: 600; font-size: 0.9rem; color: #334155;">{{ $student->{'full_name_'.app()->getLocale()} }}</div>
                                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">
                                        <i class="fas fa-hashtag" style="font-size: 0.7rem;"></i> {{ $student->student_id }}
                                        @if($student->schoolClass)
                                            <span style="margin-inline-start: 8px;">
                                                <i class="fas fa-layer-group" style="font-size: 0.7rem;"></i> {{ $student->schoolClass->{'name_'.app()->getLocale()} }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; padding: 30px; color: #94a3b8;">
                        <i class="fas fa-user-graduate" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                        <p>{{ __('No students available') }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <a href="{{ route('admin.parents.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> {{ __('Back') }}
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 0.95rem;">
                <i class="fas fa-save"></i> {{ __('Save Parent') }}
            </button>
        </div>
    </form>
</div>
@endsection
