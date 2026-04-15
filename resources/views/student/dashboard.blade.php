{{--
    لوحة تحكم الطالب (Student Dashboard Ultra)
    تصميم فاخر متوافق مع dashboard-ultra.css
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-user-graduate"></i> {{ __('Student Dashboard') }}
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
                    <i class="fas fa-school"></i>
                    {{ __('Class') }}: <strong>{{ $className }}</strong>
                    &nbsp;·&nbsp;
                    {{ __('Section') }}: <strong>{{ $sectionName }}</strong>
                </span>
                <span class="du-hero-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ now()->locale(app()->getLocale())->translatedFormat('l، d F Y') }}
                </span>
                <span class="du-status-badge">
                    <span class="du-status-dot"></span> {{ __('System Online') }}
                </span>
            </div>
        </div>
    </div>

    {{-- 2. STAT CARDS --}}
    <div class="du-stats-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="du-stat" onclick="window.location='{{ route('student.grades.index') }}'" style="cursor:pointer;">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Grades') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['grades_count'] ?? 0 }}">0</h3>
                <span class="du-stat-trend du-trend-flat"><i class="fas fa-star"></i> {{ __('Grades') }}</span>
            </div>
            <div class="du-stat-icon du-icon-indigo"><i class="fas fa-star"></i></div>
        </div>
        <div class="du-stat" onclick="window.location='{{ route('student.homework.index') }}'" style="cursor:pointer;">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Homework') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['pending_homework'] ?? 0 }}">0</h3>
                @if(($stats['pending_homework'] ?? 0) > 0)
                    <span class="du-stat-trend du-trend-up"><i class="fas fa-arrow-up"></i> {{ __('Pending') }}</span>
                @else
                    <span class="du-stat-trend du-trend-flat"><i class="fas fa-check"></i> {{ __('completed') }}</span>
                @endif
            </div>
            <div class="du-stat-icon du-icon-emerald"><i class="fas fa-edit"></i></div>
        </div>
        <div class="du-stat" onclick="window.location='{{ route('student.quizzes.index') }}'" style="cursor:pointer;">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Quizzes') }}</p>
                <h3 class="du-stat-value du-counter" data-target="{{ $stats['quizzes_count'] ?? 0 }}">0</h3>
                @if(($stats['quizzes_count'] ?? 0) > 0)
                    <span class="du-stat-trend du-trend-up"><i class="fas fa-arrow-up"></i> {{ __('available') }}</span>
                @else
                    <span class="du-stat-trend du-trend-flat"><i class="fas fa-check"></i> {{ __('completed') }}</span>
                @endif
            </div>
            <div class="du-stat-icon du-icon-violet"><i class="fas fa-question-circle"></i></div>
        </div>
    </div>

    {{-- 3. TWO-COLUMN — Homework + Quizzes --}}
    <div class="du-two-col">
        {{-- الواجبات القادمة --}}
        <div class="du-panel">
            <div class="du-panel-header">
                <h3 class="du-panel-title"><i class="fas fa-edit"></i> {{ __('Upcoming Homework') }}</h3>
                <span class="du-panel-badge">{{ count($upcomingHomework ?? []) }}</span>
            </div>
            <div class="du-panel-body">
                @forelse(($upcomingHomework ?? collect()) as $idx => $hw)
                    <div class="du-student-row">
                        <div class="du-student-avatar du-avatar-{{ ($idx % 5) + 1 }}">
                            <i class="fas fa-file-alt" style="font-size:0.8rem;"></i>
                        </div>
                        <div class="du-student-info">
                            <p class="du-student-name">{{ $hw->title }}</p>
                            <p class="du-student-class">{{ $hw->subject->{'name_'.app()->getLocale()} ?? '' }}</p>
                        </div>
                        <span class="du-activity-badge du-badge-warn" style="font-size:0.68rem;">{{ $hw->due_date?->format('m/d') }}</span>
                    </div>
                @empty
                    <div class="du-empty">
                        <i class="fas fa-check-circle"></i>
                        <p>{{ __('No data available') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- الاختبارات المتاحة --}}
        <div class="du-panel">
            <div class="du-panel-header">
                <h3 class="du-panel-title"><i class="fas fa-question-circle"></i> {{ __('Available Quizzes') }}</h3>
                <span class="du-panel-badge">{{ count($availableQuizzes ?? []) }}</span>
            </div>
            <div class="du-panel-body">
                @forelse(($availableQuizzes ?? collect()) as $idx => $q)
                    <div class="du-student-row">
                        <div class="du-student-avatar du-avatar-{{ (($idx + 2) % 5) + 1 }}">
                            <i class="fas fa-question" style="font-size:0.8rem;"></i>
                        </div>
                        <div class="du-student-info">
                            <p class="du-student-name">{{ $q->title }}</p>
                            <p class="du-student-class">{{ $q->subject->{'name_'.app()->getLocale()} ?? '' }} — {{ $q->time_limit }} {{ __('Minutes') }}</p>
                        </div>
                        <a href="{{ route('student.quizzes.show', $q) }}" class="du-btn-primary" style="padding:6px 14px; font-size:0.75rem;">{{ __('Start') }}</a>
                    </div>
                @empty
                    <div class="du-empty">
                        <i class="fas fa-clipboard-check"></i>
                        <p>{{ __('No data available') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 4. ANNOUNCEMENTS --}}
    <div class="du-panel">
        <div class="du-panel-header">
            <h3 class="du-panel-title"><i class="fas fa-bullhorn"></i> {{ __('Announcements') }}</h3>
        </div>
        <div class="du-panel-body">
            @forelse(($announcements ?? collect()) as $ann)
                <div class="du-event-row">
                    <div class="du-event-dot" style="{{ ($ann->priority ?? '') == 'urgent' ? 'background:#ef4444; box-shadow:0 0 0 3px rgba(239,68,68,0.15);' : '' }}"></div>
                    <div class="du-event-info" style="flex:1;">
                        <p class="du-event-title">{{ $ann->title }}</p>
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
            <a href="{{ route('student.grades.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-amber"><i class="fas fa-star"></i></div>
                <span>{{ __('Grades') }}</span>
            </a>
            <a href="{{ route('student.timetable.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-indigo"><i class="fas fa-calendar-alt"></i></div>
                <span>{{ __('Timetable') }}</span>
            </a>
            <a href="{{ route('student.homework.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-emerald"><i class="fas fa-edit"></i></div>
                <span>{{ __('Homework') }}</span>
            </a>
            <a href="{{ route('student.quizzes.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-violet"><i class="fas fa-question-circle"></i></div>
                <span>{{ __('Quizzes') }}</span>
            </a>
            <a href="{{ route('student.exams.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-rose"><i class="fas fa-file-alt"></i></div>
                <span>{{ __('Exams') }}</span>
            </a>
            <a href="{{ route('student.library.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-cyan"><i class="fas fa-book-reader"></i></div>
                <span>{{ __('Library') }}</span>
            </a>
            <a href="{{ route('student.files.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-rose"><i class="fas fa-folder-open"></i></div>
                <span>{{ __('Files') }}</span>
            </a>
            <a href="{{ route('messages.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-blue"><i class="fas fa-envelope"></i></div>
                <span>{{ __('الرسائل') }}</span>
            </a>
            <a href="{{ route('student.transport.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-teal"><i class="fas fa-bus"></i></div>
                <span>{{ __('Transport') }}</span>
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
    document.querySelectorAll('.du-stats-grid .du-stat, .du-quick-grid .du-quick-item').forEach((el, i) => {
        el.style.opacity = '0'; el.style.transform = 'translateY(16px)';
        setTimeout(() => { el.style.transition = 'all 0.45s cubic-bezier(0.4,0,0.2,1)'; el.style.opacity = '1'; el.style.transform = 'translateY(0)'; }, 80 + i * 60);
    });
});
</script>
@endsection
