@extends('layouts.app')

@section('header')
    <i class="fas fa-user-edit"></i> {{ __('Edit Parent') }}
@endsection

@section('content')
<!--
    واجهة تعديل بيانات ولي الأمر (Edit Parent)
    نموذج يتيح للإدارة تحديث المعلومات الشخصية لولي الأمر (الاسم، الهاتف، البريد الإلكتروني)،
    تغيير كلمة المرور، أو تعديل ارتباطه بالطلاب (الأبناء).
-->
<div class="admin-page crud-form">

    {{-- Breadcrumb --}}
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-size: 0.88rem; color: #94a3b8;">
        <a href="{{ route('admin.parents.index') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
            <i class="fas fa-user-friends"></i> {{ __('Parents') }}
        </a>
        <i class="fas fa-chevron-left" style="font-size: 0.7rem;"></i>
        <span>{{ __('Edit Parent') }}</span>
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

    <form method="POST" action="{{ route('admin.parents.update', $parent) }}">
        @csrf
        @method('PUT')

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
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $parent->{'full_name_'.app()->getLocale()} ?? $parent->name) }}" required placeholder="{{ __('Full Name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone" style="color: var(--success-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Phone') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $parent->phone) }}" required placeholder="{{ __('Phone number') }}">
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
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope" style="color: var(--primary-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Email') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $parent->email ?? '') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock" style="color: var(--warning-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Password') }}
                            <small style="color: #94a3b8; font-weight: 400;">({{ __('Leave empty to keep current') }})</small>
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>
                </div>
            </div>
        </div>

        {{-- Linked Students --}}
        <div class="card" style="border-top: 3px solid; border-image: linear-gradient(135deg, #10b981, #34d399) 1;">
            <div class="card-header">
                <i class="fas fa-user-graduate" style="color: var(--success-color) !important;"></i> {{ __('Linked Students') }}
            </div>
            <div class="card-body">
                @if($students->count())
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px;">
                        @foreach($students as $student)
                            <label style="display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-radius: var(--radius-sm); background: {{ in_array($student->id, $linkedStudentIds) ? 'linear-gradient(135deg, rgba(16,185,129,0.06), rgba(16,185,129,0.12))' : '#f8fafc' }}; border: 1.5px solid {{ in_array($student->id, $linkedStudentIds) ? 'rgba(16,185,129,0.3)' : 'var(--border-color)' }}; cursor: pointer; transition: var(--transition);">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" {{ in_array($student->id, $linkedStudentIds) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--success-color);">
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
                <i class="fas fa-save"></i> {{ __('Update Parent') }}
            </button>
        </div>
    </form>
</div>
@endsection
