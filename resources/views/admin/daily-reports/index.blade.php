@extends('layouts.app')
@section('header')
    <i class="fas fa-clipboard-list"></i> {{ __('التقرير اليومي') }}
@endsection

@section('content')
<!--
    واجهة التقرير اليومي الشامل (Daily Reports Dashboard)
    لوحة تحكم تلخص للأدمن أو الإدارة حالة المدرسة في يوم محدد. 
    تعرض إحصائيات حضور المعلمين، تأكيد حضور الطلاب، المهام المعلقة (طلبات إجازة، خطط)،
    اختبارات اليوم، والتقارير اليومية المرفوعة من المعلمين.
-->
{{-- Header with Date + Print --}}
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <form method="GET" style="display: flex; gap: 10px; align-items: center;">
        <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" onchange="this.form.submit()" style="width: auto;">
    </form>
    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-print"></i> {{ __('طباعة') }}
    </button>
</div>

{{-- Date Banner --}}
<div style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 15px; border-radius: 12px; text-align: center; margin-bottom: 20px;">
    <h3 style="margin: 0;">{{ $dayName }} — {{ $date }}</h3>
</div>

{{-- Two-Column Layout --}}
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">

    {{-- Teacher Attendance Card --}}
    <div class="card">
        <div class="card-header">
            <h4 style="margin: 0;"><i class="fas fa-chalkboard-teacher" style="color: #6366f1;"></i> {{ __('حضور المعلمين') }}</h4>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; text-align: center; margin-bottom: 15px;">
                <div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: #6366f1;">{{ $teacherTotal }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">{{ __('الإجمالي') }}</div>
                </div>
                <div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: #f59e0b;">{{ $teacherLate }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">{{ __('متأخر') }}</div>
                </div>
                <div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: #ef4444;">{{ $teacherAbsent }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">{{ __('غائب') }}</div>
                </div>
                <div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: #22c55e;">{{ $teacherPresent }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">{{ __('حاضر') }}</div>
                </div>
            </div>
            <a href="{{ route('admin.teacher-attendance.index', ['date' => $date]) }}" class="btn btn-primary btn-sm" style="display: block; text-align: center; border-radius: 20px;">
                <i class="fas fa-arrow-left"></i> {{ __('حضور المعلمين') }}
            </a>
        </div>
    </div>

    {{-- Student Attendance Card --}}
    <div class="card">
        <div class="card-header">
            <h4 style="margin: 0;"><i class="fas fa-user-graduate" style="color: #22c55e;"></i> {{ __('حضور الطلاب اليوم') }}</h4>
        </div>
        <div class="card-body" style="display: flex; align-items: center; justify-content: center; min-height: 100px;">
            @if($studentAttendanceRecorded)
                <div style="text-align: center;">
                    <i class="fas fa-check-circle" style="font-size: 2rem; color: #22c55e;"></i>
                    <p style="margin-top: 10px; color: #22c55e; font-weight: 600;">{{ __('تم تسجيل الحضور لليوم') }}</p>
                </div>
            @else
                <div style="text-align: center;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: #f59e0b;"></i>
                    <p style="margin-top: 10px; color: #64748b;">{{ __('لم يتم تسجيل الحضور بعد') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">

    {{-- Pending Items --}}
    <div class="card">
        <div class="card-header">
            <h4 style="margin: 0;"><i class="fas fa-list-check" style="color: #ef4444;"></i> {{ __('المهام المعلقة') }}</h4>
        </div>
        <div class="card-body">
            @if($pendingLeaves > 0)
            <a href="{{ route('admin.leave-requests.index') }}" style="display: flex; justify-content: space-between; align-items: center; background: #fef3c7; padding: 10px 15px; border-radius: 8px; margin-bottom: 8px; text-decoration: none; color: inherit;">
                <span><i class="fas fa-plane-departure" style="color: #f59e0b;"></i> {{ $pendingLeaves }} {{ __('طلبات إجازة معلقة') }}</span>
                <i class="fas fa-chevron-left" style="color: #94a3b8;"></i>
            </a>
            @endif

            @if($pendingPlans > 0)
            <a href="{{ route('admin.weekly-plans.index', ['status' => 'submitted']) }}" style="display: flex; justify-content: space-between; align-items: center; background: #dbeafe; padding: 10px 15px; border-radius: 8px; margin-bottom: 8px; text-decoration: none; color: inherit;">
                <span><i class="fas fa-tasks" style="color: #3b82f6;"></i> {{ $pendingPlans }} {{ __('خطط أسبوعية بانتظار الاعتماد') }}</span>
                <i class="fas fa-chevron-left" style="color: #94a3b8;"></i>
            </a>
            @endif

            @if($pendingLeaves == 0 && $pendingPlans == 0)
                <p style="text-align: center; color: #22c55e; padding: 15px;">
                    <i class="fas fa-check-circle"></i> {{ __('لا توجد مهام معلقة') }}
                </p>
            @endif
        </div>
    </div>

    {{-- Today's Exams --}}
    <div class="card">
        <div class="card-header">
            <h4 style="margin: 0;"><i class="fas fa-edit" style="color: #f59e0b;"></i> {{ __('اختبارات اليوم') }}</h4>
        </div>
        <div class="card-body">
            @if($todayExams->count() > 0)
                @foreach($todayExams as $exam)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                    <div>
                        <span style="font-weight: 600;">{{ $exam->subject->name_ar ?? '-' }}</span>
                        <small style="color: #94a3b8;">{{ $exam->schoolClass->name_ar ?? '' }}</small>
                    </div>
                    <span style="font-size: 0.85rem; color: #6366f1;">{{ $exam->time ?? '-' }}</span>
                </div>
                @endforeach
            @else
                <p style="text-align: center; color: #94a3b8; padding: 15px;">{{ __('لا توجد اختبارات اليوم') }}</p>
            @endif
        </div>
    </div>
</div>

{{-- Teacher Reports Table --}}
@if($reports->count() > 0)
<div class="card">
    <div class="card-header">
        <h4 style="margin: 0;"><i class="fas fa-clipboard"></i> {{ __('التقارير اليومية للمعلمين') }}</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('المعلم') }}</th>
                        <th>{{ __('الصف') }}</th>
                        <th>{{ __('المادة') }}</th>
                        <th>{{ __('المواضيع التي تم تغطيتها') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    <tr>
                        <td style="font-weight: 600;">{{ $report->teacher->full_name_ar ?? '-' }}</td>
                        <td>{{ $report->schoolClass->name_ar ?? '-' }} - {{ $report->section->section_name ?? '' }}</td>
                        <td>{{ $report->subject->name_ar ?? '-' }}</td>
                        <td>{{ Str::limit($report->topics_covered, 50) }}</td>
                        <td><a href="{{ route('admin.daily-reports.show', $report) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
