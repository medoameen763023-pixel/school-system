@extends('layouts.app')

@section('header')
    <i class="fas fa-plus"></i> {{ __('Add New Homework') }}
@endsection

@section('content')
{{--
    واجهة إضافة واجب — تصميم Stitch Dark Glassmorphism
    نموذج مركزي: عنوان + صف + شعبة + مادة + وصف + تاريخ + مرفق
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .hwc-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .hwc-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }
    .hwc-container { max-width: 620px; margin: 0 auto; }
    .hwc-header { text-align: center; margin-bottom: 24px; }
    .hwc-title { font-size: 1.3rem; font-weight: 900; color: #dee1f7; margin: 0; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .hwc-card { border-radius: 22px; padding: 28px; position: relative; overflow: hidden; }
    .hwc-glow { position: absolute; top: -40px; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: -40px; width: 120px; height: 120px; background: rgba(45,212,191,0.12); border-radius: 50%; filter: blur(50px); pointer-events: none; }
    .hwc-form .sf-group { margin-bottom: 14px; }
    .hwc-form .sf-label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .hwc-form .sf-input, .hwc-form .sf-select, .hwc-form .sf-textarea {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .hwc-form .sf-input:focus, .hwc-form .sf-select:focus, .hwc-form .sf-textarea:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.1); }
    .hwc-form .sf-select option { background: #0e1322; color: #dee1f7; }
    .hwc-form .sf-textarea { resize: vertical; min-height: 80px; }
    .hwc-row { display: flex; gap: 12px; }
    .hwc-row > * { flex: 1; }
    .hwc-error { color: #f87171; font-size: 0.72rem; margin-top: 3px; }
    .hwc-file-zone {
        border: 2px dashed rgba(255,255,255,0.08); border-radius: 14px;
        padding: 24px; text-align: center; cursor: pointer; transition: all 0.3s;
    }
    .hwc-file-zone:hover { border-color: rgba(45,212,191,0.3); background: rgba(45,212,191,0.03); }
    .hwc-actions { display: flex; gap: 12px; margin-top: 18px; }
    .hwc-btn-save {
        flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 14px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
        box-shadow: 0 4px 16px rgba(45,212,191,0.25);
    }
    .hwc-btn-save:hover { transform: scale(1.02); }
    .hwc-btn-cancel {
        flex: 0.4; display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.05); color: #dee1f7; font-weight: 600;
        padding: 14px; border-radius: 999px; border: none; cursor: pointer; text-decoration: none;
        font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .hwc-btn-cancel:hover { background: rgba(255,255,255,0.08); color: #dee1f7; }
</style>

<div class="hwc-page">
    <div class="hwc-container">
        <div class="hwc-header">
            <h2 class="hwc-title">
                <i class="fas fa-circle" style="color:#2dd4bf; font-variation-settings:'FILL' 1;"></i>
                {{ __('Add New Homework') }}
            </h2>
        </div>

        <div class="glass-panel hwc-card">
            <div class="hwc-glow"></div>
            <form action="{{ route('admin.homework.store') }}" method="POST" enctype="multipart/form-data" class="hwc-form" style="position:relative; z-index:2;">
                @csrf

                <div class="hwc-row">
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Title') }}</label>
                        <input type="text" name="title" class="sf-input" value="{{ old('title') }}" required>
                        @error('title') <div class="hwc-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Due Date') }}</label>
                        <input type="date" name="due_date" class="sf-input" value="{{ old('due_date') }}" required>
                        @error('due_date') <div class="hwc-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="sf-group">
                    <label class="sf-label">{{ __('Description') }}</label>
                    <textarea name="description" class="sf-textarea" required>{{ old('description') }}</textarea>
                    @error('description') <div class="hwc-error">{{ $message }}</div> @enderror
                </div>

                <div class="hwc-row" style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Class') }}</label>
                        <select name="class_id" id="classSelect" class="sf-select" required>
                            <option value="">{{ __('Select Class') }}</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->{'name_'.app()->getLocale()} }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Section') }}</label>
                        <select name="section_id" id="sectionSelect" class="sf-select" required>
                            <option value="">{{ __('Select Class First') }}</option>
                        </select>
                    </div>
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Subject') }}</label>
                        <select name="subject_id" class="sf-select" required>
                            <option value="">{{ __('Select Subject') }}</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->{'name_'.app()->getLocale()} }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="sf-group">
                    <label class="sf-label">{{ __('Attachment') }} ({{ __('اختياري') }})</label>
                    <label class="hwc-file-zone" for="hwc-file-input">
                        <i class="fas fa-circle" style="font-size:2.2rem; color:#2dd4bf; display:block; margin-bottom:4px;"></i>
                        <span id="hwc-file-name" style="font-size:0.82rem; color:#94a3b8;">{{ __('اسحب الملفات هنا أو انقر للرفع') }}</span>
                        <span style="display:block; font-size:0.68rem; color:#64748b; margin-top:4px;">PDF, DOCX, JPG</span>
                        <input type="file" name="attachment" id="hwc-file-input" style="display:none;">
                    </label>
                </div>

                <div class="hwc-actions">
                    <button type="submit" class="hwc-btn-save">
                        <i class="fas fa-save" style="font-size:1rem; font-variation-settings:'FILL' 1;"></i>
                        {{ __('Save Homework') }}
                    </button>
                    <a href="{{ route('admin.homework.index') }}" class="hwc-btn-cancel">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('classSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('sectionSelect');
    fetch('{{ url("/api/sections") }}/' + classId)
        .then(response => response.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
            data.forEach(section => {
                sectionSelect.innerHTML += `<option value="${section.id}">${section.section_name ?? section.name_ar ?? ''}</option>`;
            });
        });
});

document.getElementById('hwc-file-input').addEventListener('change', function() {
    if(this.files.length > 0) {
        document.getElementById('hwc-file-name').textContent = this.files[0].name;
    }
});
</script>
@endsection
