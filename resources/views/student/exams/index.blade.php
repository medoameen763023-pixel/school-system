@extends('layouts.app')
@section('header', __('My Exam Schedule'))

@section('content')
<!--
    واجهة جدول الاختبارات للطالب (Student Exam Schedule)
    تعرض للطالب جدول اختباراته المجدولة مع المادة ونوع الاختبار والتاريخ والوقت والقاعة.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-file-alt" style="margin-inline-end: 8px; color: #ef4444;"></i> {{ __('Exam Schedule') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Subject') }}</th>
                            <th>{{ __('Exam Type') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Time') }}</th>
                            <th>{{ __('Room') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                        <tr>
                            <td><strong>{{ $exam->subject->name_ar ?? '-' }}</strong></td>
                            <td>
                                @php $badgeColor = $exam->exam_type == 'final' ? '#ef4444' : ($exam->exam_type == 'midterm' ? '#f59e0b' : '#3b82f6'); @endphp
                                <span class="badge" style="background: {{ $badgeColor }}15; color: {{ $badgeColor }}; padding: 4px 12px; border-radius: 8px;">{{ __( ucfirst($exam->exam_type) ) }}</span>
                            </td>
                            <td>{{ $exam->exam_date->format('Y-m-d') }}</td>
                            <td>{{ $exam->start_time }} - {{ $exam->end_time }}</td>
                            <td>{{ $exam->room ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">
                            <div class="crud-empty"><i class="fas fa-calendar-check"></i><p>{{ __('No exams scheduled.') }}</p></div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
