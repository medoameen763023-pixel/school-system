{{--
    لوحة تحكم ولي الأمر (Parent Dashboard Ultra)
    تصميم فاخر متوافق مع dashboard-ultra.css
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-users"></i> {{ __('Parent Dashboard') }}
@endsection

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard-ultra.css') }}">

<div class="dashboard-ultra">

    @if(isset($children) && $children->count())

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

        {{-- اختيار الطفل --}}
        @if($children->count() > 1)
        <div class="du-hero-actions" style="flex-wrap: wrap; gap: 8px;">
            @foreach($children as $ch)
                <a href="?child_id={{ $ch->id }}"
                   class="{{ $ch->id == $selectedChildId ? 'du-btn-primary' : 'du-btn-ghost' }}"
                   style="padding: 8px 16px; font-size: 0.82rem;">
                    <i class="fas {{ $ch->gender == 'female' ? 'fa-female' : 'fa-male' }}"></i>
                    {{ $ch->{'full_name_'.app()->getLocale()} }}
                </a>
            @endforeach
        </div>
        @endif
    </div>

    @if($child)
    {{-- 2. STUDENT INFO --}}
    <div class="du-stats-grid">
        <div class="du-stat">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Student Name') }}</p>
                <h3 class="du-stat-value" style="font-size:1.1rem; letter-spacing:0;">{{ $child->{'full_name_'.app()->getLocale()} }}</h3>
            </div>
            <div class="du-stat-icon du-icon-indigo"><i class="fas fa-user"></i></div>
        </div>
        <div class="du-stat">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Class') }}</p>
                <h3 class="du-stat-value" style="font-size:1.1rem; letter-spacing:0;">{{ $child->schoolClass->{'name_'.app()->getLocale()} ?? '-' }}</h3>
                <span class="du-stat-trend du-trend-flat"><i class="fas fa-layer-group"></i> {{ $child->section->section_name ?? '-' }}</span>
            </div>
            <div class="du-stat-icon du-icon-emerald"><i class="fas fa-chalkboard"></i></div>
        </div>
        <div class="du-stat">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Student ID') }}</p>
                <h3 class="du-stat-value" style="font-size:1.1rem; letter-spacing:0;">{{ $child->student_id }}</h3>
            </div>
            <div class="du-stat-icon du-icon-cyan"><i class="fas fa-id-badge"></i></div>
        </div>
        <div class="du-stat">
            <div class="du-stat-info">
                <p class="du-stat-label">{{ __('Gender') }}</p>
                <h3 class="du-stat-value" style="font-size:1.1rem; letter-spacing:0;">{{ __($child->gender ?? '-') }}</h3>
            </div>
            <div class="du-stat-icon du-icon-violet"><i class="fas {{ $child->gender == 'female' ? 'fa-venus' : 'fa-mars' }}"></i></div>
        </div>
    </div>

    {{-- 3. ACTIVITY CARDS --}}
    <div class="du-activity-grid">
        {{-- نسبة الحضور --}}
        <a href="{{ route('parent.attendance.index') }}" class="du-activity-card">
            <div class="du-progress-ring-wrap" data-pct="{{ round($attPercentage) }}">
                <svg width="52" height="52" viewBox="0 0 52 52">
                    <circle class="du-progress-ring-bg" cx="26" cy="26" r="22"/>
                    <circle class="du-progress-ring-fill" cx="26" cy="26" r="22"
                            stroke="{{ $attPercentage >= 80 ? '#10b981' : ($attPercentage >= 50 ? '#f59e0b' : '#ef4444') }}"
                            stroke-dasharray="138.23"
                            stroke-dashoffset="138.23"/>
                </svg>
                <span class="du-progress-ring-text">{{ round($attPercentage) }}%</span>
            </div>
            <div class="du-activity-body">
                <p class="du-activity-title">{{ __('Attendance Rate') }}</p>
                <h4 class="du-activity-value" style="font-size:1.1rem;">{{ round($attPercentage) }}%</h4>
            </div>
        </a>
        {{-- الدرجات الأخيرة --}}
        <a href="{{ route('parent.grades.index') }}" class="du-activity-card">
            <div class="du-activity-icon du-icon-blue"><i class="fas fa-star"></i></div>
            <div class="du-activity-body">
                <p class="du-activity-title">{{ __('Recent Grades') }}</p>
                <h4 class="du-activity-value">{{ $recentGrades->count() }}</h4>
                <span class="du-activity-badge du-badge-info"><i class="fas fa-chart-line"></i> {{ __('Grades') }}</span>
            </div>
        </a>
        {{-- أيام الغياب --}}
        <a href="{{ route('parent.attendance.index') }}" class="du-activity-card">
            <div class="du-activity-icon du-icon-red"><i class="fas fa-user-times"></i></div>
            <div class="du-activity-body">
                <p class="du-activity-title">{{ __('Absent Days') }}</p>
                <h4 class="du-activity-value">{{ $attendanceStats['absent'] ?? 0 }}</h4>
                @if(($attendanceStats['absent'] ?? 0) > 0)
                    <span class="du-activity-badge du-badge-danger"><i class="fas fa-exclamation-triangle"></i> {{ __('Absent Days') }}</span>
                @endif
            </div>
        </a>
        {{-- الواجبات القادمة --}}
        <a href="{{ route('parent.homework.index') }}" class="du-activity-card">
            <div class="du-activity-icon du-icon-amber"><i class="fas fa-edit"></i></div>
            <div class="du-activity-body">
                <p class="du-activity-title">{{ __('Upcoming Homework') }}</p>
                <h4 class="du-activity-value">{{ $upcomingHomework->count() }}</h4>
                @if($upcomingHomework->count() > 0)
                    <span class="du-activity-badge du-badge-warn"><i class="fas fa-clock"></i> {{ __('Pending') }}</span>
                @endif
            </div>
        </a>
    </div>

    {{-- 4. TWO-COLUMN — Grades + Homework --}}
    <div class="du-two-col">
        {{-- الدرجات الأخيرة --}}
        <div class="du-panel">
            <div class="du-panel-header">
                <h3 class="du-panel-title"><i class="fas fa-star"></i> {{ __('Recent Grades') }}</h3>
                <a href="{{ route('parent.grades.index') }}" class="du-panel-badge" style="text-decoration:none;">{{ __('View All') }}</a>
            </div>
            <div class="du-panel-body">
                @forelse($recentGrades as $idx => $g)
                    @php
                        $maxGrade = $g->max_grade ?: 100;
                        $pct = $maxGrade > 0 ? round(($g->grade / $maxGrade) * 100) : 0;
                        $color = $pct >= 90 ? '#10b981' : ($pct >= 70 ? '#3b82f6' : ($pct >= 50 ? '#f59e0b' : '#ef4444'));
                    @endphp
                    <div class="du-student-row">
                        <div class="du-student-avatar du-avatar-{{ ($idx % 5) + 1 }}">
                            <i class="fas fa-award" style="font-size:0.8rem;"></i>
                        </div>
                        <div class="du-student-info">
                            <p class="du-student-name">{{ $g->subject->{'name_'.app()->getLocale()} ?? '-' }}</p>
                            <p class="du-student-class">{{ __($g->exam_type ?? '-') }}</p>
                        </div>
                        <span style="color: {{ $color }}; font-weight: 800; font-size: 1rem;">{{ $g->grade }}/{{ $maxGrade }}</span>
                    </div>
                @empty
                    <div class="du-empty">
                        <i class="fas fa-folder-open"></i>
                        <p>{{ __('No data available') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- الواجبات القادمة --}}
        <div class="du-panel">
            <div class="du-panel-header">
                <h3 class="du-panel-title"><i class="fas fa-edit"></i> {{ __('Upcoming Homework') }}</h3>
                <a href="{{ route('parent.homework.index') }}" class="du-panel-badge" style="text-decoration:none;">{{ __('View All') }}</a>
            </div>
            <div class="du-panel-body">
                @forelse($upcomingHomework as $idx => $hw)
                    <div class="du-student-row">
                        <div class="du-student-avatar du-avatar-{{ (($idx + 2) % 5) + 1 }}">
                            <i class="fas fa-book-open" style="font-size:0.8rem;"></i>
                        </div>
                        <div class="du-student-info">
                            <p class="du-student-name">{{ $hw->title }}</p>
                            <p class="du-student-class">{{ $hw->subject->{'name_'.app()->getLocale()} ?? '-' }}</p>
                        </div>
                        <span class="du-activity-badge du-badge-warn" style="font-size:0.68rem;"><i class="fas fa-clock"></i> {{ $hw->due_date?->format('m/d') }}</span>
                    </div>
                @empty
                    <div class="du-empty">
                        <i class="fas fa-check-circle"></i>
                        <p>{{ __('No data available') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- 5. NOTIFICATIONS (إشعارات ولي الأمر) --}}
    @if(isset($parentNotifications) && $parentNotifications->count() > 0)
    <style>
        .notif-card { cursor: pointer; transition: all 0.2s ease; border: 1px solid transparent; padding: 12px; margin-bottom: 8px; border-radius: 12px; }
        .notif-card:hover { border-color: rgba(99,102,241,0.2); box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .notif-card.unread { background: rgba(99,102,241,0.06); }
        .notif-details { max-height: 0; overflow: hidden; transition: max-height 0.3s ease, padding 0.3s ease; padding: 0 12px; }
        .notif-details.open { max-height: 300px; padding: 10px 12px 6px 12px; }
        .notif-chevron { transition: transform 0.3s ease; color: #94a3b8; font-size: 0.8rem; }
        .notif-chevron.open { transform: rotate(180deg); }
    </style>
    <div class="du-panel">
        <div class="du-panel-header">
            <h3 class="du-panel-title"><i class="fas fa-bell"></i> {{ __('الإشعارات') }}
                @if($parentNotifications->where('is_read', false)->count() > 0)
                <span style="background: #ef4444; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; margin-inline-start: 6px;">{{ $parentNotifications->where('is_read', false)->count() }}</span>
                @endif
            </h3>
        </div>
        <div class="du-panel-body">
            @foreach($parentNotifications as $notif)
                @php
                    $typeIcons = ['success' => 'fa-check-circle', 'warning' => 'fa-exclamation-triangle', 'danger' => 'fa-times-circle', 'info' => 'fa-info-circle'];
                    $typeColors = ['success' => '#10b981', 'warning' => '#f59e0b', 'danger' => '#ef4444', 'info' => '#3b82f6'];
                    $icon = $typeIcons[$notif->type] ?? 'fa-bell';
                    $color = $typeColors[$notif->type] ?? '#6366f1';
                @endphp
                <div class="notif-card {{ !$notif->is_read ? 'unread' : '' }}" onclick="toggleNotif(this)">
                    <div class="du-student-row" style="margin: 0; padding: 0;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: {{ $color }}15; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas {{ $icon }}" style="color: {{ $color }}; font-size: 0.9rem;"></i>
                        </div>
                        <div class="du-student-info" style="flex: 1;">
                            <p class="du-student-name" style="font-size: 0.85rem;">{{ $notif->title }}</p>
                            <small style="color: #94a3b8; font-size: 0.7rem;"><i class="far fa-clock"></i> {{ $notif->created_at->diffForHumans() }}</small>
                        </div>
                        @if(!$notif->is_read)
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #6366f1; flex-shrink: 0;"></span>
                        @endif
                        <button onclick="event.stopPropagation(); deleteParentNotif(this, 'school_{{ $notif->id }}')" title="{{ __('حذف الإشعار') }}" style="background:none;border:none;color:#ef4444;font-size:0.85rem;cursor:pointer;padding:4px;opacity:0.6;transition:opacity 0.2s;margin-inline-start:4px;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.6'">
                            <i class="fas fa-times"></i>
                        </button>
                        <i class="fas fa-chevron-down notif-chevron" style="margin-inline-start:10px;"></i>
                    </div>
                    <div class="notif-details">
                        <div style="background: {{ $color }}08; border-right: 3px solid {{ $color }}; border-radius: 6px; padding: 12px; margin-top: 4px;">
                            <p style="font-size: 0.82rem; line-height: 1.8; color: #334155; margin: 0;">{{ $notif->message }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script>
        function toggleNotif(card) {
            const details = card.querySelector('.notif-details');
            const chevron = card.querySelector('.notif-chevron');
            details.classList.toggle('open');
            chevron.classList.toggle('open');
        }
        
        function deleteParentNotif(btn, id) {
            if (!confirm('{{ __("هل أنت متأكد من حذف هذا الإشعار؟") }}')) return;
            
            const card = btn.closest('.notif-card');
            if (card) card.remove();
            
            fetch("{{ url('api/v1/notifications') }}/" + id, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
        }
    </script>
    @endif

    {{-- 6. ANNOUNCEMENTS --}}
    @if(isset($announcements) && $announcements->count() > 0)
    <div class="du-panel">
        <div class="du-panel-header">
            <h3 class="du-panel-title"><i class="fas fa-bullhorn"></i> {{ __('Latest Announcements') }}</h3>
        </div>
        <div class="du-panel-body">
            @foreach($announcements as $ann)
                <div class="du-event-row">
                    <div class="du-event-dot"></div>
                    <div class="du-event-info" style="flex:1;">
                        <p class="du-event-title">{{ $ann->title }}</p>
                        <span class="du-event-date"><i class="far fa-clock"></i> {{ $ann->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- 6. QUICK LINKS --}}
    <div class="du-quick-section">
        <h3 class="du-section-title"><i class="fas fa-bolt"></i> {{ __('روابط سريعة') }}</h3>
        <div class="du-quick-grid">
            <a href="{{ route('parent.grades.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-amber"><i class="fas fa-star"></i></div>
                <span>{{ __('Grades') }}</span>
            </a>
            <a href="{{ route('parent.attendance.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-indigo"><i class="fas fa-calendar-check"></i></div>
                <span>{{ __('Attendance') }}</span>
            </a>
            <a href="{{ route('parent.homework.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-emerald"><i class="fas fa-edit"></i></div>
                <span>{{ __('Homework') }}</span>
            </a>
            <a href="{{ route('parent.timetable.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-violet"><i class="fas fa-calendar-alt"></i></div>
                <span>{{ __('Timetable') }}</span>
            </a>
            <a href="{{ route('parent.quizzes.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-cyan"><i class="fas fa-question-circle"></i></div>
                <span>{{ __('Quizzes') }}</span>
            </a>
            <a href="{{ route('messages.index') }}" class="du-quick-item">
                <div class="du-quick-icon du-qi-blue"><i class="fas fa-envelope"></i></div>
                <span>{{ __('الرسائل') }}</span>
            </a>
        </div>
    </div>

    @else
        {{-- لا يوجد أطفال --}}
        <div class="du-panel" style="margin-top:24px;">
            <div class="du-panel-body">
                <div class="du-empty" style="padding:60px 20px;">
                    <i class="fas fa-user-slash" style="font-size:3rem;"></i>
                    <p style="font-size:1rem; font-weight:600; margin-top:12px;">{{ __('No linked students found.') }}</p>
                    <p style="font-size:0.85rem;">{{ __('Please contact the school administration.') }}</p>
                </div>
            </div>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counters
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
    // Progress Rings
    document.querySelectorAll('.du-progress-ring-wrap').forEach(wrap => {
        const pct = parseInt(wrap.dataset.pct) || 0;
        const circle = wrap.querySelector('.du-progress-ring-fill');
        if (!circle) return;
        const circumference = 2 * Math.PI * 22;
        const offset = circumference - (pct / 100) * circumference;
        setTimeout(() => { circle.style.strokeDashoffset = offset; }, 500);
    });
    // Stagger
    document.querySelectorAll('.du-stats-grid .du-stat, .du-activity-grid .du-activity-card, .du-quick-grid .du-quick-item').forEach((el, i) => {
        el.style.opacity = '0'; el.style.transform = 'translateY(16px)';
        setTimeout(() => { el.style.transition = 'all 0.45s cubic-bezier(0.4,0,0.2,1)'; el.style.opacity = '1'; el.style.transform = 'translateY(0)'; }, 80 + i * 60);
    });
});
</script>
@endsection
