{{--
    لوحة التحكم الرئيسية (Dashboard)
    تصميم Stitch — Dark Glassmorphism مع Material Symbols
    يحافظ على جميع البيانات الديناميكية من قاعدة البيانات
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-tachometer-alt"></i> {{ __('Dashboard') }}
@endsection

@section('content')
<style>
    /* ═══ STITCH DASHBOARD ═══ */
    .sd { font-family: 'Cairo', 'Inter', sans-serif; }

    .sd .glass {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    /* ═══ HERO SECTION ═══ */
    .sd-hero {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 32px;
        margin-bottom: 24px;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1);
    }
    .sd-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 256px; height: 256px;
        background: rgba(45,212,191,0.1);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        filter: blur(60px);
        pointer-events: none;
    }
    .sd-hero-inner {
        position: relative; z-index: 2;
        display: flex; flex-wrap: wrap; align-items: center;
        justify-content: space-between; gap: 24px;
    }
    .sd-hero-meta { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; flex-wrap: wrap; }
    .sd-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(16,185,129,0.15); color: #34d399;
        font-size: 0.75rem; padding: 4px 14px; border-radius: 999px;
    }
    .sd-hero-badge .dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; animation: pulse-dot 2s infinite; }
    @keyframes pulse-dot { 0%,100% { opacity:1; } 50% { opacity:0.4; } }
    .sd-hero-date { color: #94a3b8; font-size: 0.875rem; }
    .sd-hero h2 { font-size: clamp(1.6rem,3vw,2.25rem); font-weight: 900; color: #dee1f7; margin: 0 0 6px; }
    .sd-hero p { color: #94a3b8; font-size: 0.95rem; margin: 0; }
    .sd-hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .sd-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 14px 28px; border-radius: 999px; border: none;
        box-shadow: 0 4px 16px rgba(45,212,191,0.2);
        transition: all 0.2s; cursor: pointer; font-family: inherit; text-decoration: none; font-size: 0.9rem;
    }
    .sd-btn-primary:hover { transform: scale(1.05); box-shadow: 0 8px 24px rgba(45,212,191,0.3); }
    .sd-btn-ghost {
        display: inline-flex; align-items: center; gap: 8px;
        border: 1px solid rgba(255,255,255,0.15); color: #dee1f7;
        font-weight: 700; padding: 14px 28px; border-radius: 999px;
        background: transparent; transition: all 0.2s; cursor: pointer;
        font-family: inherit; text-decoration: none; font-size: 0.9rem;
    }
    .sd-btn-ghost:hover { background: rgba(255,255,255,0.05); }

    /* ═══ STAT CARDS ═══ */
    .sd-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 24px; }
    .sd-stat {
        background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 18px;
        padding: 22px; display: flex; align-items: center; justify-content: space-between;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .sd-stat:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.3); }
    .sd-stat-label { color: #94a3b8; font-size: 0.85rem; margin-bottom: 4px; }
    .sd-stat-value { font-size: 1.8rem; font-weight: 900; color: #dee1f7; line-height: 1; }
    .sd-stat-trend { font-size: 0.72rem; display: flex; align-items: center; gap: 2px; margin-top: 4px; }
    .sd-trend-up { color: #34d399; }
    .sd-trend-flat { color: #94a3b8; }
    .sd-stat-icon {
        width: 56px; height: 56px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center;
    }
    .sd-stat-icon .material-symbols-outlined { font-size: 1.6rem; font-variation-settings: 'FILL' 1; }
    .sd-icon-indigo { background: rgba(99,102,241,0.15); color: #818cf8; }
    .sd-icon-violet { background: rgba(139,92,246,0.15); color: #a78bfa; }
    .sd-icon-emerald { background: rgba(16,185,129,0.15); color: #34d399; }
    .sd-icon-cyan { background: rgba(6,182,212,0.15); color: #22d3ee; }

    /* ═══ ACTIVITY CARDS ═══ */
    .sd-activity { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .sd-activity-card {
        background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.05); border-radius: 16px;
        padding: 18px; display: flex; align-items: center; gap: 14px;
        text-decoration: none; color: inherit; transition: background 0.2s;
    }
    .sd-activity-card:hover { background: rgba(255,255,255,0.06); }
    .sd-act-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sd-act-title { font-size: 0.75rem; color: #94a3b8; margin-bottom: 2px; }
    .sd-act-value { font-size: 1.1rem; font-weight: 700; color: #dee1f7; }
    .sd-act-badge { font-size: 0.6rem; padding: 2px 8px; border-radius: 999px; font-weight: 700; margin-inline-start: 6px; }

    /* Progress Ring */
    .sd-ring-wrap { position: relative; width: 48px; height: 48px; flex-shrink: 0; }
    .sd-ring-wrap svg { width: 100%; height: 100%; }
    .sd-ring-bg { fill: none; stroke: rgba(255,255,255,0.08); stroke-width: 3; }
    .sd-ring-fill { fill: none; stroke-width: 3; stroke-linecap: round; transition: stroke-dashoffset 1s ease; transform: rotate(-90deg); transform-origin: center; }
    .sd-ring-text {
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        font-size: 0.6rem; font-weight: 800; color: #dee1f7;
    }

    /* ═══ TWO COLUMN PANELS ═══ */
    .sd-two-col { display: grid; grid-template-columns: 1fr; gap: 24px; margin-bottom: 24px; }
    @media(min-width: 1024px) { .sd-two-col { grid-template-columns: 1fr 1fr; } }
    .sd-panel {
        background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 18px; padding: 24px;
    }
    .sd-panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .sd-panel-title { font-weight: 800; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; color: #dee1f7; }
    .sd-panel-link { color: #2dd4bf; font-size: 0.85rem; font-weight: 600; text-decoration: none; }
    .sd-panel-link:hover { text-decoration: underline; }

    /* Student Row */
    .sd-student-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 12px; border-radius: 14px; background: rgba(255,255,255,0.03);
        margin-bottom: 8px; transition: background 0.2s;
    }
    .sd-student-row:hover { background: rgba(255,255,255,0.07); }
    .sd-student-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.75rem; flex-shrink: 0;
    }
    .sd-av-1 { background: rgba(71,85,105,0.6); color: #94a3b8; }
    .sd-av-2 { background: rgba(45,212,191,0.15); color: #2dd4bf; }
    .sd-av-3 { background: rgba(251,191,36,0.15); color: #fbbf24; }
    .sd-av-4 { background: rgba(139,92,246,0.15); color: #a78bfa; }
    .sd-av-5 { background: rgba(99,102,241,0.15); color: #818cf8; }
    .sd-student-info { flex: 1; margin-inline-start: 12px; }
    .sd-student-name { font-weight: 700; font-size: 0.88rem; color: #dee1f7; }
    .sd-student-class { font-size: 0.75rem; color: #94a3b8; }
    .sd-student-date { font-size: 0.72rem; color: #64748b; white-space: nowrap; }

    /* Event Timeline */
    .sd-timeline { position: relative; padding-inline-start: 24px; }
    .sd-timeline::before {
        content: ''; position: absolute; top: 8px; bottom: 8px;
        {{ app()->getLocale() == 'ar' ? 'right: 8px' : 'left: 8px' }};
        width: 1px; background: rgba(255,255,255,0.08);
    }
    .sd-event { position: relative; margin-bottom: 20px; }
    .sd-event:last-child { margin-bottom: 0; }
    .sd-event-dot {
        position: absolute;
        {{ app()->getLocale() == 'ar' ? 'right: -20px' : 'left: -20px' }};
        top: 4px; width: 12px; height: 12px; border-radius: 50%;
        border: 3px solid #0e1322;
    }
    .sd-event-title { font-weight: 700; font-size: 0.88rem; margin-bottom: 2px; }
    .sd-event-date { font-size: 0.72rem; color: #94a3b8; margin-bottom: 4px; }
    .sd-event-desc { font-size: 0.78rem; color: #bacac5; line-height: 1.6; }

    /* Empty State */
    .sd-empty { text-align: center; padding: 30px 10px; color: #64748b; }
    .sd-empty .material-symbols-outlined { font-size: 2rem; margin-bottom: 8px; opacity: 0.4; }
    .sd-empty p { font-size: 0.85rem; }

    /* ═══ TOP CLASSES ═══ */
    .sd-progress-section {
        background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 18px;
        padding: 24px; margin-bottom: 24px;
    }
    .sd-progress-header { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
    .sd-progress-header h3 { font-weight: 800; font-size: 1.05rem; color: #dee1f7; }
    .sd-progress-item { margin-bottom: 18px; }
    .sd-progress-item:last-child { margin-bottom: 0; }
    .sd-progress-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .sd-progress-label { font-weight: 700; font-size: 0.85rem; color: #dee1f7; }
    .sd-progress-pct { font-size: 0.75rem; font-weight: 800; }
    .sd-progress-track { width: 100%; height: 8px; background: rgba(255,255,255,0.05); border-radius: 999px; overflow: hidden; }
    .sd-progress-fill { height: 100%; border-radius: 999px; transition: width 1s ease 0.4s; width: 0; }

    /* ═══ QUICK LINKS ═══ */
    .sd-quick-title { font-weight: 800; font-size: 1.05rem; color: #dee1f7; margin-bottom: 16px; padding-inline-start: 4px; }
    .sd-quick-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 16px; }
    .sd-quick-item {
        background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.05); border-radius: 18px;
        padding: 22px 16px; text-align: center; text-decoration: none; color: #dee1f7;
        transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 10px;
    }
    .sd-quick-item:hover { background: rgba(255,255,255,0.08); transform: translateY(-2px); }
    .sd-quick-icon {
        width: 48px; height: 48px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; transition: transform 0.3s;
    }
    .sd-quick-item:hover .sd-quick-icon { transform: scale(1.1); }
    .sd-quick-item span:last-child { font-size: 0.82rem; font-weight: 700; }

    /* Stagger animation */
    .sd-stagger { opacity: 0; transform: translateY(16px); }
</style>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<div class="sd">

    {{-- ═══════════════════════════════════════════════════════════════
         1. HERO — Welcome Section
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="sd-hero">
        <div class="sd-hero-inner">
            <div>
                <div class="sd-hero-meta">
                    <span class="sd-hero-badge">
                        <span class="dot"></span>
                        {{ __('System Online') }}
                    </span>
                    <span class="sd-hero-date">
                        {{ now()->locale(app()->getLocale())->translatedFormat('l، d F Y') }}
                    </span>
                </div>
                <h2>
                    {{ __('Welcome') }}{{ app()->getLocale() == 'ar' ? '، ' : ', ' }}{{ Auth::user()->{'full_name_'.app()->getLocale()} ?? Auth::user()->name }} 👋
                </h2>
                <p>{{ __('إليك لمحة سريعة عما يحدث في مدرستك اليوم.') }}</p>
            </div>
            <div class="sd-hero-actions">
                <a href="{{ route('admin.students.create') }}" class="sd-btn-primary">
                    <i class="fas fa-user-plus" style="font-size:1.1rem;"></i>
                    {{ __('Add Student') }}
                </a>
                <a href="{{ route('admin.classes.index') }}" class="sd-btn-ghost">
                    {{ __('Classes') }}
                </a>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         2. STAT CARDS — Main Metrics
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="sd-stats">
        {{-- الطلاب --}}
        <div class="sd-stat sd-stagger">
            <div>
                <p class="sd-stat-label">{{ __('Students') }}</p>
                <h3 class="sd-stat-value sd-counter" data-target="{{ $stats['students_count'] ?? 0 }}">0</h3>
                @if(($stats['new_students_week'] ?? 0) > 0)
                    <span class="sd-stat-trend sd-trend-up">
                        <i class="fas fa-arrow-up" style="font-size:0.75rem;"></i>
                        +{{ $stats['new_students_week'] }} {{ __('this week') }}
                    </span>
                @else
                    <span class="sd-stat-trend sd-trend-flat">
                        <i class="fas fa-minus" style="font-size:0.75rem;"></i>
                        {{ __('stable') }}
                    </span>
                @endif
            </div>
            <div class="sd-stat-icon sd-icon-indigo">
                <i class="fas fa-users"></i>
            </div>
        </div>
        {{-- المعلمون --}}
        <div class="sd-stat sd-stagger">
            <div>
                <p class="sd-stat-label">{{ __('Teachers') }}</p>
                <h3 class="sd-stat-value sd-counter" data-target="{{ $stats['teachers_count'] ?? 0 }}">0</h3>
                <span class="sd-stat-trend sd-trend-flat">
                    <i class="fas fa-minus" style="font-size:0.75rem;"></i>
                    {{ __('stable') }}
                </span>
            </div>
            <div class="sd-stat-icon sd-icon-violet">
                <i class="fas fa-school"></i>
            </div>
        </div>
        {{-- الفصول --}}
        <div class="sd-stat sd-stagger">
            <div>
                <p class="sd-stat-label">{{ __('Classes') }}</p>
                <h3 class="sd-stat-value sd-counter" data-target="{{ $stats['classes_count'] ?? 0 }}">0</h3>
                <span class="sd-stat-trend sd-trend-flat">
                    <i class="fas fa-minus" style="font-size:0.75rem;"></i>
                    {{ __('stable') }}
                </span>
            </div>
            <div class="sd-stat-icon sd-icon-emerald">
                <i class="fas fa-chalkboard"></i>
            </div>
        </div>
        {{-- أولياء الأمور --}}
        <div class="sd-stat sd-stagger">
            <div>
                <p class="sd-stat-label">{{ __('Parents') }}</p>
                <h3 class="sd-stat-value sd-counter" data-target="{{ $stats['parents_count'] ?? 0 }}">0</h3>
                @if(($stats['new_parents_week'] ?? 0) > 0)
                    <span class="sd-stat-trend sd-trend-up">
                        <i class="fas fa-arrow-up" style="font-size:0.75rem;"></i>
                        +{{ $stats['new_parents_week'] }} {{ __('this week') }}
                    </span>
                @else
                    <span class="sd-stat-trend sd-trend-flat">
                        <i class="fas fa-minus" style="font-size:0.75rem;"></i>
                        {{ __('stable') }}
                    </span>
                @endif
            </div>
            <div class="sd-stat-icon sd-icon-cyan">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         3. ACTIVITY CARDS — Smart Summary
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="sd-activity">
        {{-- طلبات الإجازة المعلقة --}}
        <a href="{{ route('admin.leave-requests.index') }}" class="sd-activity-card sd-stagger">
            <div class="sd-act-icon" style="background:rgba(245,158,11,0.15); color:#f59e0b;">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <p class="sd-act-title">{{ __('Leave Requests') }}</p>
                <div style="display:flex; align-items:center;">
                    <span class="sd-act-value">{{ $stats['pending_leaves'] ?? 0 }}</span>
                    @if(($stats['pending_leaves'] ?? 0) > 0)
                        <span class="sd-act-badge" style="background:rgba(245,158,11,0.15); color:#f59e0b; border:1px solid rgba(245,158,11,0.3);">{{ __('Pending') }}</span>
                    @endif
                </div>
            </div>
        </a>
        {{-- الخطط الأسبوعية --}}
        <a href="{{ route('admin.weekly-plans.index') }}" class="sd-activity-card sd-stagger">
            <div class="sd-act-icon" style="background:rgba(59,130,246,0.15); color:#3b82f6;">
                <i class="fas fa-clipboard"></i>
            </div>
            <div>
                <p class="sd-act-title">{{ __('Weekly Plans') }}</p>
                <div style="display:flex; align-items:center;">
                    <span class="sd-act-value">{{ $stats['pending_plans'] ?? 0 }}</span>
                    @if(($stats['pending_plans'] ?? 0) > 0)
                        <span class="sd-act-badge" style="background:rgba(59,130,246,0.15); color:#3b82f6; border:1px solid rgba(59,130,246,0.3);">{{ __('submitted') }}</span>
                    @endif
                </div>
            </div>
        </a>
        {{-- غياب اليوم --}}
        <div class="sd-activity-card sd-stagger">
            <div class="sd-act-icon" style="background:rgba(244,63,94,0.15); color:#fb7185;">
                <i class="fas fa-user-times"></i>
            </div>
            <div>
                <p class="sd-act-title">{{ __('Absent Today') }}</p>
                <span class="sd-act-value">{{ ($stats['today_student_absent'] ?? 0) + ($stats['today_teacher_absent'] ?? 0) }}</span>
                <span style="font-size:0.72rem; color:#94a3b8; display:block;">
                    {{ $stats['today_student_absent'] ?? 0 }} {{ __('Students') }} · {{ $stats['today_teacher_absent'] ?? 0 }} {{ __('Teachers') }}
                </span>
            </div>
        </div>
        {{-- نسبة الحضور --}}
        <div class="sd-activity-card sd-stagger">
            <div class="sd-ring-wrap" data-pct="{{ $attendanceRate ?? 0 }}">
                <svg viewBox="0 0 36 36">
                    <circle class="sd-ring-bg" cx="18" cy="18" r="16"/>
                    <circle class="sd-ring-fill" cx="18" cy="18" r="16"
                            stroke="{{ ($attendanceRate ?? 0) >= 80 ? '#2dd4bf' : (($attendanceRate ?? 0) >= 50 ? '#f59e0b' : '#ef4444') }}"
                            stroke-dasharray="100"
                            stroke-dashoffset="100"/>
                </svg>
                <span class="sd-ring-text">{{ $attendanceRate ?? 0 }}%</span>
            </div>
            <div>
                <p class="sd-act-title">{{ __('Attendance') }} {{ __('Today') }}</p>
                <span class="sd-act-value" style="font-size:0.95rem; color: {{ ($attendanceRate ?? 0) >= 80 ? '#2dd4bf' : '#f59e0b' }};">
                    {{ ($attendanceRate ?? 0) >= 80 ? __('ممتاز') : __('يحتاج متابعة') }}
                </span>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         4. TWO-COLUMN — Recent Enrollments + Upcoming Events
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="sd-two-col">
        {{-- التسجيلات الحديثة --}}
        <div class="sd-panel">
            <div class="sd-panel-header">
                <h4 class="sd-panel-title">
                    <i class="fas fa-user-plus" style="color: #2dd4bf;"></i>
                    {{ __('Recent Enrollments') }}
                </h4>
                <span class="sd-panel-link">{{ __('this week') }}</span>
            </div>
            @forelse(($recentStudents ?? collect()) as $idx => $student)
                <div class="sd-student-row">
                    <div style="display:flex; align-items:center;">
                        <div class="sd-student-avatar sd-av-{{ ($idx % 5) + 1 }}">
                            {{ mb_substr($student->{'full_name_'.app()->getLocale()} ?? $student->user->name ?? '?', 0, 2) }}
                        </div>
                        <div class="sd-student-info">
                            <div class="sd-student-name">{{ $student->{'full_name_'.app()->getLocale()} ?? $student->user->name ?? '-' }}</div>
                            <div class="sd-student-class">{{ $student->schoolClass->{'name_' . app()->getLocale()} ?? '-' }}</div>
                        </div>
                    </div>
                    <span class="sd-student-date">{{ $student->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <div class="sd-empty">
                    <i class="fas fa-inbox"></i>
                    <p>{{ __('No recent enrollments') }}</p>
                </div>
            @endforelse
        </div>

        {{-- الفعاليات القادمة --}}
        <div class="sd-panel">
            <div class="sd-panel-header">
                <h4 class="sd-panel-title">
                    <i class="fas fa-calendar-alt" style="color: #fbbf24;"></i>
                    {{ __('Upcoming Events') }}
                </h4>
            </div>
            <div class="sd-timeline">
                @php $eventColors = ['#2dd4bf', '#ffc640', '#818cf8', '#fb7185', '#22d3ee']; @endphp
                @forelse(($upcomingEvents ?? collect()) as $eIdx => $event)
                    <div class="sd-event">
                        <div class="sd-event-dot" style="background: {{ $eventColors[$eIdx % 5] }};"></div>
                        <div class="sd-event-title" style="color: {{ $eventColors[$eIdx % 5] }};">
                            {{ $event->{'title_' . app()->getLocale()} ?? $event->title_ar ?? $event->title ?? '-' }}
                        </div>
                        <div class="sd-event-date">
                            {{ \Carbon\Carbon::parse($event->start_date)->locale(app()->getLocale())->translatedFormat('l، d M Y') }}
                        </div>
                    </div>
                @empty
                    <div class="sd-empty">
                        <i class="fas fa-calendar-times"></i>
                        <p>{{ __('No upcoming events') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         5. TOP CLASSES — Progress Bars
         ═══════════════════════════════════════════════════════════════ --}}
    @if(!empty($topClasses) && count($topClasses) > 0)
    <div class="sd-progress-section">
        <div class="sd-progress-header">
            <i class="fas fa-trophy" style="color:#ffc640; font-variation-settings:'FILL' 1;"></i>
            <h3>{{ __('Top Performing Classes') }}</h3>
        </div>
        @php
            $maxAvg = $topClasses->max('avg_grade') ?: 100;
            $barColors = ['#2dd4bf', '#fbbf24', '#818cf8', '#fb7185', '#22d3ee', '#34d399'];
        @endphp
        @foreach($topClasses as $idx => $cls)
            <div class="sd-progress-item">
                <div class="sd-progress-top">
                    <span class="sd-progress-label">{{ $cls->name }}</span>
                    <span class="sd-progress-pct" style="color: {{ $barColors[$idx % 6] }};">{{ $cls->avg_grade }}</span>
                </div>
                <div class="sd-progress-track">
                    <div class="sd-progress-fill" data-width="{{ round(($cls->avg_grade / $maxAvg) * 100) }}" style="background: {{ $barColors[$idx % 6] }};"></div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════════
         6. QUICK LINKS — Navigation Shortcuts
         ═══════════════════════════════════════════════════════════════ --}}
    <div>
        <h3 class="sd-quick-title">{{ __('روابط سريعة') }}</h3>
        <div class="sd-quick-grid">
            <a href="{{ route('admin.attendance.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(45,212,191,0.1);">
                    <i class="fas fa-user-check" style="color:#2dd4bf;"></i>
                </div>
                <span>{{ __('Attendance') }}</span>
            </a>
            <a href="{{ route('admin.grades.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(245,158,11,0.1);">
                    <i class="fas fa-star" style="color:#f59e0b;"></i>
                </div>
                <span>{{ __('Grades') }}</span>
            </a>
            <a href="{{ route('admin.timetable.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(59,130,246,0.1);">
                    <i class="fas fa-calendar-alt" style="color:#3b82f6;"></i>
                </div>
                <span>{{ __('Timetable') }}</span>
            </a>
            <a href="{{ route('admin.teacher-subjects.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(99,102,241,0.1);">
                    <i class="fas fa-link" style="color:#818cf8;"></i>
                </div>
                <span>{{ __('Teacher Subjects') }}</span>
            </a>
            <a href="{{ route('admin.homework.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(244,63,94,0.1);">
                    <i class="fas fa-tasks" style="color:#fb7185;"></i>
                </div>
                <span>{{ __('Homework') }}</span>
            </a>
            <a href="{{ route('admin.exams.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(168,85,247,0.1);">
                    <i class="fas fa-question-circle" style="color:#a855f7;"></i>
                </div>
                <span>{{ __('Exam Schedule') }}</span>
            </a>
            <a href="{{ route('admin.library.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(16,185,129,0.1);">
                    <i class="fas fa-book" style="color:#10b981;"></i>
                </div>
                <span>{{ __('Library') }}</span>
            </a>
            <a href="{{ route('messages.index') }}" class="sd-quick-item sd-stagger">
                <div class="sd-quick-icon" style="background:rgba(6,182,212,0.1);">
                    <i class="fas fa-comment" style="color:#06b6d4;"></i>
                </div>
                <span>{{ __('الرسائل') }}</span>
            </a>
        </div>
    </div>

</div>

{{-- ═══ Animations & Interactions JS ═══ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ── Animated Counters ──
    const counters = document.querySelectorAll('.sd-counter');
    const animateCounter = (el) => {
        const target = parseInt(el.dataset.target) || 0;
        if (target === 0) { el.textContent = '0'; return; }
        let current = 0;
        const duration = 1200;
        const step = Math.max(1, Math.ceil(target / (duration / 25)));
        const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = current.toLocaleString();
        }, 25);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) { animateCounter(entry.target); observer.unobserve(entry.target); }
            });
        }, { threshold: 0.3 });
        counters.forEach(c => observer.observe(c));
    } else { counters.forEach(animateCounter); }

    // ── Progress Bars Animation ──
    setTimeout(() => {
        document.querySelectorAll('.sd-progress-fill').forEach(bar => {
            bar.style.width = (bar.dataset.width || 0) + '%';
        });
    }, 400);

    // ── SVG Progress Rings ──
    document.querySelectorAll('.sd-ring-wrap').forEach(wrap => {
        const pct = parseInt(wrap.dataset.pct) || 0;
        const circle = wrap.querySelector('.sd-ring-fill');
        if (!circle) return;
        const offset = 100 - pct;
        setTimeout(() => { circle.style.strokeDashoffset = offset; }, 500);
    });

    // ── Stagger animation ──
    document.querySelectorAll('.sd-stagger').forEach((el, i) => {
        setTimeout(() => {
            el.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 80 + i * 60);
    });
});
</script>
@endsection
