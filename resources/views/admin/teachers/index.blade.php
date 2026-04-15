@extends('layouts.app')

@section('header')
    <i class="fas fa-chalkboard-teacher"></i> {{ __('Teachers') }}
@endsection

@section('content')
{{--
    واجهة إدارة المعلمين — تصميم Stitch Dark Glassmorphism
    يحافظ على جميع البيانات الديناميكية والإجراءات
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
    .sp-title { font-size: 1.5rem; font-weight: 900; color: #dee1f7; margin: 0; }
    .sp-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .sp-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 10px 22px; border-radius: 999px; border: none;
        box-shadow: 0 4px 16px rgba(45,212,191,0.2);
        transition: all 0.2s; cursor: pointer; font-family: inherit; text-decoration: none; font-size: 0.88rem;
    }
    .sp-btn-primary:hover { transform: scale(1.03); box-shadow: 0 8px 24px rgba(45,212,191,0.3); color: #003731; }
    .sp-btn-outline {
        display: inline-flex; align-items: center; gap: 8px;
        border: 1px solid rgba(45,212,191,0.3); color: #2dd4bf;
        font-weight: 600; padding: 10px 22px; border-radius: 999px;
        background: transparent; transition: all 0.2s; cursor: pointer;
        font-family: inherit; text-decoration: none; font-size: 0.88rem;
    }
    .sp-btn-outline:hover { background: rgba(45,212,191,0.1); color: #2dd4bf; }

    /* ═══ STATS BAR ═══ */
    .sp-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 24px; }
    .sp-stat-card {
        padding: 18px; border-radius: 16px; display: flex; align-items: center; gap: 14px;
        transition: border-color 0.3s;
    }
    .sp-stat-card:hover { border-color: rgba(45,212,191,0.4) !important; }
    .sp-stat-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sp-stat-label { font-size: 0.82rem; color: #94a3b8; margin-bottom: 2px; }
    .sp-stat-value { font-size: 1.5rem; font-weight: 900; color: #dee1f7; line-height: 1; }
    .sp-stat-trend { font-size: 0.7rem; margin-inline-start: 6px; }

    /* ═══ FILTER BAR ═══ */
    .sp-filter { padding: 16px; border-radius: 18px; margin-bottom: 24px; display: flex; flex-wrap: wrap; align-items: center; gap: 14px; }
    .sp-filter-input, .sp-filter-select {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 14px;
        padding: 10px 16px; color: #dee1f7; font-family: inherit; font-size: 0.85rem;
        transition: all 0.3s; outline: none; flex: 1; min-width: 180px;
    }
    .sp-filter-input::placeholder { color: #64748b; }
    .sp-filter-input:focus, .sp-filter-select:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .sp-filter-select option { background: #0e1322; color: #dee1f7; }

    /* ═══ DATA TABLE ═══ */
    .sp-table-wrap { border-radius: 22px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3); margin-bottom: 24px; }
    .sp-table { width: 100%; border-collapse: collapse; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .sp-table thead tr { background: rgba(255,255,255,0.04); }
    .sp-table thead th {
        padding: 14px 20px; color: #94a3b8; font-weight: 700; font-size: 0.82rem;
        border-bottom: 1px solid rgba(255,255,255,0.08); white-space: nowrap;
    }
    .sp-table tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    .sp-table tbody tr:hover { background: rgba(255,255,255,0.04); }
    .sp-table tbody td { padding: 14px 20px; color: #dee1f7; font-size: 0.88rem; vertical-align: middle; }

    /* Teacher name cell */
    .sp-teacher-cell { display: flex; align-items: center; gap: 10px; }
    .sp-teacher-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.72rem; flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.08);
    }
    .sp-av-1 { background: rgba(45,212,191,0.15); color: #2dd4bf; }
    .sp-av-2 { background: rgba(251,191,36,0.15); color: #fbbf24; }
    .sp-av-3 { background: rgba(99,102,241,0.15); color: #818cf8; }
    .sp-av-4 { background: rgba(244,63,94,0.15); color: #fb7185; }
    .sp-av-5 { background: rgba(139,92,246,0.15); color: #a78bfa; }
    .sp-teacher-name { font-weight: 700; font-size: 0.88rem; }
    .sp-teacher-email { font-size: 0.68rem; color: #64748b; }

    /* Subject tags */
    .sp-subject-tag {
        display: inline-flex; padding: 2px 10px; border-radius: 999px;
        background: rgba(45,212,191,0.1); color: #2dd4bf;
        font-size: 0.68rem; border: 1px solid rgba(45,212,191,0.2);
        margin-inline-end: 4px; margin-bottom: 2px;
    }

    /* Status & Action */
    .sp-badge { display: inline-flex; align-items: center; padding: 4px 14px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; }
    .sp-badge-active { background: rgba(45,212,191,0.15); color: #2dd4bf; border: 1px solid rgba(45,212,191,0.3); }
    .sp-badge-inactive { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
    .sp-badge-leave { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }

    .sp-act-wrap { display: flex; align-items: center; gap: 6px; }
    .sp-act-btn {
        width: 32px; height: 32px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        background: transparent; border: none;
        color: #94a3b8; cursor: pointer; transition: all 0.2s; text-decoration: none;
    }
    .sp-act-btn .material-symbols-outlined { font-size: 1rem; }
    .sp-act-view:hover { color: #2dd4bf; background: rgba(45,212,191,0.1); }
    .sp-act-edit:hover { color: #fbbf24; background: rgba(251,191,36,0.1); }
    .sp-act-delete:hover { color: #f87171; background: rgba(248,113,113,0.1); }

    /* ═══ PAGINATION ═══ */
    .sp-pagination {
        padding: 16px 20px; border-radius: 18px;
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
    .sp-pagination .page-item.active .page-link { background: #2dd4bf; color: #003731; border-color: #2dd4bf; }
    .sp-pagination .page-item:not(.active) .page-link:hover { background: rgba(255,255,255,0.05); color: #dee1f7; }
    .sp-pagination .page-item.disabled .page-link { opacity: 0.3; cursor: not-allowed; }
</style>

<div class="stitch-page">

    <!-- ═══ PAGE HEADER ═══ -->
    <div class="sp-header">
        <div>
            <nav class="sp-breadcrumb">
                <span>{{ __('Dashboard') }}</span>
                <span class="material-symbols-outlined" style="font-size:0.9rem;">chevron_{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}</span>
                <span class="active">{{ __('Teachers') }}</span>
            </nav>
            <h1 class="sp-title">{{ __('Manage Teachers') }}</h1>
        </div>
        <div class="sp-actions">
            <a href="{{ route('admin.teachers.create') }}" class="sp-btn-primary">
                <i class="fas fa-plus" style="font-size:1.1rem;"></i>
                {{ __('Add Teacher') }}
            </a>
            <button class="sp-btn-outline" onclick="window.print()">
                <i class="fas fa-circle" style="font-size:1.1rem;"></i>
                {{ __('Export') }}
            </button>
        </div>
    </div>

    <!-- ═══ STATS BAR ═══ -->
    <div class="sp-stats">
        <div class="glass-panel sp-stat-card">
            <div class="sp-stat-icon" style="background:rgba(45,212,191,0.15); color:#2dd4bf;">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="sp-stat-label">{{ __('Total Teachers') }}</p>
                <span class="sp-stat-value">{{ $teachers->total() }}</span>
            </div>
        </div>
        <div class="glass-panel sp-stat-card">
            <div class="sp-stat-icon" style="background:rgba(16,185,129,0.15); color:#34d399;">
                <i class="fas fa-circle"></i>
            </div>
            <div>
                <p class="sp-stat-label">{{ __('Active') }}</p>
                <span class="sp-stat-value">{{ $teachers->where('user.status', 'active')->count() }}</span>
            </div>
        </div>
        <div class="glass-panel sp-stat-card">
            <div class="sp-stat-icon" style="background:rgba(251,191,36,0.15); color:#fbbf24;">
                <i class="fas fa-calendar-times"></i>
            </div>
            <div>
                <p class="sp-stat-label">{{ __('On Leave') }}</p>
                <span class="sp-stat-value">{{ $teachers->where('user.status', 'inactive')->count() }}</span>
            </div>
        </div>
        <div class="glass-panel sp-stat-card">
            <div class="sp-stat-icon" style="background:rgba(255,170,120,0.15); color:#ffaa78;">
                <i class="fas fa-circle"></i>
            </div>
            <div>
                <p class="sp-stat-label">{{ __('New This Month') }}</p>
                <span class="sp-stat-value">{{ $teachers->filter(fn($t) => $t->created_at && $t->created_at->isCurrentMonth())->count() }}</span>
            </div>
        </div>
    </div>

    <!-- ═══ FILTER BAR ═══ -->
    <form method="GET" action="{{ route('admin.teachers.index') }}" id="filterForm">
        <div class="glass-panel sp-filter">
            <div style="position:relative; flex:2; min-width:200px;">
                <input type="text" name="search" value="{{ request('search') }}" class="sp-filter-input" style="width:100%; {{ app()->getLocale() == 'ar' ? 'padding-right:40px;' : 'padding-left:40px;' }}" placeholder="{{ __('ابحث باسم المعلم أو التخصص...') }}">
                <span class="material-symbols-outlined" style="position:absolute; {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}:14px; top:50%; transform:translateY(-50%); color:#64748b;">search</span>
            </div>
            <select name="status" class="sp-filter-select" style="min-width:130px; flex:0;" onchange="document.getElementById('filterForm').submit()">
                <option value="">{{ __('All Statuses') }}</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
            </select>
            <button type="submit" style="display:inline-flex; align-items:center; gap:6px; background:rgba(45,212,191,0.15); color:#2dd4bf; border:1px solid rgba(45,212,191,0.3); border-radius:14px; padding:10px 18px; font-weight:700; cursor:pointer; font-family:inherit; font-size:0.85rem;">
                <i class="fas fa-circle" style="font-size:1rem;"></i>
                {{ __('Filter') }}
            </button>
            <a href="{{ route('admin.teachers.index') }}" style="padding:10px 14px; color:#94a3b8; font-size:0.85rem; text-decoration:none;">{{ __('Clear') }}</a>
        </div>
    </form>

    <!-- ═══ DATA TABLE ═══ -->
    <div class="glass-panel sp-table-wrap">
        <div style="overflow-x: auto;">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Teacher') }}</th>
                        <th>{{ __('Specialization') }}</th>
                        <th>{{ __('Hire Date') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th style="text-align:center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                    <tr>
                        <td style="color:#94a3b8; font-weight:600;">{{ $loop->iteration + ($teachers->currentPage() - 1) * $teachers->perPage() }}</td>
                        <td>
                            <div class="sp-teacher-cell">
                                <div class="sp-teacher-avatar sp-av-{{ ($loop->index % 5) + 1 }}">
                                    {{ mb_substr($teacher->user->{'full_name_'.app()->getLocale()} ?? $teacher->user->name ?? '?', 0, 2) }}
                                </div>
                                <div>
                                    <div class="sp-teacher-name">{{ $teacher->user->{'full_name_'.app()->getLocale()} ?? $teacher->user->name }}</div>
                                    @if($teacher->user->email)
                                        <div class="sp-teacher-email">{{ $teacher->user->email }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $teacher->specialization ?? '-' }}</td>
                        <td style="color:#94a3b8;">{{ $teacher->hire_date ?? '-' }}</td>
                        <td>
                            @php $tStatus = $teacher->user->status ?? 'active'; @endphp
                            <span class="sp-badge {{ $tStatus == 'active' ? 'sp-badge-active' : ($tStatus == 'leave' ? 'sp-badge-leave' : 'sp-badge-inactive') }}">
                                {{ __($tStatus) }}
                            </span>
                        </td>
                        <td>
                            <div class="sp-act-wrap" style="justify-content:center;">
                                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="sp-act-btn sp-act-edit" title="{{ __('Edit') }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline;">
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
                        <td colspan="6" style="text-align:center; padding:40px 20px;">
                            <i class="fas fa-school" style="font-size:2.5rem; color:#64748b; display:block; margin-bottom:8px;"></i>
                            <p style="color:#94a3b8; font-size:0.9rem;">{{ __('No teachers found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ═══ PAGINATION ═══ -->
    @if($teachers->hasPages())
    <div class="glass-panel sp-pagination">
        <div class="sp-pagination-info">
            {{ __('Showing') }}
            <strong>{{ $teachers->firstItem() }}-{{ $teachers->lastItem() }}</strong>
            {{ __('of') }}
            <strong>{{ $teachers->total() }}</strong>
            {{ __('Teachers') }}
        </div>
        <div>
            {{ $teachers->appends(request()->query())->links() }}
        </div>
    </div>
    @endif

</div>
@endsection
