@extends('layouts.app')

@section('header')
    <i class="fas fa-user-plus"></i> {{ __('Add New Student') }}
@endsection

@section('content')
{{--
    واجهة إضافة طالب جديد — تصميم Stitch Dark Glassmorphism
    يحافظ على جميع الحقول والوظائف: Personal + Parent + Academic + Account
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .sf { font-family: 'Cairo', 'Inter', sans-serif; }
    .sf .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }

    .sf .glass-section {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 18px;
        padding: 28px;
        margin-bottom: 24px;
    }
    .sf .section-header {
        display: flex; align-items: center; gap: 10px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        padding-bottom: 14px; margin-bottom: 22px;
    }
    .sf .section-header h3 { font-size: 1.15rem; font-weight: 800; color: #dee1f7; margin: 0; }

    /* Form Grid */
    .sf .form-grid { display: grid; grid-template-columns: 1fr; gap: 18px; }
    @media(min-width: 768px) { .sf .form-grid-2 { grid-template-columns: 1fr 1fr; } }
    @media(min-width: 768px) { .sf .form-grid-3 { grid-template-columns: 1fr 1fr 1fr; } }

    /* Inputs */
    .sf .sf-group { position: relative; }
    .sf .sf-label {
        display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8;
        margin-bottom: 6px; {{ app()->getLocale() == 'ar' ? 'padding-right: 2px;' : 'padding-left: 2px;' }}
    }
    .sf .sf-label .required { color: #f87171; margin-inline-start: 2px; }
    .sf .sf-input, .sf .sf-select {
        width: 100%;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 12px 16px;
        color: #dee1f7;
        font-family: inherit;
        font-size: 0.88rem;
        transition: all 0.3s;
        outline: none;
    }
    .sf .sf-input::placeholder { color: #475569; }
    .sf .sf-input:focus, .sf .sf-select:focus {
        border-color: #2dd4bf;
        box-shadow: 0 0 0 2px rgba(45,212,191,0.15);
        background: rgba(15, 23, 42, 0.6);
    }
    .sf .sf-input.is-invalid, .sf .sf-select.is-invalid { border-color: #f87171 !important; }
    .sf .sf-select { appearance: none; cursor: pointer; }
    .sf .sf-select option { background: #0e1322; color: #dee1f7; }
    .sf .select-arrow {
        position: absolute; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: 14px;
        bottom: 14px; color: #64748b; pointer-events: none;
    }
    .sf .sf-error { font-size: 0.75rem; color: #f87171; margin-top: 4px; }

    /* Breadcrumb */
    .sf .sf-breadcrumb { display: flex; align-items: center; gap: 8px; color: #94a3b8; font-size: 0.85rem; margin-bottom: 18px; }
    .sf .sf-breadcrumb a { color: #2dd4bf; text-decoration: none; font-weight: 600; }
    .sf .sf-breadcrumb a:hover { text-decoration: underline; }

    /* Page Title */
    .sf .sf-page-title { display: flex; align-items: center; gap: 14px; margin-bottom: 28px; }
    .sf .sf-page-icon {
        width: 48px; height: 48px; background: #2dd4bf; border-radius: 16px;
        display: flex; align-items: center; justify-content: center; color: #003731;
    }
    .sf .sf-page-title h2 { font-size: 1.5rem; font-weight: 900; color: #dee1f7; margin: 0; }
    .sf .sf-page-title p { font-size: 0.85rem; color: #94a3b8; margin: 2px 0 0; }

    /* Error Alert */
    .sf .sf-alert-error {
        background: rgba(239,68,68,0.1);
        border: 1px solid rgba(239,68,68,0.3);
        border-radius: 14px; padding: 16px 20px;
        display: flex; align-items: flex-start; gap: 12px;
        margin-bottom: 24px;
    }
    .sf .sf-alert-error .material-symbols-outlined { color: #f87171; font-size: 1.3rem; margin-top: 2px; }
    .sf .sf-alert-error ul { margin: 0; padding: 0; list-style: none; }
    .sf .sf-alert-error li { color: #fca5a5; font-size: 0.85rem; margin-bottom: 2px; }

    /* Sticky Actions */
    .sf .sf-sticky-actions {
        position: sticky; bottom: 0; z-index: 30;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(20px);
        border-top: 1px solid rgba(255,255,255,0.08);
        padding: 16px 28px;
        border-radius: 18px 18px 0 0;
        margin: 0 -4px;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
    }
    .sf .sf-btn-save {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 14px 32px; border-radius: 999px; border: none;
        box-shadow: 0 4px 16px rgba(45,212,191,0.2);
        transition: all 0.2s; cursor: pointer; font-family: inherit; font-size: 0.9rem;
    }
    .sf .sf-btn-save:hover { transform: scale(1.03); box-shadow: 0 8px 24px rgba(45,212,191,0.3); }
    .sf .sf-btn-save:active { transform: scale(0.97); }
    .sf .sf-btn-back {
        display: inline-flex; align-items: center; gap: 6px;
        color: #94a3b8; background: transparent; border: none;
        font-family: inherit; font-size: 0.88rem; cursor: pointer;
        transition: color 0.2s; padding: 12px 20px;
    }
    .sf .sf-btn-back:hover { color: #dee1f7; }

    /* Radio group */
    .sf .sf-radio-group {
        display: flex; align-items: center; gap: 16px; padding: 12px 16px;
        background: rgba(15,23,42,0.3); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);
    }
    .sf .sf-radio-group label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
    .sf .sf-radio-group input[type="radio"] {
        width: 18px; height: 18px; accent-color: #2dd4bf;
    }
</style>

<div class="sf">

    <!-- Breadcrumb -->
    <nav class="sf-breadcrumb">
        <a href="{{ route('admin.students.index') }}">
            <i class="fas fa-users" style="font-size:1rem;"></i>
            {{ __('Students') }}
        </a>
        <span class="material-symbols-outlined" style="font-size:0.8rem;">chevron_{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}</span>
        <span>{{ __('Add New Student') }}</span>
    </nav>

    <!-- Page Title -->
    <div class="sf-page-title">
        <div class="sf-page-icon">
            <i class="fas fa-user-plus" style="font-size:1.4rem;"></i>
        </div>
        <div>
            <h2>{{ __('Add New Student') }}</h2>
            <p>{{ __('أدخل البيانات المطلوبة لإنشاء ملف أكاديمي للطالب') }}</p>
        </div>
    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="sf-alert-error">
            <i class="fas fa-times-circle"></i>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.students.store') }}" id="studentForm">
        @csrf

        {{-- ═══ القسم 1: المعلومات الشخصية ═══ --}}
        <section class="glass-section">
            <div class="section-header">
                <i class="fas fa-circle" style="color:#2dd4bf;"></i>
                <h3>{{ __('Personal Information') }}</h3>
            </div>
            <div class="form-grid form-grid-2">
                <div class="sf-group">
                    <label class="sf-label" for="first_name_ar">
                        {{ __('First Name (Arabic)') }} <span class="required">*</span>
                    </label>
                    <input type="text" name="first_name_ar" id="first_name_ar" class="sf-input @error('first_name_ar') is-invalid @enderror" value="{{ old('first_name_ar') }}" required placeholder="{{ __('Enter first name in Arabic') }}">
                    @error('first_name_ar') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="last_name_ar">
                        {{ __('Last Name (Arabic)') }} <span class="required">*</span>
                    </label>
                    <input type="text" name="last_name_ar" id="last_name_ar" class="sf-input @error('last_name_ar') is-invalid @enderror" value="{{ old('last_name_ar') }}" required placeholder="{{ __('Enter last name in Arabic') }}">
                    @error('last_name_ar') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="first_name_en">
                        {{ __('First Name (English)') }} <span class="required">*</span>
                    </label>
                    <input type="text" name="first_name_en" id="first_name_en" class="sf-input @error('first_name_en') is-invalid @enderror" value="{{ old('first_name_en') }}" required placeholder="Enter first name in English" dir="ltr" style="text-align:left;">
                    @error('first_name_en') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="last_name_en">
                        {{ __('Last Name (English)') }} <span class="required">*</span>
                    </label>
                    <input type="text" name="last_name_en" id="last_name_en" class="sf-input @error('last_name_en') is-invalid @enderror" value="{{ old('last_name_en') }}" required placeholder="Enter last name in English" dir="ltr" style="text-align:left;">
                    @error('last_name_en') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="date_of_birth">
                        {{ __('Date of Birth') }} <span class="required">*</span>
                    </label>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="sf-input @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label">
                        {{ __('Gender') }} <span class="required">*</span>
                    </label>
                    <div class="sf-radio-group">
                        <label>
                            <input type="radio" name="gender" value="male" {{ old('gender', 'male') == 'male' ? 'checked' : '' }}>
                            <span style="color:#dee1f7;">{{ __('Male') }}</span>
                        </label>
                        <label>
                            <input type="radio" name="gender" value="female" {{ old('gender') == 'female' ? 'checked' : '' }}>
                            <span style="color:#dee1f7;">{{ __('Female') }}</span>
                        </label>
                    </div>
                    @error('gender') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        {{-- ═══ القسم 2: ولي الأمر والسكن ═══ --}}
        <section class="glass-section">
            <div class="section-header">
                <i class="fas fa-users" style="color:#fbbf24;"></i>
                <h3>{{ __('Parent & Residence') }}</h3>
            </div>
            <div class="form-grid form-grid-3">
                <div class="sf-group">
                    <label class="sf-label" for="parent_name">
                        {{ __("Parent's Name") }} <span class="required">*</span>
                    </label>
                    <input type="text" name="parent_name" id="parent_name" class="sf-input @error('parent_name') is-invalid @enderror" value="{{ old('parent_name') }}" required placeholder="{{ __("Parent's name") }}">
                    @error('parent_name') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="parent_phone">
                        {{ __("Parent's Phone") }} <span class="required">*</span>
                    </label>
                    <input type="text" name="parent_phone" id="parent_phone" class="sf-input @error('parent_phone') is-invalid @enderror" value="{{ old('parent_phone') }}" required placeholder="{{ __("Parent's phone number") }}">
                    @error('parent_phone') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="address">
                        {{ __('Residential District') }}
                    </label>
                    <input type="text" name="address" id="address" class="sf-input @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="{{ __('Name of residential district / area') }}">
                    @error('address') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        {{-- ═══ القسم 3: المعلومات الأكاديمية ═══ --}}
        <section class="glass-section">
            <div class="section-header">
                <i class="fas fa-school" style="color:#34d399;"></i>
                <h3>{{ __('Academic Information') }}</h3>
            </div>
            <div class="form-grid form-grid-3">
                <div class="sf-group">
                    <label class="sf-label" for="student_id">
                        {{ __('Student ID Code') }} <span class="required">*</span>
                    </label>
                    <input type="text" name="student_id" id="student_id" class="sf-input @error('student_id') is-invalid @enderror" value="{{ old('student_id') }}" required placeholder="{{ __('Enter student ID') }}">
                    @error('student_id') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group" style="position:relative;">
                    <label class="sf-label" for="classSelect">
                        {{ __('Class') }} <span class="required">*</span>
                    </label>
                    <select name="class_id" id="classSelect" class="sf-select @error('class_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->{'name_'.app()->getLocale()} }}</option>
                        @endforeach
                    </select>
                    <i class="fas fa-circle select-arrow" style="font-size:1.1rem;"></i>
                    @error('class_id') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group" style="position:relative;">
                    <label class="sf-label" for="sectionSelect">
                        {{ __('Section') }} <span class="required">*</span>
                    </label>
                    <select name="section_id" id="sectionSelect" class="sf-select @error('section_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Class First') }}</option>
                    </select>
                    <i class="fas fa-circle select-arrow" style="font-size:1.1rem;"></i>
                    @error('section_id') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        {{-- ═══ القسم 4: معلومات الحساب ═══ --}}
        <section class="glass-section">
            <div class="section-header">
                <i class="fas fa-circle" style="color:#818cf8;"></i>
                <h3>{{ __('Account Information') }}</h3>
            </div>
            <div class="form-grid form-grid-3">
                <div class="sf-group">
                    <label class="sf-label" for="username">
                        {{ __('Username') }} <span class="required">*</span>
                    </label>
                    <input type="text" name="username" id="username" class="sf-input @error('username') is-invalid @enderror" value="{{ old('username') }}" required placeholder="{{ __('Enter username') }}" dir="ltr" style="text-align:left;">
                    @error('username') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="email">
                        {{ __('Email') }} <span class="required">*</span>
                    </label>
                    <input type="email" name="email" id="email" class="sf-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="student@school.com" dir="ltr" style="text-align:left;">
                    @error('email') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
                <div class="sf-group">
                    <label class="sf-label" for="password">
                        {{ __('Password') }} <span class="required">*</span>
                    </label>
                    <input type="password" name="password" id="password" class="sf-input @error('password') is-invalid @enderror" required placeholder="••••••••">
                    @error('password') <div class="sf-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        {{-- ═══ Sticky Actions ═══ --}}
        <div class="sf-sticky-actions">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="sf-btn-save">
                    <i class="fas fa-save" style="font-size:1.1rem; font-variation-settings:'FILL' 1;"></i>
                    {{ __('Save Student') }}
                </button>
            </div>
            <a href="{{ route('admin.students.index') }}" class="sf-btn-back">
                <span class="material-symbols-outlined" style="font-size:1rem;">arrow_{{ app()->getLocale() == 'ar' ? 'forward' : 'back' }}</span>
                {{ __('Back') }}
            </a>
        </div>
    </form>
</div>

{{-- ═══ Dynamic Section Loader ═══ --}}
<script>
document.getElementById('classSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('sectionSelect');
    sectionSelect.innerHTML = '<option value="">{{ __("Loading...") }}</option>';

    if(classId) {
        fetch('{{ url("/api/sections") }}/' + classId)
            .then(response => response.json())
            .then(data => {
                sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
                data.forEach(section => {
                    sectionSelect.innerHTML += `<option value="${section.id}">${section.section_name ?? section.name_ar ?? ''}</option>`;
                });
            })
            .catch(() => {
                sectionSelect.innerHTML = '<option value="">{{ __("Error loading sections") }}</option>';
            });
    } else {
        sectionSelect.innerHTML = '<option value="">{{ __("Select Class First") }}</option>';
    }
});
</script>
@endsection
