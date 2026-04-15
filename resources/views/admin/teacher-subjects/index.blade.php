@extends('layouts.app')

@section('header')
    <i class="fas fa-link"></i> {{ __('Teacher Subject Assignment') }}
@endsection

@section('content')
<!--
    واجهة إسناد المواد للمعلمين (Teacher Subject Assignment)
    تمكن الإدارة من ربط المعلمين بالمواد التي يدرسونها في صفوف وشعب محددة، مما يتيح للمعلمين الوصول إلى تلك الصفوف لتسجيل الدرجات والتحضير.
-->
<div class="admin-page">

    {{-- إضافة تكليف جديد --}}
    <div class="card crud-card" style="margin-bottom: 24px;">
        <div class="card-header">
            <span><i class="fas fa-plus-circle"></i> {{ __('Add New Assignment') }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.teacher-subjects.store') }}">
                @csrf
                <div class="row align-items-stretch" style="background: rgba(248, 250, 252, 0.5); padding: 20px; border-radius: 12px; border: 1px dashed #e2e8f0;">
                    <!-- Teacher & Subject -->
                    <div class="col-lg-5">
                        <div class="form-group mb-4">
                            <label style="font-weight: 600; color: #475569;"><i class="fas fa-chalkboard-teacher text-primary" style="margin-inline-end: 6px;"></i> {{ __('Teacher') }} <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-control form-control-lg" required style="border-radius: 8px; font-size: 0.95rem; border-color: #cbd5e1; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                <option value="">-- {{ __('Select Teacher') }} --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->{'full_name_'.app()->getLocale()} }} ({{ $teacher->specialization ?? 'بدون تخصص' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-lg-0">
                            <label style="font-weight: 600; color: #475569;"><i class="fas fa-book text-success" style="margin-inline-end: 6px;"></i> {{ __('Subject') }} <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-control form-control-lg" required style="border-radius: 8px; font-size: 0.95rem; border-color: #cbd5e1; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                <option value="">-- {{ __('Select Subject') }} --</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->{'name_'.app()->getLocale()} }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="col-lg-1 d-none d-lg-flex justify-content-center align-items-center">
                        <div style="width: 1px; height: 80%; background: #e2e8f0; border-radius: 1px;"></div>
                    </div>

                    <!-- Class & Section -->
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <div class="row">
                            {{-- مربع الصف --}}
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <div class="form-group mb-0">
                                    <label style="font-weight: 600; color: #475569; margin-bottom: 10px;">
                                        <i class="fas fa-layer-group text-info" style="margin-inline-end: 6px;"></i> {{ __('Class') }} <span class="text-danger">*</span>
                                    </label>
                                    <div class="ts-checkbox-grid" id="classCheckboxGrid">
                                        @foreach($classes as $class)
                                        <label class="ts-checkbox-card" for="class-{{ $class->id }}">
                                            <input type="checkbox" name="class_id[]" value="{{ $class->id }}" id="class-{{ $class->id }}" class="ts-checkbox-input class-checkbox">
                                            <span class="ts-checkbox-label">
                                                <i class="fas fa-graduation-cap ts-checkbox-icon"></i>
                                                {{ $class->{'name_'.app()->getLocale()} }}
                                            </span>
                                            <span class="ts-checkbox-check"><i class="fas fa-check"></i></span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- مربع الشعبة --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-0">
                                    <label style="font-weight: 600; color: #475569; margin-bottom: 10px;">
                                        <i class="fas fa-users text-warning" style="margin-inline-end: 6px;"></i> {{ __('Section') }} <span class="text-danger">*</span>
                                    </label>
                                    <div class="ts-checkbox-grid" id="sectionCheckboxGrid">
                                        <div class="ts-empty-state" id="sectionEmptyState">
                                            <i class="fas fa-hand-pointer"></i>
                                            <span>{{ __('اختر الصف أولاً') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4" style="text-align: left;">
                    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; border-radius: 8px; font-weight: 700; font-size: 1.05rem; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); transition: all 0.2s; border: none;">
                        <i class="fas fa-check-circle" style="margin-inline-end: 6px;"></i> {{ __('إضافة التكليف') }}
                    </button>
                </div>
            </form>
            
            <style>
                /* ═══ شبكة الاختيارات (Checkbox Grid) ═══ */
                .ts-checkbox-grid {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 8px;
                    max-height: 180px;
                    overflow-y: auto;
                    padding: 12px;
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 10px;
                    scrollbar-width: thin;
                    scrollbar-color: #cbd5e1 transparent;
                }
                .ts-checkbox-grid::-webkit-scrollbar { width: 5px; }
                .ts-checkbox-grid::-webkit-scrollbar-track { background: transparent; }
                .ts-checkbox-grid::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

                /* ═══ بطاقة الاختيار ═══ */
                .ts-checkbox-card {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    padding: 8px 14px;
                    background: #fff;
                    border: 1.5px solid #e2e8f0;
                    border-radius: 8px;
                    cursor: pointer;
                    transition: all 0.2s;
                    position: relative;
                    user-select: none;
                    font-size: 0.88rem;
                    font-weight: 500;
                    color: #475569;
                    min-width: fit-content;
                }
                .ts-checkbox-card:hover {
                    border-color: #818cf8;
                    background: #f5f3ff;
                    transform: translateY(-1px);
                    box-shadow: 0 2px 6px rgba(99, 102, 241, 0.1);
                }

                /* ═══ حالة التحديد ═══ */
                .ts-checkbox-input { display: none; }
                .ts-checkbox-input:checked + .ts-checkbox-label {
                    color: #4338ca;
                    font-weight: 600;
                }
                .ts-checkbox-input:checked ~ .ts-checkbox-check {
                    opacity: 1;
                    transform: scale(1);
                }
                .ts-checkbox-card:has(.ts-checkbox-input:checked) {
                    border-color: #6366f1;
                    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
                    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
                }

                .ts-checkbox-icon { font-size: 0.75rem; opacity: 0.6; }
                .ts-checkbox-check {
                    width: 18px; height: 18px;
                    background: #6366f1; color: #fff;
                    border-radius: 50%; font-size: 0.6rem;
                    display: flex; align-items: center; justify-content: center;
                    opacity: 0; transform: scale(0.5);
                    transition: all 0.2s;
                    margin-right: auto;
                }

                /* ═══ حالة فارغة ═══ */
                .ts-empty-state {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    gap: 8px;
                    padding: 24px;
                    color: #94a3b8;
                    font-size: 0.85rem;
                    width: 100%;
                    text-align: center;
                }
                .ts-empty-state i { font-size: 1.3rem; opacity: 0.5; }

                /* ═══ حالة التحميل ═══ */
                .ts-loading { animation: tsPulse 1.5s ease-in-out infinite; }
                @keyframes tsPulse {
                    0%, 100% { opacity: 1; }
                    50% { opacity: 0.5; }
                }
            </style>
        </div>
    </div>

    {{-- الفلاتر --}}
    <div class="card crud-card" style="margin-bottom: 24px;">
        <div class="card-body" style="padding: 16px;">
            <form method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div class="form-group" style="min-width: 180px;">
                    <label>{{ __('Filter by Teacher') }}</label>
                    <select name="teacher_id" class="form-control">
                        <option value="">{{ __('All Teachers') }}</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->{'full_name_'.app()->getLocale()} }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="min-width: 180px;">
                    <label>{{ __('Filter by Class') }}</label>
                    <select name="class_id" class="form-control">
                        <option value="">{{ __('All Classes') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->{'name_'.app()->getLocale()} }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> {{ __('Filter') }}</button>
                    <a href="{{ route('admin.teacher-subjects.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i> {{ __('Reset') }}</a>
                </div>
            </form>
        </div>
    </div>

    {{-- جدول التكليفات --}}
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-list"></i> {{ __('Current Assignments') }}</span>
            <span class="badge badge-info" style="font-size: 0.85rem;">{{ $assignments->total() }} {{ __('Teachers') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Teacher') }}</th>
                            <th>{{ __('Subject') }}</th>
                            <th>{{ __('Class') }}</th>
                            <th>{{ __('Section') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $groupedAssignments = $assignments->getCollection();
                            $globalIndex = 1;
                        @endphp
                        
                        @forelse($groupedAssignments as $teacherKey => $teacherAssignments)
                            @php
                                $teacherName = explode('|', $teacherKey)[0];
                                $groupId = 'teacher-' . $loop->index;
                            @endphp
                            <!-- Header Row for Teacher (Accordion) -->
                            <tr class="teacher-group-header" onclick="toggleTeacherGroup('{{ $groupId }}')" style="cursor: pointer; background: var(--bg-color); border-bottom: 2px solid var(--border-color); transition: background 0.2s;">
                                <td colspan="7" style="padding: 12px 16px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(99,102,241,0.25)); display: flex; align-items: center; justify-content: center; color: #6366f1; font-weight: bold; font-size: 1.1rem; border: 1px solid rgba(99,102,241,0.2);">
                                                {{ mb_strtoupper(mb_substr($teacherName, 0, 1)) }}
                                            </div>
                                            <div style="display: flex; flex-direction: column; line-height: 1.4;">
                                                <span style="font-weight: 700; font-size: 1.05rem; color: var(--text-color);">{{ $teacherName }}</span>
                                                <span style="font-size: 0.8rem; color: #64748b; font-weight: 500;">
                                                    <i class="fas fa-layer-group" style="margin-inline-end: 4px; opacity: 0.7;"></i>
                                                    {{ count($teacherAssignments) }} {{ __('Assignments') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div style="padding-inline-end: 15px;">
                                            <div style="width: 34px; height: 34px; border-radius: 50%; background: #f8fafc; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: transform 0.3s;" id="icon-{{ $groupId }}">
                                                <i class="fas fa-chevron-down" style="color: #64748b; font-size: 0.9rem;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Assignments Details for Teacher -->
                            @foreach($teacherAssignments as $assignment)
                                <tr class="group-items-{{ $groupId }}" style="display: none; background: #fafafa; border-bottom: 1px dashed #e2e8f0;">
                                    <td style="color: #94a3b8; font-weight: 600;">{{ $globalIndex++ }}</td>
                                    <td style="color: #cbd5e1; text-align: center;">
                                        <i class="fas fa-level-up-alt" style="transform: rotate(90deg);"></i>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: linear-gradient(135deg, #0ea5e9, #0284c7); color: #fff; padding: 6px 12px; border-radius: 6px; font-weight: 600; box-shadow: 0 2px 4px rgba(14,165,233,0.2);">
                                            <i class="fas fa-book-open" style="margin-inline-end: 5px; font-size: 0.8rem;"></i>
                                            {{ $assignment->{'subject_name_'.app()->getLocale()} }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #334155;">{{ $assignment->{'class_name_'.app()->getLocale()} }}</span>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; padding: 5px 10px;">{{ $assignment->section_name }}</span>
                                    </td>
                                    <td style="color: #64748b; font-size: 0.85rem; font-weight: 500;">
                                        <i class="far fa-calendar-alt" style="margin-inline-end: 4px; color: #94a3b8;"></i>
                                        {{ $assignment->created_at ? \Carbon\Carbon::parse($assignment->created_at)->format('Y-m-d') : '-' }}
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.teacher-subjects.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 6px; padding: 5px 10px; transition: 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" title="{{ __('Delete') }}">
                                                <i class="fas fa-trash-alt"></i> {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fas fa-inbox" style="font-size: 2.5rem; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                                {{ __('No data available') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $assignments->withQueryString()->links() }}</div>
        </div>
    </div>
</div>

<script>
// تحميل الشعب عند تغيير اختيار الصفوف (checkbox-based)
document.querySelectorAll('.class-checkbox').forEach(function(checkbox) {
    checkbox.addEventListener('change', loadSections);
});

function loadSections() {
    var selectedClasses = Array.from(document.querySelectorAll('.class-checkbox:checked')).map(cb => cb.value);
    var sectionGrid = document.getElementById('sectionCheckboxGrid');
    
    if (selectedClasses.length === 0) { 
        sectionGrid.innerHTML = '<div class="ts-empty-state" id="sectionEmptyState"><i class="fas fa-hand-pointer"></i><span>{{ __("اختر الصف أولاً") }}</span></div>';
        return; 
    }
    
    sectionGrid.innerHTML = '<div class="ts-empty-state ts-loading"><i class="fas fa-spinner fa-spin"></i><span>{{ __("جاري التحميل...") }}</span></div>';
    
    let fetchPromises = selectedClasses.map(classId => fetch('{{ url("/api/sections") }}/' + classId).then(r => r.json()));
    
    Promise.all(fetchPromises).then(results => {
        sectionGrid.innerHTML = '';
        let count = 0;
        results.forEach(data => {
            data.forEach(s => {
                count++;
                var name = s.name || s.section_name || ('شعبة ' + count);
                sectionGrid.innerHTML += `
                    <label class="ts-checkbox-card" for="section-${s.id}">
                        <input type="checkbox" name="section_id[]" value="${s.id}" id="section-${s.id}" class="ts-checkbox-input">
                        <span class="ts-checkbox-label">
                            <i class="fas fa-users ts-checkbox-icon"></i>
                            ${name}
                        </span>
                        <span class="ts-checkbox-check"><i class="fas fa-check"></i></span>
                    </label>`;
            });
        });
        if (count === 0) {
            sectionGrid.innerHTML = '<div class="ts-empty-state"><i class="fas fa-info-circle"></i><span>{{ __("لا توجد شعب لهذا الصف") }}</span></div>';
        }
    }).catch(err => {
        sectionGrid.innerHTML = '<div class="ts-empty-state"><i class="fas fa-exclamation-triangle" style="color:#f59e0b;"></i><span>{{ __("خطأ في تحميل الشعب") }}</span></div>';
    });
}

function toggleTeacherGroup(groupId) {
    const rows = document.querySelectorAll('.group-items-' + groupId);
    const icon = document.querySelector('#icon-' + groupId);
    let isHidden = false;
    
    // Check state from first row
    if (rows.length > 0) {
        isHidden = rows[0].style.display === 'none';
        
        // Toggle rows
        rows.forEach(row => {
            row.style.display = isHidden ? 'table-row' : 'none';
        });
        
        // Rotate icon
        if (icon) {
            icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
            icon.style.background = isHidden ? 'var(--primary-color)' : '#f8fafc';
            icon.querySelector('i').style.color = isHidden ? '#fff' : '#64748b';
        }
    }
}
</script>
@endsection
