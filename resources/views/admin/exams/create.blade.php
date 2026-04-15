@extends('layouts.app')
@section('header', __('Add New') . ' - ' . __('Exam Schedule'))

@section('content')
{{--
    واجهة إضافة امتحان — تصميم Stitch Dark Glassmorphism
    نموذج: مادة + صف + شعبة + نوع + تاريخ + وقت + قاعة + فصل + ملاحظات
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .exc-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .exc-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Layout */
    .exc-container { max-width: 640px; margin: 0 auto; }
    .exc-header { text-align: center; margin-bottom: 28px; }
    .exc-title { font-size: 1.4rem; font-weight: 900; color: #dee1f7; margin: 0 0 4px; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .exc-subtitle { font-size: 0.85rem; color: #94a3b8; }

    /* Form Card */
    .exc-form-card { border-radius: 22px; padding: 28px; position: relative; overflow: hidden; }
    .exc-glow { position: absolute; top: -40px; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: -40px; width: 120px; height: 120px; background: rgba(45,212,191,0.15); border-radius: 50%; filter: blur(50px); pointer-events: none; }

    /* Form groups */
    .exc-row { display: flex; gap: 14px; margin-bottom: 16px; }
    .exc-row > * { flex: 1; }
    .exc-group { margin-bottom: 16px; position: relative; }
    .exc-label {
        position: absolute; top: -8px; {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 14px;
        padding: 0 6px; font-size: 0.68rem; font-weight: 800; color: #2dd4bf;
        letter-spacing: 0.04em; z-index: 2; background: rgba(20,27,45,0.95);
    }
    .exc-input, .exc-select, .exc-textarea {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 14px;
        padding: 12px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .exc-input:focus, .exc-select:focus, .exc-textarea:focus {
        border-color: #2dd4bf; box-shadow: 0 0 14px rgba(45,212,191,0.12);
    }
    .exc-select option { background: #0e1322; color: #dee1f7; }
    .exc-textarea { resize: vertical; min-height: 80px; }

    /* Error */
    .exc-error { color: #f87171; font-size: 0.75rem; margin-top: 4px; padding-inline-start: 4px; }

    /* Actions */
    .exc-actions { display: flex; gap: 12px; margin-top: 20px; }
    .exc-btn-save {
        flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 14px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
        box-shadow: 0 4px 16px rgba(45,212,191,0.25);
    }
    .exc-btn-save:hover { transform: scale(1.02); }
    .exc-btn-cancel {
        flex: 0.5; display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.05); color: #dee1f7; font-weight: 600;
        padding: 14px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.88rem; cursor: pointer; transition: all 0.2s;
        text-decoration: none;
    }
    .exc-btn-cancel:hover { background: rgba(255,255,255,0.08); color: #dee1f7; }
</style>

<div class="exc-page">
    <div class="exc-container">

        <!-- Header -->
        <div class="exc-header">
            <h2 class="exc-title">
                <i class="fas fa-circle" style="color:#2dd4bf; font-variation-settings:'FILL' 1;"></i>
                {{ __('Add New') }} {{ __('Exam') }}
            </h2>
            <p class="exc-subtitle">{{ __('جدولة امتحان جديد للمقرر الدراسي المحدد') }}</p>
        </div>

        <!-- Form -->
        <div class="glass-panel exc-form-card">
            <div class="exc-glow"></div>

            <form method="POST" action="{{ route('admin.exams.store') }}">
                @csrf

                <!-- Subject + Class -->
                <div class="exc-row">
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Subject') }}</label>
                        <select name="subject_id" class="exc-select" required>
                            <option value="">{{ __('Select Subject') }}</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name_ar }}</option>
                            @endforeach
                        </select>
                        @error('subject_id') <div class="exc-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Class') }}</label>
                        <select name="class_id" class="exc-select" id="class_id" required>
                            <option value="">{{ __('Select Class') }}</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name_ar }}</option>
                            @endforeach
                        </select>
                        @error('class_id') <div class="exc-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Section + Exam Type -->
                <div class="exc-row">
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Section') }}</label>
                        <select name="section_id" class="exc-select" id="section_id">
                            <option value="">{{ __('All') }}</option>
                        </select>
                    </div>
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Exam Type') }}</label>
                        <select name="exam_type" class="exc-select" required>
                            <option value="monthly" {{ old('exam_type') == 'monthly' ? 'selected' : '' }}>{{ __('Monthly') }}</option>
                            <option value="midterm" {{ old('exam_type') == 'midterm' ? 'selected' : '' }}>{{ __('Midterm') }}</option>
                            <option value="final" {{ old('exam_type') == 'final' ? 'selected' : '' }}>{{ __('Final') }}</option>
                        </select>
                        @error('exam_type') <div class="exc-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Exam Date -->
                <div class="exc-group">
                    <label class="exc-label">{{ __('Exam Date') }}</label>
                    <input type="date" name="exam_date" class="exc-input" value="{{ old('exam_date') }}" required>
                    @error('exam_date') <div class="exc-error">{{ $message }}</div> @enderror
                </div>

                <!-- Start + End Time -->
                <div class="exc-row">
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Start Time') }}</label>
                        <input type="time" name="start_time" class="exc-input" value="{{ old('start_time') }}" required>
                        @error('start_time') <div class="exc-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="exc-group">
                        <label class="exc-label">{{ __('End Time') }}</label>
                        <input type="time" name="end_time" class="exc-input" value="{{ old('end_time') }}" required>
                        @error('end_time') <div class="exc-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Room + Semester -->
                <div class="exc-row">
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Room') }}</label>
                        <input type="text" name="room" class="exc-input" value="{{ old('room') }}" placeholder="{{ __('اسم القاعة أو رقم الغرفة') }}">
                    </div>
                    <div class="exc-group">
                        <label class="exc-label">{{ __('Semester') }}</label>
                        <select name="semester" class="exc-select" required>
                            <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>{{ __('Semester 1') }}</option>
                            <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>{{ __('Semester 2') }}</option>
                        </select>
                    </div>
                </div>

                <!-- Academic Year -->
                <div class="exc-group">
                    <label class="exc-label">{{ __('Academic Year') }}</label>
                    <input type="text" name="academic_year" class="exc-input" value="{{ old('academic_year', '2025-2026') }}" required>
                    @error('academic_year') <div class="exc-error">{{ $message }}</div> @enderror
                </div>

                <!-- Notes -->
                <div class="exc-group">
                    <label class="exc-label">{{ __('Notes') }}</label>
                    <textarea name="notes" class="exc-textarea" placeholder="{{ __('ملاحظات إضافية للمراقبين أو الطلاب...') }}">{{ old('notes') }}</textarea>
                </div>

                <!-- Actions -->
                <div class="exc-actions">
                    <button type="submit" class="exc-btn-save">
                        <i class="fas fa-save" style="font-size:1rem; font-variation-settings:'FILL' 1;"></i>
                        {{ __('Save') }}
                    </button>
                    <a href="{{ route('admin.exams.index') }}" class="exc-btn-cancel">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
document.getElementById('class_id').addEventListener('change', function() {
    let classId = this.value;
    let sectionSelect = document.getElementById('section_id');
    sectionSelect.innerHTML = '<option value="">{{ __("Loading...") }}</option>';
    if(classId) {
        fetch('{{ url("/api/sections") }}/' + classId)
            .then(r => r.json())
            .then(sections => {
                let html = '<option value="">{{ __("All") }}</option>';
                sections.forEach(s => { html += `<option value="${s.id}">${s.section_name || s.name}</option>`; });
                sectionSelect.innerHTML = html;
            })
            .catch(() => {
                sectionSelect.innerHTML = '<option value="">{{ __("Error loading sections") }}</option>';
            });
    } else {
        sectionSelect.innerHTML = '<option value="">{{ __("All") }}</option>';
    }
});
</script>
@endsection
