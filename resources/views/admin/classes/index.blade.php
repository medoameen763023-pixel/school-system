@extends('layouts.app')

@section('header')
    <i class="fas fa-layer-group"></i> {{ __('Classes') }} & {{ __('Sections') }}
@endsection

@section('content')
{{--
    واجهة إدارة الفصول والشعب — تصميم Stitch Dark Glassmorphism
    بطاقات فصول + عرض شعب + modals (إضافة/تعديل صف + إضافة/تعديل شعبة)
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .cls-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .cls-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Header */
    .cls-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 28px; }
    .cls-title { font-size: 1.6rem; font-weight: 900; color: #dee1f7; margin: 0 0 4px; }
    .cls-subtitle { font-size: 0.9rem; color: #94a3b8; margin: 0; }
    .cls-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 12px 24px; border-radius: 999px; border: none;
        box-shadow: 0 4px 16px rgba(45,212,191,0.2);
        transition: all 0.2s; cursor: pointer; font-family: inherit; font-size: 0.88rem;
    }
    .cls-btn-primary:hover { transform: scale(1.03); box-shadow: 0 8px 24px rgba(45,212,191,0.3); }

    /* Stats */
    .cls-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 28px; }
    .cls-stat { padding: 20px; border-radius: 18px; display: flex; align-items: center; gap: 16px; }
    .cls-stat-icon { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .cls-stat-label { font-size: 0.82rem; color: #94a3b8; }
    .cls-stat-value { font-size: 1.5rem; font-weight: 900; color: #dee1f7; }

    /* Table */
    .cls-table-wrap { border-radius: 18px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
    .cls-table { width: 100%; border-collapse: collapse; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .cls-table thead tr { background: rgba(255,255,255,0.04); }
    .cls-table thead th { padding: 14px 18px; color: #94a3b8; font-weight: 700; font-size: 0.82rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
    .cls-table tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    .cls-table tbody tr:hover { background: rgba(255,255,255,0.04); }
    .cls-table tbody td { padding: 14px 18px; color: #dee1f7; font-size: 0.88rem; vertical-align: middle; }

    /* Stage Badge */
    .cls-badge { display: inline-flex; padding: 4px 14px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; }
    .cls-badge-elem { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
    .cls-badge-mid { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
    .cls-badge-high { background: rgba(99,102,241,0.15); color: #818cf8; border: 1px solid rgba(99,102,241,0.3); }
    .cls-badge-other { background: rgba(148,163,184,0.15); color: #94a3b8; border: 1px solid rgba(148,163,184,0.3); }

    /* Section Tags */
    .cls-section-tags { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    .cls-section-tag {
        display: inline-flex; align-items: center; border-radius: 8px; overflow: hidden;
        font-size: 0.78rem; border: 1px solid rgba(45,212,191,0.2);
    }
    .cls-section-name { background: rgba(45,212,191,0.15); color: #2dd4bf; padding: 4px 10px; font-weight: 600; }
    .cls-section-edit {
        background: rgba(45,212,191,0.08); color: #2dd4bf; padding: 4px 6px; border: none;
        cursor: pointer; transition: background 0.2s; font-size: 0.7rem;
    }
    .cls-section-edit:hover { background: rgba(45,212,191,0.2); }
    .cls-section-del {
        background: rgba(239,68,68,0.1); color: #f87171; padding: 4px 8px; border: none;
        cursor: pointer; transition: background 0.2s; font-size: 0.7rem; font-weight: 700;
    }
    .cls-section-del:hover { background: rgba(239,68,68,0.2); }
    .cls-add-section {
        display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px;
        border-radius: 8px; border: 1px dashed rgba(255,255,255,0.15);
        background: transparent; color: #94a3b8; font-size: 0.75rem; cursor: pointer;
        transition: all 0.2s; font-family: inherit;
    }
    .cls-add-section:hover { border-color: #2dd4bf; color: #2dd4bf; }

    /* Action buttons */
    .cls-act-wrap { display: flex; align-items: center; gap: 6px; }
    .cls-act-btn {
        width: 32px; height: 32px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        background: transparent; border: none; color: #94a3b8; cursor: pointer; transition: all 0.2s;
    }
    .cls-act-btn .material-symbols-outlined { font-size: 1rem; }
    .cls-act-edit:hover { color: #fbbf24; background: rgba(251,191,36,0.1); }
    .cls-act-delete:hover { color: #f87171; background: rgba(248,113,113,0.1); }

    /* ═══ MODAL ═══ */
    .cls-modal {
        display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1000;
        background: rgba(10,15,30,0.7); backdrop-filter: blur(6px);
        align-items: center; justify-content: center; padding: 20px;
    }
    .cls-modal.show { display: flex; }
    .cls-modal-box {
        width: 100%; max-width: 480px; border-radius: 22px; padding: 28px;
        background: rgba(20, 27, 45, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12);
        box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        position: relative;
    }
    .cls-modal-title { font-size: 1.2rem; font-weight: 800; color: #dee1f7; margin-bottom: 20px; }
    .cls-modal-close {
        position: absolute; top: 18px; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: 18px;
        background: transparent; border: none; color: #94a3b8; cursor: pointer; transition: color 0.2s;
    }
    .cls-modal-close:hover { color: #dee1f7; }
    .cls-modal .sf-group { margin-bottom: 16px; }
    .cls-modal .sf-label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .cls-modal .sf-label .req { color: #f87171; }
    .cls-modal .sf-input, .cls-modal .sf-select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .cls-modal .sf-input:focus, .cls-modal .sf-select:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .cls-modal .sf-select option { background: #0e1322; color: #dee1f7; }
    .cls-modal-actions { display: flex; gap: 10px; margin-top: 20px; }
    .cls-modal-save {
        flex: 1; background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 12px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .cls-modal-save:hover { filter: brightness(1.1); }
    .cls-modal-cancel {
        flex: 1; background: rgba(255,255,255,0.05); color: #dee1f7;
        font-weight: 600; padding: 12px; border-radius: 999px; border: none;
        cursor: pointer; font-family: inherit; font-size: 0.88rem; transition: all 0.2s;
    }
    .cls-modal-cancel:hover { background: rgba(255,255,255,0.08); }
</style>

<div class="cls-page">

    <!-- ═══ HEADER ═══ -->
    <div class="cls-header">
        <div>
            <h2 class="cls-title">{{ __('Manage Classes') }}</h2>
            <p class="cls-subtitle">{{ __('تعديل وإضافة وتنظيم الفصول الدراسية للعام الحالي') }}</p>
        </div>
        <button type="button" class="cls-btn-primary" onclick="document.getElementById('addClassModal').classList.add('show')">
            <i class="fas fa-plus" style="font-size:1.1rem;"></i>
            {{ __('Add Class') }}
        </button>
    </div>

    <!-- ═══ STATS ═══ -->
    <div class="cls-stats">
        <div class="glass-panel cls-stat">
            <div class="cls-stat-icon" style="background:rgba(45,212,191,0.15); color:#2dd4bf;">
                <i class="fas fa-circle" style="font-size:1.5rem;"></i>
            </div>
            <div>
                <p class="cls-stat-label">{{ __('Total Classes') }}</p>
                <div class="cls-stat-value">{{ $classes->count() }}</div>
            </div>
        </div>
        <div class="glass-panel cls-stat">
            <div class="cls-stat-icon" style="background:rgba(251,191,36,0.15); color:#fbbf24;">
                <i class="fas fa-users" style="font-size:1.5rem;"></i>
            </div>
            <div>
                <p class="cls-stat-label">{{ __('Total Students') }}</p>
                <div class="cls-stat-value">{{ $classes->sum('students_count') }}</div>
            </div>
        </div>
        <div class="glass-panel cls-stat">
            <div class="cls-stat-icon" style="background:rgba(139,92,246,0.15); color:#a78bfa;">
                <i class="fas fa-circle" style="font-size:1.5rem;"></i>
            </div>
            <div>
                <p class="cls-stat-label">{{ __('Total Sections') }}</p>
                <div class="cls-stat-value">{{ $classes->sum(fn($c) => $c->sections->count()) }}</div>
            </div>
        </div>
    </div>

    <!-- ═══ TABLE ═══ -->
    <div class="glass-panel cls-table-wrap">
        <div style="overflow-x: auto;">
            <table class="cls-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Class Name') }}</th>
                        <th>{{ __('Stage') }}</th>
                        <th>{{ __('Grade Level') }}</th>
                        <th>{{ __('Sections') }}</th>
                        <th>{{ __('Students') }}</th>
                        <th style="text-align:center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $class)
                    <tr>
                        <td style="color:#94a3b8; font-weight:600;">{{ $loop->iteration }}</td>
                        <td style="font-weight:700;">{{ $class->{'name_'.app()->getLocale()} }}</td>
                        <td>
                            @if($class->level == 'elementary')
                                <span class="cls-badge cls-badge-elem">{{ __('ابتدائي') }}</span>
                            @elseif($class->level == 'middle')
                                <span class="cls-badge cls-badge-mid">{{ __('إعدادي') }}</span>
                            @elseif($class->level == 'high')
                                <span class="cls-badge cls-badge-high">{{ __('ثانوي') }}</span>
                            @else
                                <span class="cls-badge cls-badge-other">{{ $class->level }}</span>
                            @endif
                        </td>
                        <td>{{ $class->grade_level }}</td>
                        <td>
                            <div class="cls-section-tags">
                                @foreach($class->sections as $section)
                                    <div class="cls-section-tag">
                                        <span class="cls-section-name" title="{{ __('مربي الفصل:') }} {{ $section->classTeacher ? $section->classTeacher->{'full_name_'.app()->getLocale()} : __('غير محدد') }}">
                                            {{ $section->section_name }}
                                            @if($section->classTeacher)
                                                <i class="fas fa-circle" style="font-size:0.7rem; margin-inline-start:2px;"></i>
                                            @endif
                                        </span>
                                        <button type="button" class="cls-section-edit"
                                            data-id="{{ $section->id }}"
                                            data-name="{{ $section->section_name }}"
                                            data-capacity="{{ $section->capacity }}"
                                            data-teacher-id="{{ $section->class_teacher_id }}"
                                            onclick="editSection(this)">
                                            <i class="fas fa-edit" style="font-size:0.7rem;"></i>
                                        </button>
                                        <form action="{{ route('admin.sections.destroy', $section->id) }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذه الشعبة؟') }}')" style="display:flex; margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cls-section-del">✕</button>
                                        </form>
                                    </div>
                                @endforeach
                                <button class="cls-add-section"
                                    data-id="{{ $class->id }}"
                                    data-name="{{ $class->{'name_'.app()->getLocale()} }}"
                                    onclick="openSectionModal(this)">
                                    <i class="fas fa-plus" style="font-size:0.75rem;"></i>
                                    {{ __('إضافة') }}
                                </button>
                            </div>
                        </td>
                        <td style="font-weight:700;">{{ $class->students_count }}</td>
                        <td>
                            <div class="cls-act-wrap" style="justify-content:center;">
                                <button type="button" class="cls-act-btn cls-act-edit" title="{{ __('Edit') }}"
                                    data-id="{{ $class->id }}"
                                    data-name-ar="{{ $class->name_ar }}"
                                    data-name-en="{{ $class->name_en }}"
                                    data-grade-level="{{ $class->grade_level }}"
                                    data-level="{{ $class->level }}"
                                    onclick="editClass(this)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cls-act-btn cls-act-delete" title="{{ __('Delete') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px;">
                            <i class="fas fa-circle" style="font-size:2.5rem; color:#64748b;"></i>
                            <p style="color:#94a3b8; margin-top:8px;">{{ __('No classes found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ═══════════════════════════ MODALS ═══════════════════════════ -->

<!-- Add Class Modal -->
<div id="addClassModal" class="cls-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="cls-modal-box">
        <button class="cls-modal-close" onclick="document.getElementById('addClassModal').classList.remove('show')">
            <i class="fas fa-times"></i>
        </button>
        <div class="cls-modal-title">{{ __('Add New Class') }}</div>
        <form action="{{ route('admin.classes.store') }}" method="POST">
            @csrf
            <div class="sf-group">
                <label class="sf-label">{{ __('Name (Arabic)') }} <span class="req">*</span></label>
                <input type="text" name="name_ar" class="sf-input" required placeholder="{{ __('Name (Arabic)') }}">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Name (English)') }} <span class="req">*</span></label>
                <input type="text" name="name_en" class="sf-input" required placeholder="{{ __('Name (English)') }}">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Stage') }} <span class="req">*</span></label>
                <select name="level" class="sf-select" required>
                    <option value="elementary">{{ __('ابتدائي') }}</option>
                    <option value="middle">{{ __('إعدادي') }}</option>
                    <option value="high">{{ __('ثانوي') }}</option>
                </select>
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Grade Level') }} <span class="req">*</span></label>
                <input type="number" name="grade_level" class="sf-input" required min="1" placeholder="1">
            </div>
            <div class="cls-modal-actions">
                <button type="submit" class="cls-modal-save"><i class="fas fa-save" style="font-size:1rem; margin-inline-end:4px; font-variation-settings:'FILL' 1;"></i> {{ __('Save') }}</button>
                <button type="button" class="cls-modal-cancel" onclick="document.getElementById('addClassModal').classList.remove('show')">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Section Modal -->
<div id="addSectionModal" class="cls-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="cls-modal-box">
        <button class="cls-modal-close" onclick="document.getElementById('addSectionModal').classList.remove('show')">
            <i class="fas fa-times"></i>
        </button>
        <div class="cls-modal-title">{{ __('Add Section to') }} <span id="sectionClassName" style="color:#2dd4bf;"></span></div>
        <form action="{{ route('admin.sections.store') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" id="sectionClassId">
            <div class="sf-group">
                <label class="sf-label">{{ __('Section Name') }} (A, B, C...) <span class="req">*</span></label>
                <input type="text" name="section_name" class="sf-input" required maxlength="10" placeholder="A">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Capacity') }}</label>
                <input type="number" name="capacity" class="sf-input" value="30" min="1">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('مربي الفصل') }} ({{ __('اختياري') }})</label>
                <select name="class_teacher_id" class="sf-select">
                    <option value="">-- {{ __('بدون مربي فصل') }} --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->{'full_name_'.app()->getLocale()} }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cls-modal-actions">
                <button type="submit" class="cls-modal-save"><i class="fas fa-save" style="font-size:1rem; margin-inline-end:4px; font-variation-settings:'FILL' 1;"></i> {{ __('Save') }}</button>
                <button type="button" class="cls-modal-cancel" onclick="document.getElementById('addSectionModal').classList.remove('show')">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Section Modal -->
<div id="editSectionModal" class="cls-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="cls-modal-box">
        <button class="cls-modal-close" onclick="document.getElementById('editSectionModal').classList.remove('show')">
            <i class="fas fa-times"></i>
        </button>
        <div class="cls-modal-title">{{ __('Edit Section') }}</div>
        <form id="editSectionForm" method="POST">
            @csrf
            @method('PUT')
            <div class="sf-group">
                <label class="sf-label">{{ __('Section Name') }} <span class="req">*</span></label>
                <input type="text" name="section_name" id="editSectionName" class="sf-input" required maxlength="10">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Capacity') }}</label>
                <input type="number" name="capacity" id="editSectionCapacity" class="sf-input" min="1">
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('مربي الفصل') }} ({{ __('اختياري') }})</label>
                <select name="class_teacher_id" id="editSectionTeacherId" class="sf-select">
                    <option value="">-- {{ __('بدون مربي فصل') }} --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->{'full_name_'.app()->getLocale()} }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cls-modal-actions">
                <button type="submit" class="cls-modal-save"><i class="fas fa-save" style="font-size:1rem; margin-inline-end:4px; font-variation-settings:'FILL' 1;"></i> {{ __('Update') }}</button>
                <button type="button" class="cls-modal-cancel" onclick="document.getElementById('editSectionModal').classList.remove('show')">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Class Modal -->
<div id="editClassModal" class="cls-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="cls-modal-box">
        <button class="cls-modal-close" onclick="document.getElementById('editClassModal').classList.remove('show')">
            <i class="fas fa-times"></i>
        </button>
        <div class="cls-modal-title">{{ __('Edit Class') }}</div>
        <form id="editClassForm" method="POST">
            @csrf
            @method('PUT')
            <div class="sf-group">
                <label class="sf-label">{{ __('Name (Arabic)') }} <span class="req">*</span></label>
                <input type="text" name="name_ar" id="editClassNameAr" class="sf-input" required>
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Name (English)') }} <span class="req">*</span></label>
                <input type="text" name="name_en" id="editClassNameEn" class="sf-input" required>
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Stage') }} <span class="req">*</span></label>
                <select name="level" id="editClassStage" class="sf-select" required>
                    <option value="elementary">{{ __('ابتدائي') }}</option>
                    <option value="middle">{{ __('إعدادي') }}</option>
                    <option value="high">{{ __('ثانوي') }}</option>
                </select>
            </div>
            <div class="sf-group">
                <label class="sf-label">{{ __('Grade Level') }} <span class="req">*</span></label>
                <input type="number" name="grade_level" id="editClassLevel" class="sf-input" required min="1">
            </div>
            <div class="cls-modal-actions">
                <button type="submit" class="cls-modal-save"><i class="fas fa-save" style="font-size:1rem; margin-inline-end:4px; font-variation-settings:'FILL' 1;"></i> {{ __('Update') }}</button>
                <button type="button" class="cls-modal-cancel" onclick="document.getElementById('editClassModal').classList.remove('show')">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function editClass(btn) {
    document.getElementById('editClassForm').action = '{{ url("admin/classes") }}/' + btn.getAttribute('data-id');
    document.getElementById('editClassNameAr').value = btn.getAttribute('data-name-ar') || '';
    document.getElementById('editClassNameEn').value = btn.getAttribute('data-name-en') || '';
    document.getElementById('editClassLevel').value = btn.getAttribute('data-grade-level') || 1;
    document.getElementById('editClassStage').value = btn.getAttribute('data-level') || 'elementary';
    document.getElementById('editClassModal').classList.add('show');
}
function openSectionModal(btn) {
    document.getElementById('sectionClassId').value = btn.getAttribute('data-id');
    document.getElementById('sectionClassName').textContent = btn.getAttribute('data-name');
    document.getElementById('addSectionModal').classList.add('show');
}
function editSection(btn) {
    document.getElementById('editSectionForm').action = '{{ url("admin/sections") }}/' + btn.getAttribute('data-id');
    document.getElementById('editSectionName').value = btn.getAttribute('data-name') || '';
    document.getElementById('editSectionCapacity').value = btn.getAttribute('data-capacity') || '';
    document.getElementById('editSectionTeacherId').value = btn.getAttribute('data-teacher-id') || '';
    document.getElementById('editSectionModal').classList.add('show');
}
</script>
@endsection
