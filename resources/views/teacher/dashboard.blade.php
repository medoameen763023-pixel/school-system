{{--
    لوحة تحكم المعلم (Teacher Dashboard Ultra)
    تصميم فاخر متوافق مع dashboard-ultra.css
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-chalkboard-teacher"></i> {{ __('Teacher Dashboard') }}
@endsection

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard-ultra.css') }}">

<div class="dashboard-ultra">

    {{-- 1. HERO --}}
    <div class="du-hero">
        <div class="du-hero-text">
            <h1>
                {{ __('Welcome') }}{{ app()->getLocale() == 'ar' ? '، ' : ', ' }}{{ auth()->user()->{'full_name_'.app()->getLocale()} ?? auth()->user()->name }}
                <span class="du-wave">👋</span>
            </h1>
            <div class="du-hero-meta">
                <span class="du-hero-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ now()->locale(app()->getLocale())->translatedFormat('l، d F Y') }}
                </span>
                <span class="du-status-badge">
                    <span class="du-status-dot"></span> {{ __('System Online') }}
                </span>
            </div>
        </div>
        <div class="du-hero-actions">
            <a href="{{ route('teacher.attendance.index') }}" class="du-btn-primary">
                <i class="fas fa-user-check"></i> {{ __('Mark Attendance') }}
            </a>
            <a href="{{ route('teacher.homework.create') }}" class="du-btn-ghost">
                <i class="fas fa-book-open"></i> {{ __('Add Homework') }}
            </a>
        </div>
    </div>

    {{-- 2. STAT CARDS --}}
    <div class="du-stats-grid">
        <div class="du-stat" onclick="window.location='{{ route('teacher.timetable.index') }}'" style="cursor:pointer;">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Classes') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['classes_count'] ?? 0 }}">0</h3>
                <span class="du-stat-trend du-trend-flat"><i class="fas fa-minus"></i> {{ __('stable') }}</span>
            </div>
            <div class="du-stat-icon du-icon-indigo"><i class="fas fa-chalkboard"></i></div>
        </div>
        <div class="du-stat">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Subjects') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['subjects_count'] ?? 0 }}">0</h3>
                <span class="du-stat-trend du-trend-flat"><i class="fas fa-minus"></i> {{ __('stable') }}</span>
            </div>
            <div class="du-stat-icon du-icon-emerald"><i class="fas fa-book"></i></div>
        </div>
        <div class="du-stat" onclick="window.location='{{ route('teacher.homework.index') }}'" style="cursor:pointer;">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Homework') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['homework_count'] ?? 0 }}">0</h3>
                <span class="du-stat-trend du-trend-flat"><i class="fas fa-minus"></i> {{ __('stable') }}</span>
            </div>
            <div class="du-stat-icon du-icon-amber"><i class="fas fa-edit"></i></div>
        </div>
        <div class="du-stat" onclick="window.location='{{ route('teacher.quizzes.index') }}'" style="cursor:pointer;">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Quizzes') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['quizzes_count'] ?? 0 }}">0</h3>
                <span class="du-stat-trend du-trend-flat"><i class="fas fa-minus"></i> {{ __('stable') }}</span>
            </div>
            <div class="du-stat-icon du-icon-cyan"><i class="fas fa-question-circle"></i></div>
        </div>
    </div>

    {{-- 3. ACTIVITY CARDS --}}
    <div class="du-activity-grid" style="grid-template-columns: repeat(2, 1fr);">
        <a href="{{ route('teacher.weekly-plans.index') }}" class="du-activity-card">
            <div class="du-activity-icon du-icon-amber"><i class="fas fa-tasks"></i></div>
            <div class="du-activity-body">
                <p class="du-activity-title">{{ __('Draft Plans') }}</p>
                <h4 class="du-activity-value">{{ $stats['pending_plans'] ?? 0 }}</h4>
                @if(($stats['pending_plans'] ?? 0) > 0)
                    <span class="du-activity-badge du-badge-warn"><i class="fas fa-pencil-alt"></i> {{ __('draft') }}</span>
                @endif
            </div>
        </a>
        <a href="{{ route('teacher.leave-requests.index') }}" class="du-activity-card">
            <div class="du-activity-icon du-icon-red"><i class="fas fa-hourglass-half"></i></div>
            <div class="du-activity-body">
                <p class="du-activity-title">{{ __('Leave Requests') }}</p>
                <h4 class="du-activity-value">{{ $stats['pending_leaves'] ?? 0 }}</h4>
                @if(($stats['pending_leaves'] ?? 0) > 0)
                    <span class="du-activity-badge du-badge-danger"><i class="fas fa-clock"></i> {{ __('Pending') }}</span>
                @endif
            </div>
        </a>
    </div>

    {{-- 4. ANNOUNCEMENTS --}}
    <div class="du-panel">
        <div class="du-panel-header">
            <h3 class="du-panel-title"><i class="fas fa-bullhorn"></i> {{ __('Announcements') }}</h3>
            <span class="du-panel-badge">{{ count($announcements ?? []) }}</span>
        </div>
        <div class="du-panel-body">
            @forelse(($announcements ?? collect()) as $ann)
                <div class="du-event-row">
                    <div class="du-event-dot" style="{{ ($ann->priority ?? '') == 'urgent' ? 'background:#ef4444; box-shadow:0 0 0 3px rgba(239,68,68,0.15);' : '' }}"></div>
                    <div class="du-event-info" style="flex:1;">
                        <p class="du-event-title" style="display:flex; align-items:center; gap:8px;">
                            {{ $ann->title }}
                            @if(($ann->priority ?? '') == 'urgent')
                                <span style="background:rgba(239,68,68,0.1); color:#ef4444; font-size:0.68rem; font-weight:700; padding:2px 8px; border-radius:6px;">{{ __('Urgent') }}</span>
                            @endif
                        </p>
                        <span class="du-event-date"><i class="far fa-clock"></i> {{ $ann->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <div class="du-empty">
                    <i class="fas fa-bullhorn"></i>
                    <p>{{ __('No data available') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- 5. QUICK LINKS --}}
    <div class="du-quick-section">
        <h3 class="du-section-title"><i class="fas fa-bolt"></i> {{ __('روابط سريعة') }}</h3>
        <div class="du-quick-grid">
            <a href="{{ route('teacher.attendance.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-emerald"><i class="fas fa-user-check"></i></div>
                <span>{{ __('Mark Attendance') }}</span>
            </a>
            <a href="{{ route('teacher.grades.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-amber"><i class="fas fa-star"></i></div>
                <span>{{ __('Enter Grades') }}</span>
            </a>
            <a href="{{ route('teacher.timetable.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-indigo"><i class="fas fa-calendar-alt"></i></div>
                <span>{{ __('Timetable') }}</span>
            </a>
            <a href="{{ route('teacher.behavior.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-rose"><i class="fas fa-user-shield"></i></div>
                <span>{{ __('Record Behavior') }}</span>
            </a>
            <a href="{{ route('teacher.quizzes.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-violet"><i class="fas fa-plus-circle"></i></div>
                <span>{{ __('Add Quiz') }}</span>
            </a>
            <a href="{{ route('teacher.files.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-cyan"><i class="fas fa-file-upload"></i></div>
                <span>{{ __('Upload File') }}</span>
            </a>
            <a href="{{ route('teacher.daily-reports.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-rose"><i class="fas fa-chart-line"></i></div>
                <span>{{ __('Daily Reports') }}</span>
            </a>
            <a href="{{ route('messages.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-blue"><i class="fas fa-envelope"></i></div>
                <span>{{ __('الرسائل') }}</span>
            </a>
            <a href="{{ route('teacher.weekly-plans.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-teal"><i class="fas fa-tasks"></i></div>
                <span>{{ __('Weekly Plans') }}</span>
            </a>
            <a href="{{ route('teacher.homework.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-violet"><i class="fas fa-book-open"></i></div>
                <span>{{ __('Add Homework') }}</span>
            </a>
            <a href="{{ route('teacher.leave-requests.create') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-amber"><i class="fas fa-plane-departure"></i></div>
                <span>{{ __('Leave Request') }}</span>
            </a>
            <a href="{{ route('teacher.salaries.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-emerald"><i class="fas fa-money-check-alt"></i></div>
                <span>{{ __('My Salary') }}</span>
            </a>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.du-counter').forEach(el => {
        const target = parseInt(el.dataset.target) || 0;
        if (target === 0) { el.textContent = '0'; return; }
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 48));
        const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = current;
        }, 25);
    });
    document.querySelectorAll('.du-stats-grid .du-stat, .du-activity-grid .du-activity-card, .du-quick-grid .du-quick-item').forEach((el, i) => {
        el.style.opacity = '0'; el.style.transform = 'translateY(16px)';
        setTimeout(() => { el.style.transition = 'all 0.45s cubic-bezier(0.4,0,0.2,1)'; el.style.opacity = '1'; el.style.transform = 'translateY(0)'; }, 80 + i * 60);
    });
});
</script>
@endsection
