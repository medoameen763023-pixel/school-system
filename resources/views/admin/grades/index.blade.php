@extends('layouts.app')

@section('header')
    <i class="fas fa-star"></i> {{ __('Grades & Marks') }}
@endsection

@section('content')
{{--
    واجهة رصد الدرجات — تصميم Stitch Dark Glassmorphism
    فلتر: صف + شعبة + مادة + نوع اختبار + فصل دراسي → جدول إدخال/transcript
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .gr-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .gr-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

    /* ═══ HEADER ═══ */
    .gr-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 24px; }
    .gr-title-wrap { display: flex; align-items: center; gap: 10px; }
    .gr-title-icon { width: 36px; height: 36px; border-radius: 10px; background: rgba(251,191,36,0.15); color: #fbbf24; display: flex; align-items: center; justify-content: center; }
    .gr-title { font-size: 1.4rem; font-weight: 900; color: #dee1f7; margin: 0; }

    /* ═══ FILTER PANEL ═══ */
    .gr-filter { border-radius: 22px; padding: 22px; margin-bottom: 24px; }
    .gr-filter-grid { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end; }
    .gr-fg { flex: 1; min-width: 150px; }
    .gr-fg label { display: block; font-size: 0.78rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; padding-inline-start: 2px; }
    .gr-fg select, .gr-fg input {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 14px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.85rem;
        outline: none; transition: all 0.3s;
    }
    .gr-fg select:focus, .gr-fg input:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .gr-fg select option { background: #0e1322; color: #dee1f7; }

    /* ═══ EXAM PILLS ═══ */
    .gr-pills { flex-basis: 100%; margin-top: 4px; }
    .gr-pills-label { font-size: 0.78rem; font-weight: 600; color: #94a3b8; margin-bottom: 8px; display: block; }
    .gr-pills-wrap { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    .gr-pill {
        padding: 8px 18px; border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.12);
        background: rgba(255,255,255,0.03); color: #94a3b8;
        font-size: 0.82rem; font-weight: 700; cursor: pointer; transition: all 0.2s; white-space: nowrap;
    }
    .gr-pill:hover { border-color: rgba(45,212,191,0.4); color: #2dd4bf; }
    .gr-pill.active { background: #2dd4bf; color: #003731; border-color: #2dd4bf; box-shadow: 0 2px 12px rgba(45,212,191,0.3); }
    .gr-pill-report { border-style: dashed; }
    .gr-pill-report.active { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border-color: transparent; }
    .gr-pill-divider { width: 1px; height: 24px; background: rgba(255,255,255,0.1); margin: 0 4px; }
    .gr-btn-filter {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 10px 24px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.85rem; transition: all 0.2s;
    }
    .gr-btn-filter:hover { transform: scale(1.03); box-shadow: 0 4px 16px rgba(45,212,191,0.25); }

    /* ═══ INFO BANNER ═══ */
    .gr-info-banner {
        margin-bottom: 20px; padding: 12px 18px; border-radius: 14px;
        background: rgba(45,212,191,0.08); border: 1px solid rgba(45,212,191,0.2);
        display: flex; align-items: center; gap: 10px; color: #2dd4bf; font-size: 0.85rem;
    }

    /* ═══ GRADE TABLE ═══ */
    .gr-table-wrap { border-radius: 22px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3); margin-bottom: 20px; }
    .gr-table-header {
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
        padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.06); gap: 10px;
    }
    .gr-table-title { font-size: 1rem; font-weight: 700; color: #dee1f7; margin: 0; display: flex; align-items: center; gap: 8px; }
    .gr-table-meta { font-size: 0.75rem; color: #64748b; }

    .gr-table { width: 100%; border-collapse: collapse; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .gr-table thead tr { background: rgba(255,255,255,0.04); }
    .gr-table thead th { padding: 14px 16px; color: #94a3b8; font-weight: 700; font-size: 0.78rem; border-bottom: 1px solid rgba(255,255,255,0.08); white-space: nowrap; }
    .gr-table tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    .gr-table tbody tr:hover { background: rgba(255,255,255,0.04); }
    .gr-table tbody td { padding: 12px 16px; color: #dee1f7; font-size: 0.85rem; vertical-align: middle; }
    .gr-table thead th.gr-th-total { background: rgba(45,212,191,0.06); color: #2dd4bf; }

    /* Grade input */
    .gr-grade-input {
        width: 60px; background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08); border-radius: 10px;
        text-align: center; color: #2dd4bf; font-weight: 700; font-size: 0.88rem;
        padding: 6px; outline: none; transition: all 0.3s; font-family: inherit;
    }
    .gr-grade-input:focus { border-color: #2dd4bf; box-shadow: 0 0 8px rgba(45,212,191,0.15); }

    /* Total cell */
    .gr-total-cell { text-align: center; }
    .gr-total-value { font-size: 1.1rem; font-weight: 900; }

    /* Grade badge */
    .gr-grade-badge { padding: 4px 14px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; display: inline-flex; }
    .gr-badge-excellent { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
    .gr-badge-vgood { background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
    .gr-badge-good { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
    .gr-badge-fail { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }

    /* Avatar */
    .gr-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.65rem; flex-shrink: 0;
        background: rgba(148,163,184,0.15); color: #94a3b8;
        border: 1px solid rgba(255,255,255,0.08);
    }

    /* Action buttons */
    .gr-act-btn {
        width: 28px; height: 28px; border-radius: 8px; display: inline-flex;
        align-items: center; justify-content: center; background: transparent;
        border: none; color: #94a3b8; cursor: pointer; transition: all 0.2s;
    }
    .gr-act-btn .material-symbols-outlined { font-size: 0.9rem; }
    .gr-act-edit:hover { color: #fbbf24; background: rgba(251,191,36,0.1); }
    .gr-act-delete:hover { color: #f87171; background: rgba(248,113,113,0.1); }

    /* ═══ STATS PANEL ═══ */
    .gr-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 20px; }
    .gr-stat-card {
        padding: 18px; border-radius: 16px; display: flex; align-items: center; justify-content: space-between;
        border-inline-end: 3px solid transparent;
    }
    .gr-stat-label { font-size: 0.75rem; color: #64748b; margin-bottom: 2px; }
    .gr-stat-value { font-size: 1.3rem; font-weight: 900; color: #dee1f7; }
    .gr-stat-icon { width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }

    /* ═══ FOOTER BAR ═══ */
    .gr-footer-bar {
        position: sticky; bottom: 0; z-index: 30; border-radius: 999px;
        padding: 10px 16px; display: flex; flex-wrap: wrap; align-items: center;
        justify-content: space-between; gap: 12px;
        background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 -4px 30px rgba(0,0,0,0.3);
    }
    .gr-btn-save {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 12px 28px; border-radius: 999px; border: none;
        box-shadow: 0 4px 16px rgba(45,212,191,0.3);
        cursor: pointer; font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .gr-btn-save:hover { transform: scale(1.03); }
    .gr-btn-outline {
        display: inline-flex; align-items: center; gap: 6px;
        border: 1px solid rgba(255,255,255,0.12); color: #dee1f7;
        padding: 10px 18px; border-radius: 999px; background: transparent;
        font-size: 0.82rem; cursor: pointer; transition: all 0.2s; font-family: inherit;
    }
    .gr-btn-outline:hover { background: rgba(255,255,255,0.05); }

    /* ═══ TRANSCRIPT HEADERS ═══ */
    .gr-sem1-hdr { background: rgba(99,102,241,0.1) !important; color: #818cf8; }
    .gr-sem2-hdr { background: rgba(16,185,129,0.1) !important; color: #34d399; }
    .gr-year-hdr { background: rgba(251,191,36,0.1) !important; color: #fbbf24; }
    .gr-highlight-col { background: rgba(99,102,241,0.05); }
    .gr-sem-total { background: rgba(45,212,191,0.06); font-weight: 800 !important; color: #2dd4bf; }
    .gr-year-total { background: rgba(251,191,36,0.08); font-weight: 900 !important; }

    /* ═══ MODAL ═══ */
    .gr-modal {
        display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1000;
        background: rgba(10,15,30,0.7); backdrop-filter: blur(6px);
        align-items: center; justify-content: center; padding: 20px;
    }
    .gr-modal.show { display: flex; }
    .gr-modal-box {
        width: 100%; max-width: 420px; border-radius: 22px; padding: 28px;
        background: rgba(20, 27, 45, 0.95); backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    }
    .gr-modal-title { font-size: 1.1rem; font-weight: 800; color: #dee1f7; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .gr-modal .sf-group { margin-bottom: 14px; }
    .gr-modal .sf-label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .gr-modal .sf-input {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .gr-modal .sf-input:focus { border-color: #2dd4bf; }

    /* ═══ PRINT ═══ */
    @media print {
        .no-print, .gr-footer-bar { display: none !important; }
        .gr-page .glass-panel { background: #fff !important; border: 1px solid #ddd !important; backdrop-filter: none !important; }
        .gr-table th, .gr-table td { border: 1px solid #333 !important; padding: 4px 6px !important; font-size: 10px !important; color: #000 !important; }
        body { background: #fff !important; }
        .gr-sem1-hdr, .gr-sem2-hdr, .gr-year-hdr, .gr-highlight-col, .gr-sem-total, .gr-year-total {
            -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;
        }
    }
</style>

<div class="gr-page">

    <!-- ═══ HEADER ═══ -->
    <div class="gr-header no-print">
        <div class="gr-title-wrap">
            <div class="gr-title-icon">
                <i class="fas fa-circle"></i>
            </div>
            <h2 class="gr-title">{{ __('Grades & Marks') }}</h2>
        </div>
    </div>

    <!-- ═══ FILTER ═══ -->
    <form method="GET" action="{{ route('admin.grades.index') }}" class="no-print">
        <div class="glass-panel gr-filter">
            <div class="gr-filter-grid">
                <div class="gr-fg">
                    <label>{{ __('Class') }}</label>
                    <select name="class_id" id="classSelect" required>
                        <option value="">-- {{ __('Select Class') }} --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>
                                {{ $class->{'name_'.app()->getLocale()} }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="gr-fg" style="min-width:130px;">
                    <label>{{ __('Section') }}</label>
                    <select name="section_id" id="sectionSelect" required>
                        <option value="">{{ __('Select Class First') }}</option>
                    </select>
                </div>
                <div class="gr-fg">
                    <label>{{ __('Subject') }}</label>
                    <select name="subject_id" required>
                        <option value="">-- {{ __('Select Subject') }} --</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ $selected_subject == $subject->id ? 'selected' : '' }}>
                                {{ $subject->{'name_'.app()->getLocale()} }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="gr-fg" id="semesterGroup" style="min-width:120px;">
                    <label>{{ __('Semester') }}</label>
                    <select name="semester">
                        <option value="1" {{ $selected_semester == '1' ? 'selected' : '' }}>{{ __('الفصل الأول') }}</option>
                        <option value="2" {{ $selected_semester == '2' ? 'selected' : '' }}>{{ __('الفصل الثاني') }}</option>
                    </select>
                </div>
                <!-- Exam Type Pills -->
                <div class="gr-pills">
                    <span class="gr-pills-label">{{ __('Exam Type') }}</span>
                    <input type="hidden" name="exam_type" id="examTypeInput" value="{{ $selected_exam }}">
                    <div class="gr-pills-wrap">
                        <button type="button" class="gr-pill {{ $selected_exam == 'monthly_1' ? 'active' : '' }}" data-val="monthly_1">{{ __('شهري 1') }}</button>
                        <button type="button" class="gr-pill {{ $selected_exam == 'monthly_2' ? 'active' : '' }}" data-val="monthly_2">{{ __('شهري 2') }}</button>
                        <button type="button" class="gr-pill {{ $selected_exam == 'monthly_3' ? 'active' : '' }}" data-val="monthly_3">{{ __('شهري 3') }}</button>
                        <button type="button" class="gr-pill {{ $selected_exam == 'final' ? 'active' : '' }}" data-val="final">{{ __('النهائي') }}</button>
                        <span class="gr-pill-divider"></span>
                        <button type="button" class="gr-pill gr-pill-report {{ $selected_exam == 'all_semester_1' ? 'active' : '' }}" data-val="all_semester_1">📊 {{ __('كشف الفصل الأول') }}</button>
                        <button type="button" class="gr-pill gr-pill-report {{ $selected_exam == 'all_both' ? 'active' : '' }}" data-val="all_both">📊 {{ __('كشف الفصلين') }}</button>
                    </div>
                </div>
                <div style="flex:0; align-self:flex-end;">
                    <button type="submit" class="gr-btn-filter">
                        <i class="fas fa-circle" style="font-size:1rem;"></i>
                        {{ __('Filter') }}
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- ═══ MAX GRADE INFO ═══ --}}
    @if($selected_exam && !in_array($selected_exam, ['all_semester_1', 'all_both']))
    <div class="gr-info-banner no-print">
        <i class="fas fa-info-circle" style="font-size:1.1rem;"></i>
        <span>
            @if(in_array($selected_exam, ['monthly_1','monthly_2','monthly_3']))
                {{ __('الدرجة القصوى للاختبار الشهري') }}: <strong>{{ $maxGrade }}</strong> {{ __('درجة') }}
                &nbsp;|&nbsp; {{ __('محصلة الأشهر (المجموع ÷ 6)') }}: <strong>20</strong>
            @else
                {{ __('الدرجة القصوى للاختبار النهائي') }}: <strong>{{ $maxGrade }}</strong> {{ __('درجة') }}
            @endif
            &nbsp;|&nbsp; {{ __('مجموع الفصل') }}: <strong>50</strong>
        </span>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- ═══ SINGLE EXAM: GRADE ENTRY TABLE ═══ --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    @if(count($students) > 0 && !in_array($selected_exam, ['all_semester_1', 'all_both']))
    @php $gradesPlucked = collect($grades)->keyBy('student_id'); @endphp

    <form action="{{ route('admin.grades.store') }}" method="POST" id="gradeForm">
        @csrf
        <input type="hidden" name="class_id"   value="{{ $selected_class }}">
        <input type="hidden" name="section_id" value="{{ $selected_section }}">
        <input type="hidden" name="subject_id" value="{{ $selected_subject }}">
        <input type="hidden" name="exam_type"  value="{{ $selected_exam }}">
        <input type="hidden" name="semester"   value="{{ $selected_semester }}">

        <div class="glass-panel gr-table-wrap">
            <div class="gr-table-header no-print">
                <h3 class="gr-table-title">
                    <i class="fas fa-circle" style="color:#fbbf24;"></i>
                    {{ __('Enter / Edit Grades') }}
                </h3>
                <div class="gr-table-meta">
                    {{ __('Semester') }}: {{ $selected_semester == '1' ? __('الفصل الأول') : __('الفصل الثاني') }}
                    | {{ __('نوع الاختبار') }}: {{ __($selected_exam) }}
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table class="gr-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Student Name') }}</th>
                            <th style="text-align:center;">{{ __('Grade') }} ({{ __('من') }} {{ $maxGrade }})</th>
                            <th style="text-align:center;">%</th>
                            <th>{{ __('Rating') }}</th>
                            <th class="no-print" style="text-align:center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        @php
                            $g = $gradesPlucked->get($student->id);
                            $gradeVal = $g ? $g->grade : '';
                            $pct = ($g && $g->max_grade > 0) ? round(($g->grade / $g->max_grade) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td style="color:#94a3b8; font-weight:600;">{{ $loop->iteration }}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <div class="gr-avatar">{{ mb_substr($student->{'full_name_'.app()->getLocale()} ?? '?', 0, 2) }}</div>
                                    <span style="font-weight:600;">{{ $student->{'full_name_'.app()->getLocale()} }}</span>
                                </div>
                            </td>
                            <td style="text-align:center;">
                                <input type="number" name="grades[{{ $student->id }}]" class="gr-grade-input"
                                    value="{{ $gradeVal }}" step="0.5" min="0" max="{{ $maxGrade }}"
                                    oninput="validateGrade(this, {{ $maxGrade }})"
                                    style="color: {{ $pct >= 90 ? '#34d399' : ($pct >= 70 ? '#60a5fa' : ($pct >= 50 ? '#fbbf24' : '#f87171')) }};">
                            </td>
                            <td style="text-align:center;">
                                @if($g)
                                    <span style="color: {{ $pct >= 90 ? '#34d399' : ($pct >= 70 ? '#60a5fa' : ($pct >= 50 ? '#fbbf24' : '#f87171')) }}; font-weight:700;">{{ $pct }}%</span>
                                @else
                                    <span style="color:#64748b;">-</span>
                                @endif
                            </td>
                            <td>
                                @if($g)
                                    @if($pct >= 90)
                                        <span class="gr-grade-badge gr-badge-excellent">{{ __('ممتاز') }}</span>
                                    @elseif($pct >= 70)
                                        <span class="gr-grade-badge gr-badge-vgood">{{ __('جيد جداً') }}</span>
                                    @elseif($pct >= 50)
                                        <span class="gr-grade-badge gr-badge-good">{{ __('جيد') }}</span>
                                    @else
                                        <span class="gr-grade-badge gr-badge-fail">{{ __('ضعيف') }}</span>
                                    @endif
                                @endif
                            </td>
                            <td class="no-print" style="text-align:center;">
                                @if($g)
                                <div style="display:flex; gap:4px; justify-content:center;">
                                    <button type="button" class="gr-act-btn gr-act-edit"
                                        onclick="openEditGrade({{ $g->id }}, {{ $g->grade }}, {{ $g->max_grade }}, '{{ addslashes($g->notes ?? '') }}')"
                                        title="{{ __('Edit Notes/Max') }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="gr-act-btn gr-act-delete"
                                        onclick="confirmDelete({{ $g->id }})" title="{{ __('Delete') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Stats --}}
        @if(count($grades) > 0)
        @php
            $count = count($grades);
            $totalPct = 0;
            $maxG = 0; $minG = 999;
            foreach($grades as $gr) {
                if($gr->max_grade > 0) $totalPct += ($gr->grade / $gr->max_grade) * 100;
                if($gr->grade > $maxG) $maxG = $gr->grade;
                if($gr->grade < $minG) $minG = $gr->grade;
            }
            $avg = $count > 0 ? round($totalPct / $count, 1) : 0;
            $passRate = $count > 0 ? round(collect($grades)->filter(fn($g) => $g->max_grade > 0 && ($g->grade / $g->max_grade * 100) >= 50)->count() / $count * 100) : 0;
        @endphp
        <div class="gr-stats no-print">
            <div class="glass-panel gr-stat-card" style="border-inline-end-color:#34d399;">
                <div>
                    <p class="gr-stat-label">{{ __('أعلى درجة') }}</p>
                    <div class="gr-stat-value">{{ $maxG }} <span style="font-size:0.7rem; color:#64748b;">/ {{ $maxGrade }}</span></div>
                </div>
                <div class="gr-stat-icon" style="background:rgba(16,185,129,0.1); color:#34d399;">
                    <i class="fas fa-circle"></i>
                </div>
            </div>
            <div class="glass-panel gr-stat-card" style="border-inline-end-color:#f87171;">
                <div>
                    <p class="gr-stat-label">{{ __('أقل درجة') }}</p>
                    <div class="gr-stat-value">{{ $minG }} <span style="font-size:0.7rem; color:#64748b;">/ {{ $maxGrade }}</span></div>
                </div>
                <div class="gr-stat-icon" style="background:rgba(239,68,68,0.1); color:#f87171;">
                    <i class="fas fa-circle"></i>
                </div>
            </div>
            <div class="glass-panel gr-stat-card" style="border-inline-end-color:#60a5fa;">
                <div>
                    <p class="gr-stat-label">{{ __('متوسط الفصل') }}</p>
                    <div class="gr-stat-value">{{ $avg }}%</div>
                </div>
                <div class="gr-stat-icon" style="background:rgba(59,130,246,0.1); color:#60a5fa;">
                    <i class="fas fa-circle"></i>
                </div>
            </div>
            <div class="glass-panel gr-stat-card" style="border-inline-end-color:#2dd4bf;">
                <div>
                    <p class="gr-stat-label">{{ __('نسبة النجاح') }}</p>
                    <div class="gr-stat-value">{{ $passRate }}%</div>
                </div>
                <div class="gr-stat-icon" style="background:rgba(45,212,191,0.1); color:#2dd4bf;">
                    <i class="fas fa-school"></i>
                </div>
            </div>
        </div>
        @endif

        <!-- Footer Bar -->
        <div class="gr-footer-bar no-print">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="gr-btn-save">
                    <i class="fas fa-save" style="font-size:1rem; font-variation-settings:'FILL' 1;"></i>
                    {{ __('Save Grades') }}
                </button>
                @if(count($grades) > 0)
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="gr-btn-outline" style="text-decoration:none;">
                    <i class="fas fa-download" style="font-size:1rem; color:#94a3b8;"></i>
                    {{ __('Export CSV') }}
                </a>
                @endif
                <button type="button" class="gr-btn-outline" onclick="window.print()">
                    <i class="fas fa-print" style="font-size:1rem; color:#94a3b8;"></i>
                    {{ __('Print') }}
                </button>
            </div>
            <p style="font-size:0.78rem; color:#64748b;">{{ __('Students') }}: <strong style="color:#dee1f7;">{{ count($students) }}</strong></p>
        </div>
    </form>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- ═══ TRANSCRIPT VIEW ═══ --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    @elseif(in_array($selected_exam ?? '', ['all_semester_1', 'all_both']) && !empty($transcript))

    <div class="glass-panel gr-table-wrap" id="transcript-card">
        <div class="gr-table-header">
            <h3 class="gr-table-title">
                <i class="fas fa-clipboard" style="color:#818cf8;"></i>
                @php $subjectObj = $subjects->firstWhere('id', $selected_subject); @endphp
                {{ $selected_exam === 'all_semester_1' ? __('كشف درجات الفصل الأول') : __('كشف درجات الفصلين') }}
                @if($subjectObj)
                    <span style="color:#818cf8; font-size:0.85rem;">— {{ $subjectObj->{'name_'.app()->getLocale()} }}</span>
                @endif
            </h3>
            <div style="display:flex; gap:8px;" class="no-print">
                <button type="button" class="gr-btn-outline" onclick="window.print()">
                    <i class="fas fa-print" style="font-size:1rem;"></i>
                    {{ __('Print') }}
                </button>
            </div>
        </div>

        <div class="gr-info-banner no-print" style="margin:0 16px 16px;">
            <i class="fas fa-info-circle" style="font-size:1rem;"></i>
            {{ __('ملاحظة: هذا الكشف مخصص للطباعة والعرض النهائي. لتعديل درجات الطلاب، يرجى تصفية النتائج بناءً على نوع الاختبار المحدد.') }}
        </div>

        <div style="overflow-x:auto;">
            <table class="gr-table" style="text-align:center;">
                <thead>
                    <tr>
                        <th rowspan="2" style="vertical-align:middle;">#</th>
                        <th rowspan="2" style="vertical-align:middle; text-align:{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; min-width:160px;">{{ __('اسم الطالب') }}</th>
                        <th colspan="6" class="gr-sem1-hdr">{{ __('الفصل الدراسي الأول') }}</th>
                        @if($selected_exam === 'all_both')
                            <th colspan="6" class="gr-sem2-hdr">{{ __('الفصل الدراسي الثاني') }}</th>
                            <th rowspan="2" class="gr-year-hdr" style="vertical-align:middle;">{{ __('المجموع') }}<br><small>(100)</small></th>
                        @endif
                    </tr>
                    <tr>
                        <th>{{ __('شهري 1') }}<br><small style="color:#64748b;">(40)</small></th>
                        <th>{{ __('شهري 2') }}<br><small style="color:#64748b;">(40)</small></th>
                        <th>{{ __('شهري 3') }}<br><small style="color:#64748b;">(40)</small></th>
                        <th class="gr-highlight-col">{{ __('المحصلة') }}<br><small style="color:#64748b;">(20)</small></th>
                        <th>{{ __('النهائي') }}<br><small style="color:#64748b;">(30)</small></th>
                        <th class="gr-sem-total">{{ __('المجموع') }}<br><small>(50)</small></th>
                        @if($selected_exam === 'all_both')
                            <th>{{ __('شهري 1') }}<br><small style="color:#64748b;">(40)</small></th>
                            <th>{{ __('شهري 2') }}<br><small style="color:#64748b;">(40)</small></th>
                            <th>{{ __('شهري 3') }}<br><small style="color:#64748b;">(40)</small></th>
                            <th class="gr-highlight-col">{{ __('المحصلة') }}<br><small style="color:#64748b;">(20)</small></th>
                            <th>{{ __('النهائي') }}<br><small style="color:#64748b;">(30)</small></th>
                            <th class="gr-sem-total">{{ __('المجموع') }}<br><small>(50)</small></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($transcript as $idx => $row)
                    @php
                        $finalVal = $selected_exam === 'all_both' ? ($row['year_total'] ?? 0) : ($row['sem1_total'] ?? 0);
                        $maxT = $selected_exam === 'all_both' ? 100 : 50;
                        $pct = $maxT > 0 ? round(($finalVal / $maxT) * 100, 1) : 0;
                        $color = $pct >= 90 ? '#34d399' : ($pct >= 70 ? '#60a5fa' : ($pct >= 50 ? '#fbbf24' : '#f87171'));
                    @endphp
                    <tr>
                        <td style="color:#818cf8; font-weight:700;">{{ $idx + 1 }}</td>
                        <td style="text-align:{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; font-weight:600;">{{ $row['student']->{'full_name_'.app()->getLocale()} }}</td>
                        <td>{{ $row['sem1_m1'] ?? '-' }}</td>
                        <td>{{ $row['sem1_m2'] ?? '-' }}</td>
                        <td>{{ $row['sem1_m3'] ?? '-' }}</td>
                        <td class="gr-highlight-col"><strong>{{ $row['sem1_monthly'] > 0 ? $row['sem1_monthly'] : '-' }}</strong></td>
                        <td>{{ $row['sem1_final'] ?? '-' }}</td>
                        <td class="gr-sem-total">{{ $row['sem1_total'] > 0 ? $row['sem1_total'] : '-' }}</td>
                        @if($selected_exam === 'all_both')
                            <td>{{ $row['sem2_m1'] ?? '-' }}</td>
                            <td>{{ $row['sem2_m2'] ?? '-' }}</td>
                            <td>{{ $row['sem2_m3'] ?? '-' }}</td>
                            <td class="gr-highlight-col"><strong>{{ $row['sem2_monthly'] > 0 ? $row['sem2_monthly'] : '-' }}</strong></td>
                            <td>{{ $row['sem2_final'] ?? '-' }}</td>
                            <td class="gr-sem-total">{{ $row['sem2_total'] > 0 ? $row['sem2_total'] : '-' }}</td>
                            <td class="gr-year-total" style="color:{{ $color }};">{{ $row['year_total'] > 0 ? $row['year_total'] : '-' }}</td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @elseif($selected_class && $selected_section && $selected_subject && $selected_exam)
    <div class="glass-panel" style="border-radius:18px; padding:40px; text-align:center; margin-top:20px;">
        <i class="fas fa-circle" style="font-size:2.5rem; color:#64748b; display:block; margin-bottom:8px;"></i>
        <p style="color:#94a3b8; font-size:0.9rem;">{{ __('No records found.') }}</p>
    </div>
    @endif

</div>

{{-- ═══ EDIT GRADE MODAL ═══ --}}
<div id="edit-grade-modal" class="gr-modal" onclick="if(event.target===this) closeEditModal()">
    <div class="gr-modal-box">
        <div class="gr-modal-title">
            <i class="fas fa-edit" style="color:#fbbf24;"></i>
            {{ __('Edit Grade') }}
        </div>
        <form id="edit-grade-form" method="POST">
            @csrf @method('PATCH')
            <div class="sf-group">
                <label class="sf-label">{{ __('Grade') }}</label>
                <input type="number" step="0.5" name="grade" id="edit-grade-val" class="sf-input" required min="0" max="{{ $maxGrade ?? 30 }}">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Max Grade') }}</label>
                <input type="number" step="0.5" name="max_grade" id="edit-max-grade-val" class="sf-input" required min="1" max="{{ $maxGrade ?? 30 }}" readonly>
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Notes') }}</label>
                <input type="text" name="notes" id="edit-grade-notes" class="sf-input">
            </div>
            <div style="display:flex; gap:10px; margin-top:16px;">
                <button type="submit" class="gr-btn-save" style="flex:1;">{{ __('Save') }}</button>
                <button type="button" class="gr-btn-outline" style="flex:1; justify-content:center;" onclick="closeEditModal()">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
const gradeUpdateBase = "{{ url('admin/grades') }}";

function validateGrade(input, max) {
    if (parseFloat(input.value) > max) input.value = max;
    if (parseFloat(input.value) < 0) input.value = 0;
}

document.getElementById('classSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('sectionSelect');
    fetch('{{ url("/api/sections") }}/' + classId)
        .then(r => r.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
            data.forEach(s => {
                let sel = s.id == "{{ $selected_section }}" ? "selected" : "";
                sectionSelect.innerHTML += `<option value="${s.id}" ${sel}>${s.section_name || s.name_ar}</option>`;
            });
        });
});
if ("{{ $selected_class }}") {
    document.getElementById('classSelect').dispatchEvent(new Event('change'));
}

function openEditGrade(id, grade, maxGrade, notes) {
    document.getElementById('edit-grade-form').action = gradeUpdateBase + '/' + id;
    document.getElementById('edit-grade-val').value = grade;
    document.getElementById('edit-grade-val').max = maxGrade;
    document.getElementById('edit-max-grade-val').value = maxGrade;
    document.getElementById('edit-grade-notes').value = notes;
    document.getElementById('edit-grade-modal').classList.add('show');
}
function closeEditModal() {
    document.getElementById('edit-grade-modal').classList.remove('show');
}

function toggleSemester() {
    var val = document.getElementById('examTypeInput').value;
    var semGroup = document.getElementById('semesterGroup');
    semGroup.style.display = (val === 'all_semester_1' || val === 'all_both') ? 'none' : '';
}

document.querySelectorAll('.gr-pill').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.gr-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('examTypeInput').value = btn.dataset.val;
        toggleSemester();
    });
});

document.addEventListener('DOMContentLoaded', function() { toggleSemester(); });

function confirmDelete(id) {
    if (confirm('{{ __('Are you sure?') }}')) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = gradeUpdateBase + '/' + id;
        form.innerHTML = '@csrf @method("DELETE")';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

@endsection
