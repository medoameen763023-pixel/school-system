@extends('layouts.app')
@section('header', __('Exam Schedule'))

@section('content')
{{--
    واجهة جداول الامتحانات — تصميم Stitch Dark Glassmorphism
    Timeline للامتحانات + فلتر نوع + فلتر صف + حذف
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .ex-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .ex-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Header */
    .ex-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
    .ex-title { font-size: 1.6rem; font-weight: 900; color: #dee1f7; margin: 0; }
    .ex-btn-add {
        display: inline-flex; align-items: center; gap: 8px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 12px 24px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.88rem; text-decoration: none;
        transition: all 0.2s; box-shadow: 0 4px 16px rgba(45,212,191,0.25);
    }
    .ex-btn-add:hover { transform: scale(1.03); color: #003731; }

    /* Filter Pills */
    .ex-filter-bar { border-radius: 18px; padding: 12px 16px; margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
    .ex-pills { display: flex; gap: 4px; background: rgba(0,0,0,0.2); border-radius: 999px; padding: 4px; }
    .ex-pill {
        padding: 8px 20px; border-radius: 999px; font-size: 0.82rem; font-weight: 700;
        border: none; cursor: pointer; transition: all 0.2s; font-family: inherit;
        background: transparent; color: #94a3b8;
    }
    .ex-pill:hover { color: #dee1f7; }
    .ex-pill.active { background: #2dd4bf; color: #003731; box-shadow: 0 2px 12px rgba(45,212,191,0.3); }
    .ex-fg select {
        background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);
        border-radius: 14px; padding: 8px 14px; color: #dee1f7; font-family: inherit;
        font-size: 0.82rem; outline: none;
    }
    .ex-fg select:focus { border-color: #2dd4bf; }
    .ex-fg select option { background: #0e1322; }

    /* ═══ TIMELINE ═══ */
    .ex-timeline { position: relative; }
    .ex-timeline::before {
        content: ''; position: absolute;
        {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 21px;
        top: 16px; bottom: 16px; width: 2px;
        background: linear-gradient(to bottom, rgba(45,212,191,0.5), rgba(45,212,191,0.1), transparent);
    }
    .ex-timeline-item { position: relative; padding-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 52px; margin-bottom: 24px; }

    /* Timeline Dot */
    .ex-dot {
        position: absolute; {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 0; top: 20px;
        width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; z-index: 2;
    }
    .ex-dot-inner { width: 14px; height: 14px; border-radius: 50%; }
    .ex-dot-upcoming { background: #2dd4bf; box-shadow: 0 0 15px rgba(45,212,191,0.7); }
    .ex-dot-active { background: #fbbf24; box-shadow: 0 0 25px rgba(251,191,36,0.8); animation: pulse 2s infinite; }
    .ex-dot-done { background: #34d399; box-shadow: 0 0 10px rgba(52,211,153,0.5); }

    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.4); } }

    /* Exam Card */
    .ex-card { border-radius: 18px; padding: 20px; transition: all 0.3s; }
    .ex-card:hover { border-color: rgba(45,212,191,0.3); }
    .ex-card-done { opacity: 0.6; }
    .ex-card-active { border-color: rgba(251,191,36,0.3) !important; background: rgba(251,191,36,0.03); }

    .ex-card-content { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 16px; }
    .ex-card-body { flex: 1; min-width: 200px; }
    .ex-card-date {
        min-width: 100px; text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }};
        padding-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: 16px;
        border-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 1px solid rgba(255,255,255,0.08);
        display: flex; flex-direction: column; justify-content: center;
    }

    /* Badges */
    .ex-badge {
        display: inline-flex; padding: 3px 12px; border-radius: 999px;
        font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;
    }
    .ex-badge-upcoming { background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
    .ex-badge-active { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
    .ex-badge-done { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
    .ex-badge-monthly { background: rgba(59,130,246,0.1); color: #60a5fa; border: 1px solid rgba(59,130,246,0.2); }
    .ex-badge-midterm { background: rgba(251,191,36,0.1); color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
    .ex-badge-final { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }

    .ex-class-tag { display: inline-flex; padding: 2px 8px; border-radius: 4px; font-size: 0.65rem; font-weight: 700; background: rgba(45,212,191,0.1); color: #2dd4bf; border: 1px solid rgba(45,212,191,0.2); }
    .ex-subject-title { font-size: 1.2rem; font-weight: 800; color: #dee1f7; margin: 8px 0 10px; }
    .ex-meta { display: flex; align-items: center; gap: 6px; color: #94a3b8; font-size: 0.82rem; }
    .ex-meta .material-symbols-outlined { font-size: 0.9rem; }

    /* Delete button */
    .ex-del-btn {
        width: 30px; height: 30px; border-radius: 8px; display: flex;
        align-items: center; justify-content: center; background: transparent;
        border: none; color: #f87171; cursor: pointer; transition: all 0.2s;
        opacity: 0;
    }
    .ex-card:hover .ex-del-btn { opacity: 1; }
    .ex-del-btn:hover { background: rgba(248,113,113,0.1); }
    .ex-del-btn .material-symbols-outlined { font-size: 0.9rem; }

    /* Day name in date */
    .ex-date-day { font-weight: 700; font-size: 0.9rem; line-height: 1; }
    .ex-date-num { font-size: 1.8rem; font-weight: 900; color: #dee1f7; line-height: 1; }
    .ex-date-month { font-size: 0.78rem; color: #64748b; }

    /* Empty state */
    .ex-empty { text-align: center; padding: 50px; border-radius: 18px; }
    .ex-empty .material-symbols-outlined { font-size: 3rem; color: #2f3445; margin-bottom: 8px; display: block; }

    /* Pagination */
    .ex-pagination { display: flex; justify-content: center; margin-top: 20px; }

    /* Print */
    @media print {
        .no-print { display: none !important; }
        .ex-page .glass-panel { background: #fff !important; border: 1px solid #ddd !important; backdrop-filter: none !important; }
        body { background: #fff !important; }
    }
</style>

<div class="ex-page">

    <!-- Header -->
    <div class="ex-header no-print">
        <h2 class="ex-title">{{ __('Exam Schedule') }}</h2>
        <a href="{{ route('admin.exams.create') }}" class="ex-btn-add">
            <i class="fas fa-plus" style="font-size:1.1rem;"></i>
            {{ __('Add New') }}
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" class="no-print">
        <div class="glass-panel ex-filter-bar">
            <div class="ex-pills">
                <button type="submit" name="exam_type" value="" class="ex-pill {{ !request('exam_type') ? 'active' : '' }}">{{ __('All') }}</button>
                <button type="submit" name="exam_type" value="monthly" class="ex-pill {{ request('exam_type') == 'monthly' ? 'active' : '' }}">{{ __('Monthly') }}</button>
                <button type="submit" name="exam_type" value="midterm" class="ex-pill {{ request('exam_type') == 'midterm' ? 'active' : '' }}">{{ __('Midterm') }}</button>
                <button type="submit" name="exam_type" value="final" class="ex-pill {{ request('exam_type') == 'final' ? 'active' : '' }}">{{ __('Final') }}</button>
            </div>
            <div class="ex-fg">
                <select name="class_id" onchange="this.form.submit()">
                    <option value="">{{ __('All') }} {{ __('Classes') }}</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name_ar }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <!-- ═══ EXAMS TIMELINE ═══ -->
    @if($exams->count() > 0)
    <div class="ex-timeline">
        @foreach($exams as $exam)
        @php
            $today = \Carbon\Carbon::today();
            $examDate = \Carbon\Carbon::parse($exam->exam_date);
            $isPast = $examDate->lt($today);
            $isToday = $examDate->isToday();
            $status = $isToday ? 'active' : ($isPast ? 'done' : 'upcoming');
            $dayNames = [
                'Sunday' => 'الأحد', 'Monday' => 'الإثنين', 'Tuesday' => 'الثلاثاء',
                'Wednesday' => 'الأربعاء', 'Thursday' => 'الخميس', 'Friday' => 'الجمعة', 'Saturday' => 'السبت'
            ];
            $dayAr = $dayNames[$examDate->format('l')] ?? $examDate->format('l');
        @endphp
        <div class="ex-timeline-item">
            <!-- Dot -->
            <div class="ex-dot">
                <div class="ex-dot-inner ex-dot-{{ $status }}"></div>
            </div>
            <!-- Card -->
            <div class="glass-panel ex-card {{ $status == 'done' ? 'ex-card-done' : '' }} {{ $status == 'active' ? 'ex-card-active' : '' }}">
                <div class="ex-card-content">
                    <div class="ex-card-body">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                            @if($status == 'upcoming')
                                <span class="ex-badge ex-badge-upcoming">{{ __('قادم') }}</span>
                            @elseif($status == 'active')
                                <span class="ex-badge ex-badge-active">{{ __('جاري الآن') }}</span>
                            @else
                                <span class="ex-badge ex-badge-done">{{ __('منتهي') }}</span>
                            @endif

                            @if($exam->exam_type == 'monthly')
                                <span class="ex-badge ex-badge-monthly">{{ __('Monthly') }}</span>
                            @elseif($exam->exam_type == 'midterm')
                                <span class="ex-badge ex-badge-midterm">{{ __('Midterm') }}</span>
                            @else
                                <span class="ex-badge ex-badge-final">{{ __('Final') }}</span>
                            @endif

                            <span class="ex-class-tag">{{ $exam->schoolClass->name_ar ?? '-' }} {{ $exam->section->section_name ?? '' }}</span>
                        </div>

                        <h3 class="ex-subject-title">{{ $exam->subject->name_ar ?? '-' }}</h3>

                        <div style="display:flex; flex-wrap:wrap; gap:16px;">
                            <div class="ex-meta">
                                <i class="fas fa-circle"></i>
                                <span>{{ $exam->start_time }} - {{ $exam->end_time }}</span>
                            </div>
                            @if($exam->room)
                            <div class="ex-meta">
                                <i class="fas fa-circle"></i>
                                <span>{{ $exam->room }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Date Column -->
                    <div class="ex-card-date">
                        <span class="ex-date-day" style="color: {{ $status == 'active' ? '#fbbf24' : ($status == 'done' ? '#34d399' : '#2dd4bf') }};">{{ $dayAr }}</span>
                        <span class="ex-date-num">{{ $examDate->format('d') }}</span>
                        <span class="ex-date-month">{{ $examDate->translatedFormat('F Y') }}</span>
                    </div>

                    <!-- Delete -->
                    <form method="POST" action="{{ route('admin.exams.destroy', $exam) }}" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="ex-del-btn" title="{{ __('Delete') }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="ex-pagination">
        {{ $exams->links() }}
    </div>

    @else
    <div class="glass-panel ex-empty">
        <i class="fas fa-calendar-times"></i>
        <p style="color:#94a3b8; font-size:0.9rem;">{{ __('No data available') }}</p>
        <a href="{{ route('admin.exams.create') }}" class="ex-btn-add" style="margin-top:14px; display:inline-flex;">
            <i class="fas fa-plus" style="font-size:1rem;"></i>
            {{ __('إضافة أول امتحان') }}
        </a>
    </div>
    @endif

</div>
@endsection
