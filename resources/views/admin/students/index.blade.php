@extends('layouts.app')

@section('header')
    <i class="fas fa-user-graduate"></i> {{ __('Students') }}
@endsection

@section('content')
{{--
    واجهة إدارة الطلاب (Students Management Index)
    تصميم Stitch — Dark Glassmorphism مع Material Symbols
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .stitch-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .stitch-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* ═══ PAGE HEADER ═══ */
    .sp-header { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
    .sp-breadcrumb { display: flex; align-items: center; gap: 8px; color: #94a3b8; font-size: 0.85rem; margin-bottom: 8px; }
    .sp-breadcrumb .active { color: #2dd4bf; }
    .sp-title-row { display: flex; align-items: center; gap: 14px; }
    .sp-title-icon { width: 48px; height: 48px; background: #2dd4bf; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #003731; }
    .sp-title { font-size: 1.6rem; font-weight: 900; color: #dee1f7; margin: 0; }
    .sp-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .sp-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 12px 22px; border-radius: 999px; border: none;
        box-shadow: 0 4px 16px rgba(45,212,191,0.2);
        transition: all 0.2s; cursor: pointer; font-family: inherit; text-decoration: none; font-size: 0.88rem;
    }
    .sp-btn-primary:hover { transform: scale(1.03); box-shadow: 0 8px 24px rgba(45,212,191,0.3); color: #003731; }
    .sp-btn-outline {
        display: inline-flex; align-items: center; gap: 8px;
        border: 1px solid rgba(255,255,255,0.1); color: #dee1f7;
        font-weight: 600; padding: 12px 22px; border-radius: 999px;
        background: transparent; transition: all 0.2s; cursor: pointer;
        font-family: inherit; text-decoration: none; font-size: 0.88rem;
    }
    .sp-btn-outline:hover { background: rgba(255,255,255,0.05); color: #dee1f7; }
    .sp-btn-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 44px; height: 44px; border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.1); background: transparent;
        color: #dee1f7; cursor: pointer; transition: all 0.2s;
    }
    .sp-btn-icon:hover { background: rgba(255,255,255,0.05); }

    /* ═══ FILTER BAR ═══ */
    .sp-filter { padding: 22px; border-radius: 18px; margin-bottom: 24px; }
    .sp-filter-grid { display: grid; grid-template-columns: 1fr; gap: 14px; }
    @media(min-width: 768px) { .sp-filter-grid { grid-template-columns: 2fr 1fr 1fr auto; } }
    .sp-filter-input, .sp-filter-select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 14px;
        padding: 12px 16px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        transition: all 0.3s; outline: none;
    }
    .sp-filter-input::placeholder { color: #64748b; }
    .sp-filter-input:focus, .sp-filter-select:focus {
        border-color: #2dd4bf; box-shadow: 0 0 15px rgba(45,212,191,0.15);
        background: rgba(255,255,255,0.06);
    }
    .sp-filter-select option { background: #0e1322; color: #dee1f7; }
    .sp-filter-actions { display: flex; gap: 8px; }
    .sp-btn-filter {
        flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: rgba(45,212,191,0.15); color: #2dd4bf;
        border: 1px solid rgba(45,212,191,0.3); border-radius: 14px;
        padding: 12px 18px; font-weight: 700; cursor: pointer; font-family: inherit;
        transition: all 0.2s; font-size: 0.85rem;
    }
    .sp-btn-filter:hover { background: rgba(45,212,191,0.25); }
    .sp-btn-clear {
        padding: 12px 16px; color: #94a3b8; background: transparent;
        border: none; cursor: pointer; font-family: inherit; font-size: 0.85rem;
        transition: color 0.2s;
    }
    .sp-btn-clear:hover { color: #dee1f7; }

    /* ═══ DATA TABLE ═══ */
    .sp-table-wrap { border-radius: 18px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
    .sp-table { width: 100%; border-collapse: collapse; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .sp-table thead tr { background: rgba(255,255,255,0.04); }
    .sp-table thead th {
        padding: 14px 20px; color: #94a3b8; font-weight: 700; font-size: 0.82rem;
        border-bottom: 1px solid rgba(255,255,255,0.08); white-space: nowrap;
        text-transform: uppercase; letter-spacing: 0.03em;
    }
    .sp-table tbody tr {
        border-bottom: 1px solid rgba(255,255,255,0.04);
        transition: background 0.2s;
    }
    .sp-table tbody tr:hover { background: rgba(255,255,255,0.04); }
    .sp-table tbody td { padding: 14px 20px; color: #dee1f7; font-size: 0.88rem; vertical-align: middle; }
    .sp-table .student-name { font-weight: 700; }
    .sp-table .student-email { font-size: 0.7rem; color: #64748b; }

    /* Status Badge */
    .sp-badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 14px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;
    }
    .sp-badge-active { background: rgba(16,185,129,0.1); color: #34d399; border: 1px solid rgba(16,185,129,0.2); }
    .sp-badge-inactive { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }

    /* Action Buttons */
    .sp-act-wrap { display: flex; align-items: center; justify-content: center; gap: 6px; }
    .sp-act-btn {
        width: 32px; height: 32px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.04); border: none;
        color: #94a3b8; cursor: pointer; transition: all 0.2s; text-decoration: none;
    }
    .sp-act-btn .material-symbols-outlined { font-size: 1rem; }
    .sp-act-view:hover { color: #2dd4bf; background: rgba(45,212,191,0.1); }
    .sp-act-print:hover { color: #3b82f6; background: rgba(59,130,246,0.1); }
    .sp-act-edit:hover { color: #fbbf24; background: rgba(251,191,36,0.1); }
    .sp-act-delete:hover { color: #f87171; background: rgba(248,113,113,0.1); }

    /* ═══ PAGINATION ═══ */
    .sp-pagination {
        padding: 20px 24px; background: rgba(255,255,255,0.03);
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
    }
    .sp-pagination-info { font-size: 0.85rem; color: #94a3b8; }
    .sp-pagination-info strong { color: #dee1f7; }
    .sp-pagination nav { display: flex; }
    .sp-pagination .pagination { display: flex; gap: 6px; margin: 0; padding: 0; list-style: none; }
    .sp-pagination .page-item .page-link {
        width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;
        border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);
        background: transparent; color: #94a3b8; font-weight: 700; font-size: 0.85rem;
        text-decoration: none; transition: all 0.2s;
    }
    .sp-pagination .page-item.active .page-link {
        background: #2dd4bf; color: #003731; border-color: #2dd4bf;
    }
    .sp-pagination .page-item:not(.active) .page-link:hover {
        background: rgba(255,255,255,0.05); color: #dee1f7;
    }
    .sp-pagination .page-item.disabled .page-link {
        opacity: 0.3; cursor: not-allowed;
    }

    /* Student avatar circle */
    .sp-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.72rem; flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.08);
    }
    .sp-av-1 { background: rgba(45,212,191,0.15); color: #2dd4bf; }
    .sp-av-2 { background: rgba(251,191,36,0.15); color: #fbbf24; }
    .sp-av-3 { background: rgba(99,102,241,0.15); color: #818cf8; }
    .sp-av-4 { background: rgba(244,63,94,0.15); color: #fb7185; }
    .sp-av-5 { background: rgba(139,92,246,0.15); color: #a78bfa; }
</style>

<div class="stitch-page">

    <!-- ═══ PAGE HEADER ═══ -->
    <div class="sp-header">
        <div>
            <nav class="sp-breadcrumb">
                <span>{{ __('Dashboard') }}</span>
                <span class="material-symbols-outlined" style="font-size:0.9rem;">chevron_{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}</span>
                <span class="active">{{ __('Students') }}</span>
            </nav>
            <div class="sp-title-row">
                <div class="sp-title-icon">
                    <i class="fas fa-school" style="font-size:1.5rem;"></i>
                </div>
                <h1 class="sp-title">{{ __('Manage Students') }}</h1>
            </div>
        </div>
        <div class="sp-actions">
            <a href="{{ route('admin.students.create') }}" class="sp-btn-primary">
                <i class="fas fa-plus" style="font-size:1.1rem;"></i>
                {{ __('Add Student') }}
            </a>
            <a href="{{ route('admin.students.index', array_merge(request()->query(), ['export' => 'excel'])) }}" class="sp-btn-outline">
                <i class="fas fa-circle" style="font-size:1.1rem; color:#94a3b8;"></i>
                {{ __('Export') }}
            </a>
        </div>
    </div>

    <!-- ═══ FILTER BAR ═══ -->
    <form method="GET" action="{{ route('admin.students.index') }}" id="filterForm">
        <div class="glass-panel sp-filter">
            <div class="sp-filter-grid">
                <div style="position:relative;">
                    <input type="text" name="search" value="{{ request('search') }}" class="sp-filter-input" placeholder="{{ __('ابحث عن اسم الطالب...') }}" style="{{ app()->getLocale() == 'ar' ? 'padding-left:42px;' : 'padding-right:42px;' }}">
                    <span class="material-symbols-outlined" style="position:absolute; {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}:14px; top:50%; transform:translateY(-50%); color:#64748b; font-size:1.2rem;">search</span>
                </div>
                <select name="class_id" class="sp-filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">{{ __('All Classes') }}</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
                <select name="status" class="sp-filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                </select>
                <div class="sp-filter-actions">
                    <button type="submit" class="sp-btn-filter">
                        <i class="fas fa-circle" style="font-size:1rem;"></i>
                        {{ __('Filter') }}
                    </button>
                    <a href="{{ route('admin.students.index') }}" class="sp-btn-clear">{{ __('Clear') }}</a>
                </div>
            </div>
        </div>
    </form>

    <!-- ═══ DATA TABLE ═══ -->
    <div class="glass-panel sp-table-wrap">
        <div style="overflow-x: auto;">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Student ID') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Class') }}</th>
                        <th>{{ __('Section') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th style="text-align:center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td style="color:#94a3b8; font-weight:600;">{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                        <td style="font-weight:600;">{{ $student->student_id }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div class="sp-avatar sp-av-{{ ($loop->index % 5) + 1 }}">
                                    {{ mb_substr($student->{'full_name_'.app()->getLocale()} ?? '?', 0, 2) }}
                                </div>
                                <div>
                                    <div class="student-name">{{ $student->{'full_name_'.app()->getLocale()} }}</div>
                                    @if($student->user && $student->user->email)
                                        <div class="student-email">{{ $student->user->email }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $student->schoolClass->{'name_'.app()->getLocale()} ?? '-' }}</td>
                        <td>{{ $student->section->name ?? '-' }}</td>
                        <td>
                            <span class="sp-badge {{ $student->status == 'active' ? 'sp-badge-active' : 'sp-badge-inactive' }}">
                                {{ __($student->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="sp-act-wrap">
                                {{-- مشهد قيد --}}
                                <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.students.certificate', $student->id) }}')" class="sp-act-btn sp-act-print" title="{{ __('Enrollment Certificate') }}">
                                    <i class="fas fa-circle"></i>
                                </a>
                                {{-- بطاقة طالب --}}
                                <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.students.idCard', $student->id) }}')" class="sp-act-btn sp-act-view" title="{{ __('Student ID Card') }}">
                                    <i class="fas fa-circle"></i>
                                </a>
                                {{-- كشف الدرجات --}}
                                <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.grades.reportCard', $student->id) }}')" class="sp-act-btn sp-act-print" title="{{ __('Grade Report Card') }}">
                                    <i class="fas fa-circle"></i>
                                </a>
                                {{-- تعديل --}}
                                <a href="{{ route('admin.students.edit', $student->id) }}" class="sp-act-btn sp-act-edit" title="{{ __('Edit') }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- حذف --}}
                                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sp-act-btn sp-act-delete" title="{{ __('Delete') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px 20px;">
                            <i class="fas fa-school" style="font-size:2.5rem; color:#64748b; display:block; margin-bottom:8px;"></i>
                            <p style="color:#94a3b8; font-size:0.9rem;">{{ __('No students found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($students->hasPages())
        <div class="sp-pagination">
            <div class="sp-pagination-info">
                {{ __('Showing') }}
                <strong>{{ $students->firstItem() }}-{{ $students->lastItem() }}</strong>
                {{ __('of') }}
                <strong>{{ $students->total() }}</strong>
                {{ __('Students') }}
            </div>
            <div>
                {{ $students->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
    </div>

</div>

@endsection
