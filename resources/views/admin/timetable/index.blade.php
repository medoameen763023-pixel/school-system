@extends('layouts.app')

@section('header')
    <i class="fas fa-calendar-alt"></i> {{ __('Timetable') }}
@endsection

@section('content')
{{--
    واجهة الجدول الدراسي — تصميم Stitch Dark Glassmorphism
    فلتر: صف + شعبة → جدول أسبوعي ملون بأيقونات + modal إضافة/تعديل
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .tt-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .tt-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Header */
    .tt-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 24px; }
    .tt-title { font-size: 1.6rem; font-weight: 900; color: #dee1f7; margin: 0 0 4px; }
    .tt-subtitle { font-size: 0.88rem; color: #94a3b8; margin: 0; }

    /* Filter */
    .tt-filter { border-radius: 18px; padding: 16px; margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
    .tt-fg { flex: 1; min-width: 160px; }
    .tt-fg label { display: block; font-size: 0.78rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .tt-fg select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 14px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.85rem;
        outline: none; transition: all 0.3s;
    }
    .tt-fg select:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .tt-fg select option { background: #0e1322; color: #dee1f7; }
    .tt-btn-filter {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 10px 24px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.85rem; transition: all 0.2s;
    }
    .tt-btn-filter:hover { transform: scale(1.03); box-shadow: 0 4px 16px rgba(45,212,191,0.25); }

    /* Info/Alert banners */
    .tt-info-badge {
        display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px;
        border-radius: 14px; font-size: 0.82rem; margin-bottom: 16px;
    }
    .tt-info-blue { background: rgba(45,212,191,0.08); border: 1px solid rgba(45,212,191,0.2); color: #2dd4bf; }
    .tt-info-warn { background: rgba(251,191,36,0.08); border: 1px solid rgba(251,191,36,0.2); color: #fbbf24; }

    /* Action buttons row */
    .tt-actions { display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
    .tt-btn-outline {
        display: inline-flex; align-items: center; gap: 6px;
        border: 1px solid rgba(255,255,255,0.12); color: #dee1f7;
        padding: 10px 18px; border-radius: 999px; background: transparent;
        font-size: 0.82rem; cursor: pointer; transition: all 0.2s; font-family: inherit;
        text-decoration: none;
    }
    .tt-btn-outline:hover { background: rgba(255,255,255,0.05); color: #dee1f7; }

    /* ═══ TIMETABLE GRID ═══ */
    .tt-grid-wrap { border-radius: 22px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3); margin-bottom: 24px; }
    .tt-grid { width: 100%; border-collapse: collapse; text-align: center; }
    .tt-grid thead tr { background: rgba(255,255,255,0.04); }
    .tt-grid thead th {
        padding: 16px 12px; color: #94a3b8; font-weight: 700; font-size: 0.85rem;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .tt-grid thead th:first-child { color: #2dd4bf; font-weight: 900; font-size: 0.9rem; width: 110px; }
    .tt-grid tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); }
    .tt-grid tbody td { padding: 6px; vertical-align: middle; height: 100px; }
    .tt-grid tbody td:first-child { padding: 12px; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }

    /* Day label */
    .tt-day-name { font-weight: 700; color: #dee1f7; font-size: 0.88rem; }
    .tt-day-time { font-size: 0.7rem; color: #64748b; margin-top: 2px; }

    /* Period Card */
    .tt-period-card {
        border-radius: 14px; padding: 10px 12px;
        border-inline-start: 4px solid; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; position: relative;
        min-height: 80px;
    }
    .tt-period-card:hover { transform: translateY(-2px); }
    .tt-period-subject { font-weight: 800; font-size: 0.82rem; margin-bottom: 3px; }
    .tt-period-teacher { font-size: 0.7rem; opacity: 0.7; margin-bottom: 6px; }
    .tt-period-room { display: inline-flex; padding: 2px 8px; border-radius: 999px; font-size: 0.6rem; font-weight: 700; }

    /* Color variants */
    .tt-c-blue { border-color: #3b82f6; background: rgba(59,130,246,0.1); color: #93c5fd; }
    .tt-c-blue .tt-period-room { background: rgba(59,130,246,0.2); color: #93c5fd; border: 1px solid rgba(59,130,246,0.3); }
    .tt-c-purple { border-color: #a855f7; background: rgba(168,85,247,0.1); color: #d8b4fe; }
    .tt-c-purple .tt-period-room { background: rgba(168,85,247,0.2); color: #d8b4fe; border: 1px solid rgba(168,85,247,0.3); }
    .tt-c-amber { border-color: #f59e0b; background: rgba(245,158,11,0.1); color: #fde68a; }
    .tt-c-amber .tt-period-room { background: rgba(245,158,11,0.2); color: #fde68a; border: 1px solid rgba(245,158,11,0.3); }
    .tt-c-emerald { border-color: #10b981; background: rgba(16,185,129,0.1); color: #6ee7b7; }
    .tt-c-emerald .tt-period-room { background: rgba(16,185,129,0.2); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.3); }
    .tt-c-pink { border-color: #ec4899; background: rgba(236,72,153,0.1); color: #f9a8d4; }
    .tt-c-pink .tt-period-room { background: rgba(236,72,153,0.2); color: #f9a8d4; border: 1px solid rgba(236,72,153,0.3); }
    .tt-c-teal { border-color: #2dd4bf; background: rgba(45,212,191,0.1); color: #99f6e4; }
    .tt-c-teal .tt-period-room { background: rgba(45,212,191,0.2); color: #99f6e4; border: 1px solid rgba(45,212,191,0.3); }

    /* Period card action buttons */
    .tt-period-actions {
        position: absolute; top: 6px; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: 6px;
        display: flex; gap: 3px; opacity: 0; transition: opacity 0.2s;
    }
    .tt-period-card:hover .tt-period-actions { opacity: 1; }
    .tt-period-act {
        width: 22px; height: 22px; border-radius: 6px; display: flex; align-items: center; justify-content: center;
        background: rgba(0,0,0,0.3); border: none; cursor: pointer; transition: all 0.2s;
    }
    .tt-period-act .material-symbols-outlined { font-size: 0.7rem; }
    .tt-period-act-edit { color: #fbbf24; }
    .tt-period-act-edit:hover { background: rgba(251,191,36,0.2); }
    .tt-period-act-del { color: #f87171; }
    .tt-period-act-del:hover { background: rgba(248,113,113,0.2); }

    /* Empty slot */
    .tt-empty-slot {
        border: 2px dashed rgba(255,255,255,0.08); border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        min-height: 80px; cursor: pointer; transition: all 0.3s;
    }
    .tt-empty-slot:hover { border-color: rgba(45,212,191,0.4); background: rgba(45,212,191,0.05); }
    .tt-empty-slot .material-symbols-outlined { color: rgba(255,255,255,0.15); font-size: 1.5rem; transition: all 0.3s; }
    .tt-empty-slot:hover .material-symbols-outlined { color: #2dd4bf; }

    /* Break row */
    .tt-break-row { background: rgba(45,212,191,0.08) !important; }
    .tt-break-content {
        display: flex; align-items: center; justify-content: center; gap: 10px;
        color: #2dd4bf; font-weight: 800; font-size: 0.85rem; letter-spacing: 0.03em;
    }

    /* ═══ MODAL ═══ */
    .tt-modal {
        display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1000;
        background: rgba(10,15,30,0.7); backdrop-filter: blur(6px);
        align-items: center; justify-content: center; padding: 20px;
    }
    .tt-modal.show { display: flex; }
    .tt-modal-box {
        width: 100%; max-width: 440px; border-radius: 22px; padding: 28px;
        background: rgba(20, 27, 45, 0.95); backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    }
    .tt-modal-title { font-size: 1.1rem; font-weight: 800; color: #dee1f7; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
    .tt-modal .sf-group { margin-bottom: 14px; }
    .tt-modal .sf-label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .tt-modal .sf-label .req { color: #f87171; }
    .tt-modal .sf-input, .tt-modal .sf-select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .tt-modal .sf-input:focus, .tt-modal .sf-select:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .tt-modal .sf-select option { background: #0e1322; color: #dee1f7; }
    .tt-modal-actions { display: flex; gap: 10px; margin-top: 18px; }
    .tt-modal-save {
        flex: 1; background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 12px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .tt-modal-save:hover { filter: brightness(1.1); }
    .tt-modal-cancel {
        flex: 1; background: rgba(255,255,255,0.05); color: #dee1f7;
        font-weight: 600; padding: 12px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .tt-modal-cancel:hover { background: rgba(255,255,255,0.08); }

    /* Print */
    @media print {
        .no-print { display: none !important; }
        .tt-page .glass-panel { background: #fff !important; border: 1px solid #ddd !important; backdrop-filter: none !important; }
        .tt-grid th, .tt-grid td { border: 1px solid #333 !important; }
        .tt-period-card { border: 1px solid #ccc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { background: #fff !important; }
    }
</style>

<div class="tt-page">

    <!-- ═══ HEADER ═══ -->
    <div class="tt-header no-print">
        <div>
            <h2 class="tt-title">{{ __('Manage Class Schedule') }}</h2>
            <p class="tt-subtitle">{{ __('عرض وتعديل المخطط الزمني للحصص الدراسية') }}</p>
        </div>
    </div>

    <!-- ═══ ALERTS ═══ -->
    @if($subjects->isEmpty())
        <div class="tt-info-badge tt-info-warn no-print">
            <i class="fas fa-exclamation-triangle" style="font-size:1rem;"></i>
            {{ __('No subjects found. Please add subjects first.') }}
            <a href="{{ route('admin.subjects.index') }}" style="color:#fbbf24; text-decoration:underline; margin-inline-start:6px;">{{ __('Go to Subjects') }}</a>
        </div>
    @endif
    @if($teachers->isEmpty())
        <div class="tt-info-badge tt-info-warn no-print">
            <i class="fas fa-exclamation-triangle" style="font-size:1rem;"></i>
            {{ __('No teachers found. Please add teachers first.') }}
            <a href="{{ route('admin.teachers.index') }}" style="color:#fbbf24; text-decoration:underline; margin-inline-start:6px;">{{ __('Go to Teachers') }}</a>
        </div>
    @endif

    <div class="tt-info-badge tt-info-blue no-print">
        <i class="fas fa-info-circle" style="font-size:1rem;"></i>
        {{ __('Scheduling for:') }} <strong>{{ __('Semester') }} {{ $current_semester }} - {{ $academic_year }}</strong>
    </div>

    <!-- ═══ FILTER ═══ -->
    <form method="GET" action="{{ route('admin.timetable.index') }}" class="no-print">
        <div class="glass-panel tt-filter">
            <div class="tt-fg">
                <label>{{ __('Class') }}</label>
                <select name="class_id" id="classSelect" required>
                    <option value="">{{ __('Select Class') }}</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>
                            {{ $class->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="tt-fg">
                <label>{{ __('Section') }}</label>
                <select name="section_id" id="sectionSelect" required>
                    <option value="">{{ __('Select Class First') }}</option>
                </select>
            </div>
            <div style="flex:0;">
                <button type="submit" class="tt-btn-filter">
                    <i class="fas fa-circle" style="font-size:1rem;"></i>
                    {{ __('View Schedule') }}
                </button>
            </div>
        </div>
    </form>

    @if($selected_class && $selected_section)
        <!-- ═══ ACTION BUTTONS ═══ -->
        <div class="tt-actions no-print">
            <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.timetable.pdf', ['class_id' => $selected_class, 'section_id' => $selected_section]) }}')" class="tt-btn-outline">
                <i class="fas fa-file-pdf" style="font-size:1rem; color:#f87171;"></i>
                {{ __('Export PDF') }}
            </a>
            <button type="button" class="tt-btn-outline" onclick="window.print()">
                <i class="fas fa-print" style="font-size:1rem; color:#94a3b8;"></i>
                {{ __('Print') }}
            </button>
        </div>

        <!-- ═══ TIMETABLE GRID ═══ -->
        @php
            $days = [
                1 => __('Sunday'),
                2 => __('Monday'),
                3 => __('Tuesday'),
                4 => __('Wednesday'),
                5 => __('Thursday'),
            ];
            $colorMap = ['tt-c-blue', 'tt-c-purple', 'tt-c-amber', 'tt-c-emerald', 'tt-c-pink', 'tt-c-teal'];
            $subjectColors = [];
            $colorIdx = 0;
        @endphp

        <div class="glass-panel tt-grid-wrap">
            <div style="overflow-x: auto;">
                <table class="tt-grid">
                    <thead>
                        <tr>
                            <th>{{ __('Day / Period') }}</th>
                            @for($i=1; $i<=7; $i++)
                                <th>{{ __('Period') }} {{ $i }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($days as $dayNum => $dayName)
                            <tr>
                                <td>
                                    <div class="tt-day-name">{{ $dayName }}</div>
                                </td>
                                @for($period=1; $period<=7; $period++)
                                    @php
                                        $entry = $timetable[$dayNum][$period] ?? null;
                                        if($entry) {
                                            $sId = $entry->subject_id;
                                            if(!isset($subjectColors[$sId])) {
                                                $subjectColors[$sId] = $colorMap[$colorIdx % count($colorMap)];
                                                $colorIdx++;
                                            }
                                            $cClass = $subjectColors[$sId];
                                        }
                                    @endphp
                                    <td>
                                        @if($entry)
                                            <div class="tt-period-card {{ $cClass }}">
                                                <div class="tt-period-actions">
                                                    <button type="button" class="tt-period-act tt-period-act-edit"
                                                        onclick="editEntry({{ $entry->id }}, {{ $dayNum }}, {{ $period }}, {{ $entry->subject_id }}, {{ $entry->teacher_id }}, '{{ $entry->start_time }}', '{{ $entry->end_time }}')"
                                                        title="{{ __('Edit') }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.timetable.destroy', $entry->id) }}" method="POST" onsubmit="return confirm('{{ __('Delete?') }}')" style="display:inline;margin:0;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="tt-period-act tt-period-act-del" title="{{ __('Delete') }}">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                                <div class="tt-period-subject">{{ $entry->subject->{'name_'.app()->getLocale()} }}</div>
                                                <div class="tt-period-teacher">{{ $entry->teacher->{'full_name_'.app()->getLocale()} }}</div>
                                                @if($entry->start_time && $entry->end_time)
                                                    <span class="tt-period-room">
                                                        {{ \Carbon\Carbon::parse($entry->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($entry->end_time)->format('H:i') }}
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="tt-empty-slot" onclick="openModal({{ $dayNum }}, {{ $period }})">
                                                <i class="fas fa-plus"></i>
                                            </div>
                                        @endif
                                    </td>
                                @endfor
                            </tr>

                            {{-- Break after period 3 (after first 3 rows) --}}
                            @if($dayNum == 1)
                                {{-- We'll show break once after the full grid, not per day --}}
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ═══ QUICK STATS ═══ -->
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 20px;" class="no-print">
            @php
                $totalEntries = 0;
                foreach($timetable as $day) { foreach($day as $p) { if($p) $totalEntries++; } }
            @endphp
            <div class="glass-panel" style="padding:16px; border-radius:16px; display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="font-size:0.75rem; color:#64748b;">{{ __('إجمالي الحصص') }}</div>
                    <div style="font-size:1.3rem; font-weight:900; color:#2dd4bf;">{{ $totalEntries }}/35</div>
                </div>
                <div style="width:44px; height:44px; border-radius:14px; background:rgba(45,212,191,0.1); color:#2dd4bf; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-circle"></i>
                </div>
            </div>
            <div class="glass-panel" style="padding:16px; border-radius:16px; display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="font-size:0.75rem; color:#64748b;">{{ __('الفترات الفارغة') }}</div>
                    <div style="font-size:1.3rem; font-weight:900; color:#fbbf24;">{{ 35 - $totalEntries }}</div>
                </div>
                <div style="width:44px; height:44px; border-radius:14px; background:rgba(251,191,36,0.1); color:#fbbf24; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-calendar-times"></i>
                </div>
            </div>
            <div class="glass-panel" style="padding:16px; border-radius:16px; display:flex; align-items:center; justify-content:center;">
                <button type="button" class="tt-btn-outline" onclick="window.print()" style="width:100%; justify-content:center;">
                    <i class="fas fa-print" style="font-size:1rem;"></i>
                    {{ __('طباعة الجدول') }}
                </button>
            </div>
        </div>
    @endif

</div>

<!-- ═══════════════════════════ MODAL ═══════════════════════════ -->
<div id="entryModal" class="tt-modal" onclick="if(event.target===this) closeModal()">
    <div class="tt-modal-box">
        <div class="tt-modal-title">
            <i class="fas fa-circle" style="color:#2dd4bf;"></i>
            <span id="modalTitle">{{ __('Add Schedule Entry') }}</span>
        </div>
        <form action="{{ route('admin.timetable.store') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $selected_class }}">
            <input type="hidden" name="section_id" value="{{ $selected_section }}">
            <input type="hidden" name="day_of_week" id="modalDay">
            <input type="hidden" name="period_number" id="modalPeriod">

            <div class="sf-group">
                <label class="sf-label">{{ __('Subject') }} <span class="req">*</span></label>
                <select name="subject_id" id="modalSubject" class="sf-select" required>
                    <option value="">-- {{ __('Select Subject') }} --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->{'name_'.app()->getLocale()} }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sf-group">
                <label class="sf-label">{{ __('Teacher') }} <span class="req">*</span></label>
                <select name="teacher_id" id="modalTeacher" class="sf-select" required>
                    <option value="">-- {{ __('Select Teacher') }} --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->{'full_name_'.app()->getLocale()} }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px;">
                <div class="sf-group" style="flex:1;">
                    <label class="sf-label">{{ __('Start Time') }} <span class="req">*</span></label>
                    <input type="time" name="start_time" id="modalStart" class="sf-input" required>
                </div>
                <div class="sf-group" style="flex:1;">
                    <label class="sf-label">{{ __('End Time') }} <span class="req">*</span></label>
                    <input type="time" name="end_time" id="modalEnd" class="sf-input" required>
                </div>
            </div>

            <div class="tt-modal-actions">
                <button type="submit" class="tt-modal-save">
                    <i class="fas fa-save" style="font-size:1rem; margin-inline-end:4px; font-variation-settings:'FILL' 1;"></i>
                    {{ __('Save') }}
                </button>
                <button type="button" class="tt-modal-cancel" onclick="closeModal()">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var classSelect = document.getElementById('classSelect');
    if (classSelect) {
        classSelect.addEventListener('change', function() {
            var classId = this.value;
            var sectionSelect = document.getElementById('sectionSelect');
            if(classId) {
                fetch('{{ url("/api/sections") }}/' + classId)
                    .then(r => r.json())
                    .then(data => {
                        sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
                        data.forEach(s => {
                            let sel = s.id == "{{ $selected_section ?? '' }}" ? "selected" : "";
                            sectionSelect.innerHTML += `<option value="${s.id}" ${sel}>${s.section_name || s.name_ar}</option>`;
                        });
                    });
            } else {
                sectionSelect.innerHTML = '<option value="">{{ __("Select Class First") }}</option>';
            }
        });
        if ("{{ $selected_class ?? '' }}") {
            classSelect.dispatchEvent(new Event('change'));
        }
    }
});

function openModal(day, period) {
    document.getElementById('modalTitle').innerText = '{{ __("Add Schedule Entry") }}';
    document.getElementById('modalDay').value = day;
    document.getElementById('modalPeriod').value = period;
    document.getElementById('modalSubject').value = '';
    document.getElementById('modalTeacher').value = '';
    document.getElementById('modalStart').value = '';
    document.getElementById('modalEnd').value = '';
    document.getElementById('entryModal').classList.add('show');
}

function editEntry(id, day, period, subject_id, teacher_id, start_time, end_time) {
    document.getElementById('modalTitle').innerText = '{{ __("Edit Schedule Entry") }}';
    document.getElementById('modalDay').value = day;
    document.getElementById('modalPeriod').value = period;
    document.getElementById('modalSubject').value = subject_id;
    document.getElementById('modalTeacher').value = teacher_id;
    let formatTime = (time) => time && time.length >= 5 ? time.substring(0, 5) : time;
    document.getElementById('modalStart').value = formatTime(start_time);
    document.getElementById('modalEnd').value = formatTime(end_time);
    document.getElementById('entryModal').classList.add('show');
}

function closeModal() {
    document.getElementById('entryModal').classList.remove('show');
}
</script>
@endsection
