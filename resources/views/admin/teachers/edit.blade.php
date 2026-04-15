@extends('layouts.app')

@section('header')
    <i class="fas fa-user-edit"></i> {{ __('Edit Teacher') }}
@endsection

@section('content')
<!--
    واجهة تعديل بيانات المعلم (Edit Teacher)
    تسمح للإدارة بتحديث معلومات معلم مسجل مسبقاً، يشمل ذلك:
    البيانات الشخصية، التخصص، وتاريخ التعيين،
    المواد الدراسية التي يدرسها (عبر تحديدها من القائمة)،
    وبصلاحيات الحساب (البريد وتغيير كلمة المرور).
-->
<div class="admin-page crud-form">

    {{-- مسار التنقل --}}
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-size: 0.88rem; color: #94a3b8;">
        <a href="{{ route('admin.teachers.index') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
            <i class="fas fa-chalkboard-teacher"></i> {{ __('Teachers') }}
        </a>
        <i class="fas fa-chevron-left" style="font-size: 0.7rem;"></i>
        <span>{{ __('Edit Teacher') }}</span>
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

    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}">
        @csrf
        @method('PUT')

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
                        <input type="text" name="first_name_ar" class="form-control" value="{{ old('first_name_ar', explode(' ', $teacher->full_name_ar ?? '')[0] ?? '') }}" required placeholder="{{ __('Enter first name in Arabic') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-font" style="color: var(--primary-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Last Name (Arabic)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="last_name_ar" class="form-control" value="{{ old('last_name_ar', implode(' ', array_slice(explode(' ', $teacher->full_name_ar ?? ''), 1)) ?: '') }}" required placeholder="{{ __('Enter last name in Arabic') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-language" style="color: var(--info-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('First Name (English)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="first_name_en" class="form-control" value="{{ old('first_name_en', explode(' ', $teacher->full_name_en ?? '')[0] ?? '') }}" required placeholder="Enter first name in English">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-language" style="color: var(--info-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Last Name (English)') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="last_name_en" class="form-control" value="{{ old('last_name_en', implode(' ', array_slice(explode(' ', $teacher->full_name_en ?? ''), 1)) ?: '') }}" required placeholder="Enter last name in English">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone" style="color: var(--success-color); margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Phone') }} <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}" required placeholder="{{ __('Phone number') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-award" style="color: #a855f7; margin-inline-end: 5px; font-size: 0.8rem;"></i>
                            {{ __('Specialization') }}
                        </label>
                        <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $teacher->specialization) }}" placeholder="{{ __('Specialization') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- المواد --}}
        <div class="card" style="border-top: 3px solid; border-image: linear-gradient(135deg, #10b981, #34d399) 1;">
            <div class="card-header">
                <i class="fas fa-book" style="color: var(--success-color) !important;"></i> {{ __('Subjects') }}
            </div>
            <div class="card-body">
                @if($subjects->count())
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                        @foreach($subjects as $subject)
                            <label style="display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--radius-sm); background: {{ in_array($subject->id, $teacherSubjects) ? 'linear-gradient(135deg, rgba(99,102,241,0.06), rgba(99,102,241,0.12))' : '#f8fafc' }}; border: 1.5px solid {{ in_array($subject->id, $teacherSubjects) ? 'rgba(99,102,241,0.3)' : 'var(--border-color)' }}; cursor: pointer; transition: var(--transition); font-size: 0.9rem; font-weight: 500;">
                                <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" {{ in_array($subject->id, $teacherSubjects) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                                {{ $subject->{'name_'.app()->getLocale()} }}
                            </label>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; padding: 30px; color: #94a3b8;">
                        <i class="fas fa-book" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                        <p>{{ __('No subjects available') }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- معلومات الحساب --}}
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
                        <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->user->email ?? '') }}" required>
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

        {{-- الإجراءات --}}
        <div class="form-actions">
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> {{ __('Back') }}
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 0.95rem;">
                <i class="fas fa-save"></i> {{ __('Update Teacher') }}
            </button>
        </div>
    </form>
</div>
@endsection
