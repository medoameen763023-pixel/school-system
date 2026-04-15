@extends('layouts.app')

@section('header')
    <i class="fas fa-book-open"></i> {{ __('Homework & Assignments') }}
@endsection

@section('content')
{{--
    واجهة إدارة الواجبات — تصميم Stitch Dark Glassmorphism
    بطاقات واجبات مع progress bars + نموذج إضافة جانبي + فلتر
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .hw-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .hw-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Header */
    .hw-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .hw-title { font-size: 1.5rem; font-weight: 900; color: #dee1f7; margin: 0; display: flex; align-items: center; gap: 8px; }
    .hw-btn-add {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 10px 22px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.85rem; text-decoration: none; transition: all 0.2s;
        box-shadow: 0 4px 16px rgba(45,212,191,0.25);
    }
    .hw-btn-add:hover { transform: scale(1.03); color: #003731; }

    /* Filter */
    .hw-filter { border-radius: 16px; padding: 14px; margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
    .hw-fg { flex: 1; min-width: 150px; }
    .hw-fg label { display: block; font-size: 0.72rem; font-weight: 700; color: rgba(45,212,191,0.6); margin-bottom: 3px; }
    .hw-fg select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 10px;
        padding: 8px 12px; color: #dee1f7; font-family: inherit; font-size: 0.82rem; outline: none;
    }
    .hw-fg select:focus { border-color: #2dd4bf; }
    .hw-fg select option { background: #0e1322; }

    /* Layout: List + Form */
    .hw-layout { display: flex; gap: 24px; align-items: flex-start; }
    .hw-list { flex: 1.2; display: flex; flex-direction: column; gap: 14px; }
    .hw-form-side { flex: 0.8; position: sticky; top: 80px; }

    /* ═══ HW CARD ═══ */
    .hw-card { border-radius: 18px; padding: 18px; transition: all 0.3s; }
    .hw-card:hover { background: rgba(255,255,255,0.04); }
    .hw-card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
    .hw-card-info { display: flex; gap: 12px; flex: 1; }
    .hw-card-icon {
        width: 44px; height: 44px; border-radius: 12px; display: flex;
        align-items: center; justify-content: center; flex-shrink: 0;
    }
    .hw-card-title { font-size: 1rem; font-weight: 700; color: #dee1f7; margin: 0 0 2px; }
    .hw-card-meta { font-size: 0.78rem; color: #64748b; }

    /* Status badges */
    .hw-status { padding: 3px 12px; border-radius: 999px; font-size: 0.68rem; font-weight: 700; }
    .hw-status-active { background: rgba(45,212,191,0.15); color: #2dd4bf; border: 1px solid rgba(45,212,191,0.3); }
    .hw-status-closed { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }

    /* Progress */
    .hw-progress-wrap { margin-top: 14px; display: flex; justify-content: space-between; align-items: flex-end; }
    .hw-progress-bar { width: 55%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 999px; overflow: hidden; }
    .hw-progress-fill { height: 100%; border-radius: 999px; transition: width 0.5s; }
    .hw-progress-text { font-size: 0.72rem; margin-top: 3px; }
    .hw-due { text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; }
    .hw-due-label { font-size: 0.68rem; color: #64748b; }
    .hw-due-value { font-size: 0.82rem; font-weight: 600; }

    /* Card actions */
    .hw-card-actions {
        margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.04);
        display: flex; gap: 6px;
    }
    .hw-act {
        width: 32px; height: 32px; border-radius: 8px; display: flex;
        align-items: center; justify-content: center; background: rgba(255,255,255,0.04);
        border: none; color: #94a3b8; cursor: pointer; transition: all 0.2s;
    }
    .hw-act .material-symbols-outlined { font-size: 1rem; }
    .hw-act-dl:hover { color: #60a5fa; background: rgba(59,130,246,0.1); }
    .hw-act-del:hover { color: #f87171; background: rgba(248,113,113,0.1); }

    /* ═══ CREATE FORM SIDEBAR ═══ */
    .hw-form-card { border-radius: 22px; padding: 22px; border-color: rgba(45,212,191,0.15) !important; position: relative; overflow: hidden; }
    .hw-form-glow { position: absolute; top: -30px; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: -30px; width: 100px; height: 100px; background: rgba(45,212,191,0.12); border-radius: 50%; filter: blur(50px); pointer-events: none; }
    .hw-form-title { font-size: 1.1rem; font-weight: 800; color: #dee1f7; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }

    .hw-form .sf-group { margin-bottom: 12px; }
    .hw-form .sf-label { display: block; font-size: 0.78rem; font-weight: 600; color: #94a3b8; margin-bottom: 4px; }
    .hw-form .sf-input, .hw-form .sf-select, .hw-form .sf-textarea {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 12px; color: #dee1f7; font-family: inherit; font-size: 0.85rem;
        outline: none; transition: all 0.3s;
    }
    .hw-form .sf-input:focus, .hw-form .sf-select:focus, .hw-form .sf-textarea:focus { border-color: #2dd4bf; box-shadow: 0 0 10px rgba(45,212,191,0.1); }
    .hw-form .sf-select option { background: #0e1322; color: #dee1f7; }
    .hw-form .sf-textarea { resize: vertical; min-height: 70px; }
    .hw-form .sf-row { display: flex; gap: 10px; }
    .hw-form .sf-row > * { flex: 1; }

    /* File upload area */
    .hw-file-zone {
        border: 2px dashed rgba(255,255,255,0.08); border-radius: 14px;
        padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s;
    }
    .hw-file-zone:hover { border-color: rgba(45,212,191,0.3); background: rgba(45,212,191,0.03); }

    .hw-btn-save {
        width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 14px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
        box-shadow: 0 4px 16px rgba(45,212,191,0.25); margin-top: 14px;
    }
    .hw-btn-save:hover { transform: scale(1.02); }

    /* Error */
    .hw-error { color: #f87171; font-size: 0.72rem; margin-top: 3px; }

    /* Empty */
    .hw-empty { text-align: center; padding: 40px; border-radius: 18px; }

    /* Responsive */
    @media (max-width: 1024px) {
        .hw-layout { flex-direction: column; }
        .hw-form-side { position: static; width: 100%; }
    }

    /* Print */
    @media print {
        .no-print { display: none !important; }
        .hw-page .glass-panel { background: #fff !important; border: 1px solid #ddd !important; backdrop-filter: none !important; }
    }
</style>

<div class="hw-page">

    <!-- Header -->
    <div class="hw-header no-print">
        <h2 class="hw-title">
            <i class="fas fa-clipboard" style="color:#2dd4bf;"></i>
            {{ __('Manage Homework') }}
        </h2>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.homework.index') }}" class="no-print">
        <div class="glass-panel hw-filter">
            <div class="hw-fg">
                <label>{{ __('Class') }}</label>
                <select name="class_id" onchange="this.form.submit()">
                    <option value="">{{ __('All Classes') }}</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <!-- Layout: List + Form -->
    <div class="hw-layout">

        <!-- ═══ HW LIST ═══ -->
        <div class="hw-list">
            @forelse($homeworks as $homework)
            @php
                $due = \Carbon\Carbon::parse($homework->due_date);
                $isPast = $due->isPast();
                $daysLeft = $due->diffInDays(now(), false);
                $subjectName = $homework->subject ? $homework->subject->{'name_'.app()->getLocale()} : '-';
                $className = $homework->schoolClass ? $homework->schoolClass->{'name_'.app()->getLocale()} : '-';
                $sectionName = $homework->section ? $homework->section->name : '';
                // Color per subject (simple hash)
                $colors = ['#2dd4bf', '#f87171', '#fbbf24', '#60a5fa', '#a78bfa', '#34d399'];
                $cIdx = $homework->subject_id ? ($homework->subject_id % count($colors)) : 0;
                $subColor = $colors[$cIdx];
            @endphp
            <div class="glass-panel hw-card">
                <div class="hw-card-top">
                    <div class="hw-card-info">
                        <div class="hw-card-icon" style="background:{{ $subColor }}15; border:1px solid {{ $subColor }}30; color:{{ $subColor }};">
                            <i class="fas fa-clipboard"></i>
                        </div>
                        <div>
                            <h3 class="hw-card-title">{{ $homework->title }}</h3>
                            <span class="hw-card-meta">{{ $subjectName }} • {{ $className }} {{ $sectionName ? '- '.$sectionName : '' }}</span>
                            @if($homework->description)
                                <p style="font-size:0.75rem; color:#64748b; margin:4px 0 0;">{{ Str::limit($homework->description, 80) }}</p>
                            @endif
                        </div>
                    </div>
                    @if($homework->status == 'active')
                        <span class="hw-status hw-status-active">{{ __('مفتوح') }}</span>
                    @else
                        <span class="hw-status hw-status-closed">{{ __('مغلق') }}</span>
                    @endif
                </div>

                <div class="hw-progress-wrap">
                    <div>
                        <div style="font-size:0.68rem; color:#64748b; margin-bottom:3px;">{{ __('الموعد النهائي') }}</div>
                        <div class="hw-due-value" style="color:{{ $isPast ? '#f87171' : '#2dd4bf' }};">
                            {{ $due->format('Y-m-d') }}
                            @if($isPast)
                                <span style="font-size:0.7rem;">({{ __('منتهي') }})</span>
                            @else
                                <span style="font-size:0.7rem;">({{ __('متبقي') }} {{ abs($daysLeft) }} {{ __('يوم') }})</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="hw-card-actions">
                    @if($homework->attachment)
                        <a href="{{ asset('storage/' . $homework->attachment) }}" target="_blank" class="hw-act hw-act-dl" title="{{ __('Download') }}">
                            <i class="fas fa-download"></i>
                        </a>
                    @endif
                    <form action="{{ route('admin.homework.destroy', $homework->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="hw-act hw-act-del" title="{{ __('Delete') }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="glass-panel hw-empty">
                <i class="fas fa-clipboard" style="font-size:2.5rem; color:#2f3445; display:block; margin-bottom:8px;"></i>
                <p style="color:#94a3b8; font-size:0.9rem;">{{ __('No homework found.') }}</p>
            </div>
            @endforelse

            <div style="margin-top:10px;">
                {{ $homeworks->links() }}
            </div>
        </div>

        <!-- ═══ CREATE FORM SIDEBAR ═══ -->
        <div class="hw-form-side no-print">
            <div class="glass-panel hw-form-card">
                <div class="hw-form-glow"></div>
                <div class="hw-form-title" style="position:relative; z-index:2;">
                    <i class="fas fa-circle" style="color:#2dd4bf;"></i>
                    {{ __('Add Homework') }}
                </div>

                <form action="{{ route('admin.homework.store') }}" method="POST" enctype="multipart/form-data" class="hw-form" style="position:relative; z-index:2;">
                    @csrf

                    <div class="sf-group">
                        <label class="sf-label">{{ __('Title') }}</label>
                        <input type="text" name="title" class="sf-input" placeholder="{{ __('أدخل عنواناً واضحاً...') }}" value="{{ old('title') }}" required>
                        @error('title') <div class="hw-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="sf-row">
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
                    </div>

                    <div class="sf-row">
                        <div class="sf-group">
                            <label class="sf-label">{{ __('Subject') }}</label>
                            <select name="subject_id" class="sf-select" required>
                                <option value="">{{ __('Select Subject') }}</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->{'name_'.app()->getLocale()} }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sf-group">
                            <label class="sf-label">{{ __('Due Date') }}</label>
                            <input type="date" name="due_date" class="sf-input" value="{{ old('due_date') }}" required>
                        </div>
                    </div>

                    <div class="sf-group">
                        <label class="sf-label">{{ __('Description') }}</label>
                        <textarea name="description" class="sf-textarea" placeholder="{{ __('اكتب التعليمات والمهام المطلوبة...') }}" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="sf-group">
                        <label class="sf-label">{{ __('Attachment') }} ({{ __('اختياري') }})</label>
                        <label class="hw-file-zone" for="hw-file-input">
                            <i class="fas fa-circle" style="font-size:2rem; color:#2dd4bf; display:block; margin-bottom:4px;"></i>
                            <span style="font-size:0.82rem; color:#94a3b8;">{{ __('اسحب الملفات هنا أو انقر للرفع') }}</span>
                            <span style="display:block; font-size:0.68rem; color:#64748b; margin-top:4px;">PDF, DOCX, JPG — {{ __('الحد الأقصى 20 ميجابايت') }}</span>
                            <input type="file" name="attachment" id="hw-file-input" style="display:none;">
                        </label>
                    </div>

                    <button type="submit" class="hw-btn-save">
                        <i class="fas fa-paper-plane" style="font-size:1rem; font-variation-settings:'FILL' 1;"></i>
                        {{ __('Save Homework') }}
                    </button>
                </form>
            </div>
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

// Show filename when file selected
document.getElementById('hw-file-input').addEventListener('change', function() {
    if(this.files.length > 0) {
        this.closest('.hw-file-zone').querySelector('span:nth-child(2)').textContent = this.files[0].name;
    }
});
</script>
@endsection
