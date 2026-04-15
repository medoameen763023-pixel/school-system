@extends('layouts.app')

@section('header')
    <i class="fas fa-plus"></i> {{ __('Add New Book') }}
@endsection

@section('content')
{{--
    واجهة إضافة كتاب — تصميم Stitch Dark Glassmorphism
    عنوان (عربي/إنجليزي) + تصنيف + مادة + مؤلف + ملف + صورة غلاف
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .lbc-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .lbc-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }
    .lbc-container { max-width: 620px; margin: 0 auto; }
    .lbc-header { text-align: center; margin-bottom: 24px; }
    .lbc-title { font-size: 1.3rem; font-weight: 900; color: #dee1f7; margin: 0; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .lbc-card { border-radius: 22px; padding: 28px; position: relative; overflow: hidden; }
    .lbc-glow { position: absolute; top: -40px; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: -40px; width: 120px; height: 120px; background: rgba(45,212,191,0.12); border-radius: 50%; filter: blur(50px); pointer-events: none; }
    .lbc-form .sf-group { margin-bottom: 14px; }
    .lbc-form .sf-label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .lbc-form .sf-input, .lbc-form .sf-select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .lbc-form .sf-input:focus, .lbc-form .sf-select:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.1); }
    .lbc-form .sf-select option { background: #0e1322; color: #dee1f7; }
    .lbc-row { display: flex; gap: 12px; }
    .lbc-row > * { flex: 1; }
    .lbc-error { color: #f87171; font-size: 0.72rem; margin-top: 3px; }
    .lbc-file-zone {
        border: 2px dashed rgba(255,255,255,0.08); border-radius: 14px;
        padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s;
    }
    .lbc-file-zone:hover { border-color: rgba(45,212,191,0.3); background: rgba(45,212,191,0.03); }
    .lbc-actions { display: flex; gap: 12px; margin-top: 18px; }
    .lbc-btn-save {
        flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 14px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
        box-shadow: 0 4px 16px rgba(45,212,191,0.25);
    }
    .lbc-btn-save:hover { transform: scale(1.02); }
    .lbc-btn-cancel {
        flex: 0.4; display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.05); color: #dee1f7; font-weight: 600;
        padding: 14px; border-radius: 999px; border: none; cursor: pointer; text-decoration: none;
        font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .lbc-btn-cancel:hover { background: rgba(255,255,255,0.08); color: #dee1f7; }
</style>

<div class="lbc-page">
    <div class="lbc-container">
        <div class="lbc-header">
            <h2 class="lbc-title">
                <i class="fas fa-circle" style="color:#2dd4bf; font-variation-settings:'FILL' 1;"></i>
                {{ __('Add New Book') }}
            </h2>
        </div>

        <div class="glass-panel lbc-card">
            <div class="lbc-glow"></div>
            <form action="{{ route('admin.library.store') }}" method="POST" enctype="multipart/form-data" class="lbc-form" style="position:relative; z-index:2;">
                @csrf

                <!-- Title Ar/En -->
                <div class="lbc-row">
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Title (Arabic)') }}</label>
                        <input type="text" name="title_ar" class="sf-input" value="{{ old('title_ar') }}" required>
                        @error('title_ar') <div class="lbc-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Title (English)') }}</label>
                        <input type="text" name="title_en" class="sf-input" value="{{ old('title_en') }}" required>
                        @error('title_en') <div class="lbc-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Category + Subject -->
                <div class="lbc-row">
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Category') }}</label>
                        <select name="category" class="sf-select" required>
                            <option value="book" {{ old('category') == 'book' ? 'selected' : '' }}>{{ __('Book') }}</option>
                            <option value="reference" {{ old('category') == 'reference' ? 'selected' : '' }}>{{ __('Reference') }}</option>
                            <option value="guide" {{ old('category') == 'guide' ? 'selected' : '' }}>{{ __('Guide') }}</option>
                        </select>
                    </div>
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Subject') }} ({{ __('اختياري') }})</label>
                        <select name="subject_id" class="sf-select">
                            <option value="">{{ __('General / No Subject') }}</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->{'name_'.app()->getLocale()} }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Author -->
                <div class="sf-group">
                    <label class="sf-label">{{ __('Author') }}</label>
                    <input type="text" name="author" class="sf-input" value="{{ old('author') }}">
                </div>

                <!-- Files -->
                <div class="lbc-row">
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Book File') }} (PDF, DOC)</label>
                        <label class="lbc-file-zone" for="lbc-file-input">
                            <i class="fas fa-file-upload" style="font-size:1.6rem; color:#2dd4bf; display:block; margin-bottom:4px;"></i>
                            <span id="lbc-file-name" style="font-size:0.78rem; color:#94a3b8;">{{ __('اختر ملف الكتاب') }}</span>
                            <input type="file" name="file" id="lbc-file-input" style="display:none;" required>
                        </label>
                    </div>
                    <div class="sf-group">
                        <label class="sf-label">{{ __('Cover Image') }} ({{ __('اختياري') }})</label>
                        <label class="lbc-file-zone" for="lbc-cover-input">
                            <i class="fas fa-circle" style="font-size:1.6rem; color:#ffc640; display:block; margin-bottom:4px;"></i>
                            <span id="lbc-cover-name" style="font-size:0.78rem; color:#94a3b8;">{{ __('اختر صورة الغلاف') }}</span>
                            <input type="file" name="cover_image" id="lbc-cover-input" style="display:none;">
                        </label>
                    </div>
                </div>

                <div class="lbc-actions">
                    <button type="submit" class="lbc-btn-save">
                        <i class="fas fa-save" style="font-size:1rem; font-variation-settings:'FILL' 1;"></i>
                        {{ __('Save Book') }}
                    </button>
                    <a href="{{ route('admin.library.index') }}" class="lbc-btn-cancel">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('lbc-file-input').addEventListener('change', function() {
    if(this.files.length > 0) document.getElementById('lbc-file-name').textContent = this.files[0].name;
});
document.getElementById('lbc-cover-input').addEventListener('change', function() {
    if(this.files.length > 0) document.getElementById('lbc-cover-name').textContent = this.files[0].name;
});
</script>
@endsection
