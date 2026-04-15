@extends('layouts.app')

@section('header')
    <i class="fas fa-calendar-check"></i> {{ __('Attendance') }}
@endsection

@section('content')
{{--
    واجهة الحضور — تصميم Stitch Dark Glassmorphism
    فلتر: صف + شعبة + تاريخ → جدول طلاب + حالة (حاضر/غائب/متأخر/معذور) + ملاحظات
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .att-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .att-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Page Header */
    .att-header { text-align: center; margin-bottom: 28px; }
    .att-header h1 { font-size: 1.7rem; font-weight: 900; color: #dee1f7; margin: 0; }
    .att-header p { font-size: 0.95rem; color: #94a3b8; margin-top: 4px; }

    /* Date Picker Bar */
    .att-date-bar {
        max-width: 420px; margin: 0 auto 28px; border-radius: 16px; padding: 16px 24px;
        display: flex; align-items: center; justify-content: space-between;
        border: 1px solid rgba(45,212,191,0.2) !important;
    }
    .att-date-nav {
        width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.05);
        border: none; color: #2dd4bf; cursor: pointer; display: flex; align-items: center;
        justify-content: center; transition: all 0.2s;
    }
    .att-date-nav:hover { background: rgba(45,212,191,0.15); }
    .att-date-label { font-size: 0.7rem; color: #2dd4bf; font-weight: 700; }
    .att-date-value { font-size: 1.1rem; font-weight: 700; color: #dee1f7; }

    /* Filter Bar */
    .att-filter { border-radius: 18px; padding: 18px; margin-bottom: 24px; }
    .att-filter-grid { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
    .att-fg { flex: 1; min-width: 160px; }
    .att-fg label { display: block; font-size: 0.78rem; font-weight: 600; color: #94a3b8; margin-bottom: 4px; }
    .att-fg select, .att-fg input[type="date"] {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.85rem;
        outline: none; transition: all 0.3s;
    }
    .att-fg select:focus, .att-fg input:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .att-fg select option { background: #0e1322; color: #dee1f7; }
    .att-btn-filter {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 10px 24px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.85rem;
        transition: all 0.2s; min-width: 100px;
    }
    .att-btn-filter:hover { transform: scale(1.03); box-shadow: 0 4px 16px rgba(45,212,191,0.25); }

    /* Quick Actions */
    .att-quick { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
    .att-quick-btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px;
        border-radius: 999px; font-size: 0.82rem; font-weight: 700;
        cursor: pointer; transition: all 0.2s; font-family: inherit; border: none;
    }
    .att-quick-present { background: rgba(45,212,191,0.1); color: #2dd4bf; border: 1px solid rgba(45,212,191,0.3); }
    .att-quick-present:hover { background: rgba(45,212,191,0.2); }
    .att-quick-absent { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
    .att-quick-absent:hover { background: rgba(239,68,68,0.2); }

    /* Table */
    .att-table-wrap { border-radius: 18px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3); margin-bottom: 24px; }
    .att-table { width: 100%; border-collapse: collapse; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .att-table thead tr { background: rgba(255,255,255,0.04); }
    .att-table thead th { padding: 16px 20px; color: #94a3b8; font-weight: 700; font-size: 0.82rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
    .att-table tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    .att-table tbody tr:hover { background: rgba(255,255,255,0.04); }
    .att-table tbody td { padding: 14px 20px; color: #dee1f7; font-size: 0.88rem; vertical-align: middle; }

    /* Avatar */
    .att-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.72rem; flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.08);
    }
    .att-av-1 { background: rgba(45,212,191,0.15); color: #2dd4bf; }
    .att-av-2 { background: rgba(251,191,36,0.15); color: #fbbf24; }
    .att-av-3 { background: rgba(99,102,241,0.15); color: #818cf8; }
    .att-av-4 { background: rgba(244,63,94,0.15); color: #fb7185; }
    .att-av-5 { background: rgba(139,92,246,0.15); color: #a78bfa; }

    /* Status Buttons */
    .att-status-group { display: flex; align-items: center; gap: 6px; }
    .att-status-btn {
        width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.03);
        color: #64748b; cursor: pointer; transition: all 0.2s; position: relative;
    }
    .att-status-btn .material-symbols-outlined { font-size: 1.1rem; }
    .att-status-btn input { position: absolute; opacity: 0; width: 100%; height: 100%; cursor: pointer; }

    .att-status-btn.s-present { border-color: rgba(45,212,191,0.4); }
    .att-status-btn.s-present.active { background: #2dd4bf; color: #003731; border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.3); }
    .att-status-btn.s-absent.active { background: rgba(239,68,68,0.3); color: #f87171; border-color: #f87171; box-shadow: 0 0 12px rgba(248,113,113,0.2); }
    .att-status-btn.s-late.active { background: rgba(251,191,36,0.3); color: #fbbf24; border-color: #fbbf24; box-shadow: 0 0 12px rgba(251,191,36,0.2); }
    .att-status-btn.s-excused.active { background: rgba(59,130,246,0.3); color: #60a5fa; border-color: #60a5fa; box-shadow: 0 0 12px rgba(96,165,250,0.2); }

    /* Notes Input */
    .att-note-input {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 10px;
        padding: 8px 12px; color: #dee1f7; font-family: inherit; font-size: 0.78rem;
        outline: none; transition: all 0.3s;
    }
    .att-note-input::placeholder { color: #475569; }
    .att-note-input:focus { border-color: #2dd4bf; box-shadow: 0 0 8px rgba(45,212,191,0.1); }

    /* Sticky Footer */
    .att-footer {
        position: sticky; bottom: 0; z-index: 30;
        background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px);
        border-top: 1px solid rgba(255,255,255,0.08);
        border-radius: 18px 18px 0 0; padding: 16px 24px;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
    }
    .att-summary { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
    .att-summary-item { text-align: center; }
    .att-summary-label { font-size: 0.65rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em; }
    .att-summary-value { font-size: 1.25rem; font-weight: 900; color: #dee1f7; }
    .att-sep { width: 1px; height: 32px; background: rgba(255,255,255,0.1); }
    .att-btn-save {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, #2dd4bf, #10b981); color: #003731;
        font-weight: 800; padding: 14px 32px; border-radius: 999px; border: none;
        box-shadow: 0 8px 24px rgba(45,212,191,0.3);
        cursor: pointer; font-family: inherit; font-size: 0.9rem; transition: all 0.2s;
    }
    .att-btn-save:hover { transform: scale(1.03); }
    .att-btn-save:active { transform: scale(0.97); }

    /* Empty / Warning */
    .att-alert { border-radius: 14px; padding: 16px 20px; margin-top: 20px; display: flex; align-items: center; gap: 10px; }
    .att-alert-warn { background: rgba(251,191,36,0.1); border: 1px solid rgba(251,191,36,0.3); color: #fbbf24; }
</style>

<div class="att-page">

    <!-- ═══ HEADER ═══ -->
    <div class="att-header">
        <h1>{{ __('Manage Attendance') }}</h1>
        <p>{{ __('تسجيل الحضور اليومي للطلاب') }}</p>
    </div>

    <!-- ═══ DATE BAR ═══ -->
    <div class="glass-panel att-date-bar">
        <button class="att-date-nav" onclick="shiftDate(1)">
            <i class="fas fa-circle"></i>
        </button>
        <div style="text-align:center;">
            <p class="att-date-label">{{ __('التاريخ المحدد') }}</p>
            <p class="att-date-value" id="dateDisplay">{{ \Carbon\Carbon::parse($date)->translatedFormat('l، j F Y') }}</p>
        </div>
        <button class="att-date-nav" onclick="shiftDate(-1)">
            <i class="fas fa-circle"></i>
        </button>
    </div>

    <!-- ═══ FILTER BAR ═══ -->
    <form method="GET" action="{{ route('admin.attendance.index') }}" id="filterForm">
        <div class="glass-panel att-filter">
            <div class="att-filter-grid">
                <div class="att-fg">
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
                <div class="att-fg">
                    <label>{{ __('Section') }}</label>
                    <select name="section_id" id="sectionSelect" required>
                        <option value="">{{ __('Select Class First') }}</option>
                    </select>
                </div>
                <div class="att-fg">
                    <label>{{ __('Date') }}</label>
                    <input type="date" name="date" id="dateInput" value="{{ $date }}" required>
                </div>
                <div style="flex:0;">
                    <button type="submit" class="att-btn-filter">
                        <i class="fas fa-circle" style="font-size:1rem;"></i>
                        {{ __('Filter') }}
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if(count($students) > 0)
        <!-- ═══ QUICK ACTIONS ═══ -->
        <div class="att-quick">
            <button type="button" class="att-quick-btn att-quick-present" onclick="setAll('present')">
                <i class="fas fa-circle" style="font-size:0.9rem;"></i>
                {{ __('الكل حاضر') }}
            </button>
            <button type="button" class="att-quick-btn att-quick-absent" onclick="setAll('absent')">
                <i class="fas fa-times" style="font-size:0.9rem;"></i>
                {{ __('الكل غائب') }}
            </button>
        </div>

        <!-- ═══ ATTENDANCE TABLE ═══ -->
        <form action="{{ route('admin.attendance.store') }}" method="POST" id="attendanceForm">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="glass-panel att-table-wrap">
                <div style="overflow-x:auto;">
                    <table class="att-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Student Name') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Notes') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    $attendance = \App\Models\Attendance::where('attendable_type', \App\Models\Student::class)->where('attendable_id', $student->id)->where('date', $date)->first();
                                    $status = $attendance ? $attendance->status : 'present';
                                @endphp
                            <tr>
                                <td style="color:#94a3b8; font-weight:600;">{{ $loop->iteration }}</td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div class="att-avatar att-av-{{ ($loop->index % 5) + 1 }}">
                                            {{ mb_substr($student->{'full_name_'.app()->getLocale()} ?? '?', 0, 2) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:700;">{{ $student->{'full_name_'.app()->getLocale()} }}</div>
                                            <div style="font-size:0.68rem; color:#64748b; font-family:'Inter',monospace; letter-spacing:0.05em;">ID: #{{ $student->student_id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="att-status-group" data-student="{{ $student->id }}">
                                        <label class="att-status-btn s-present {{ $status == 'present' ? 'active' : '' }}" title="{{ __('Present') }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="present" {{ $status == 'present' ? 'checked' : '' }}>
                                            <i class="fas fa-check"></i>
                                        </label>
                                        <label class="att-status-btn s-absent {{ $status == 'absent' ? 'active' : '' }}" title="{{ __('Absent') }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="absent" {{ $status == 'absent' ? 'checked' : '' }}>
                                            <i class="fas fa-times"></i>
                                        </label>
                                        <label class="att-status-btn s-late {{ $status == 'late' ? 'active' : '' }}" title="{{ __('Late') }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="late" {{ $status == 'late' ? 'checked' : '' }}>
                                            <i class="fas fa-circle"></i>
                                        </label>
                                        <label class="att-status-btn s-excused {{ $status == 'excused' ? 'active' : '' }}" title="{{ __('Excused') }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="excused" {{ $status == 'excused' ? 'checked' : '' }}>
                                            <i class="fas fa-circle"></i>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="att-note-input" placeholder="{{ __('إضافة ملاحظة...') }}" name="notes[{{ $student->id }}]" value="{{ $attendance->notes ?? '' }}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ═══ STICKY FOOTER ═══ -->
            <div class="att-footer">
                <div class="att-summary">
                    <div class="att-summary-item">
                        <div class="att-summary-label" style="color:#94a3b8;">{{ __('الإجمالي') }}</div>
                        <div class="att-summary-value" id="totalCount">{{ count($students) }}</div>
                    </div>
                    <div class="att-sep"></div>
                    <div class="att-summary-item">
                        <div class="att-summary-label" style="color:#2dd4bf;">{{ __('الحاضرون') }}</div>
                        <div class="att-summary-value" style="color:#2dd4bf;" id="presentCount">0</div>
                    </div>
                    <div class="att-summary-item">
                        <div class="att-summary-label" style="color:#f87171;">{{ __('الغائبون') }}</div>
                        <div class="att-summary-value" style="color:#f87171;" id="absentCount">0</div>
                    </div>
                    <div class="att-summary-item">
                        <div class="att-summary-label" style="color:#fbbf24;">{{ __('المتأخرون') }}</div>
                        <div class="att-summary-value" style="color:#fbbf24;" id="lateCount">0</div>
                    </div>
                </div>
                <button type="submit" class="att-btn-save">
                    <i class="fas fa-save" style="font-size:1.1rem; font-variation-settings:'FILL' 1;"></i>
                    {{ __('Save Attendance') }}
                </button>
            </div>
        </form>

    @elseif($selected_class && $selected_section)
        <div class="att-alert att-alert-warn">
            <i class="fas fa-exclamation-triangle"></i>
            {{ __('No students found in this section.') }}
        </div>
    @endif

</div>

<script>
// Section loader
document.getElementById('classSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('sectionSelect');
    fetch('{{ url("/api/sections") }}/' + classId)
        .then(response => response.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
            data.forEach(section => {
                let selected = section.id == "{{ $selected_section }}" ? "selected" : "";
                sectionSelect.innerHTML += `<option value="${section.id}" ${selected}>${section.section_name ?? section.name_ar ?? ''}</option>`;
            });
        });
});
if("{{ $selected_class }}") {
    document.getElementById('classSelect').dispatchEvent(new Event('change'));
}

// Status button toggling
document.querySelectorAll('.att-status-btn input[type="radio"]').forEach(r => {
    r.addEventListener('change', function() {
        const group = this.closest('.att-status-group');
        group.querySelectorAll('.att-status-btn').forEach(b => b.classList.remove('active'));
        this.closest('.att-status-btn').classList.add('active');
        updateCounts();
    });
});

// Quick set all
function setAll(val) {
    document.querySelectorAll(`input[type="radio"][value="${val}"]`).forEach(r => {
        r.checked = true;
        r.dispatchEvent(new Event('change'));
    });
}

// Live counts
function updateCounts() {
    const present = document.querySelectorAll('input[value="present"]:checked').length;
    const absent = document.querySelectorAll('input[value="absent"]:checked').length;
    const late = document.querySelectorAll('input[value="late"]:checked').length;
    document.getElementById('presentCount').textContent = present;
    document.getElementById('absentCount').textContent = absent;
    document.getElementById('lateCount').textContent = late;
}
updateCounts();

// Date shift
function shiftDate(days) {
    const dateInput = document.getElementById('dateInput');
    const d = new Date(dateInput.value);
    d.setDate(d.getDate() + days);
    dateInput.value = d.toISOString().split('T')[0];
    document.getElementById('filterForm').submit();
}
</script>
@endsection
