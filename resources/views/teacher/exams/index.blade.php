@extends('layouts.app')
@section('header', __('Exam Schedule'))

@section('content')
<!--
    واجهة جدول الاختبارات للمعلم (Exam Schedule)
    تعرض للمعلم قائمة الاختبارات المجدولة للمواد التي يدرسها مع النوع والتاريخ والوقت والقاعة.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header">
        <h3><i class="fas fa-file-alt"></i> {{ __('Exam Schedule') }}</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Subject') }}</th>
                        <th>{{ __('Class') }}</th>
                        <th>{{ __('Exam Type') }}</th>
                        <th>{{ __('Exam Date') }}</th>
                        <th>{{ __('Time') }}</th>
                        <th>{{ __('Room') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                    <tr>
                        <td>{{ $exam->subject->name_ar ?? '-' }}</td>
                        <td>{{ $exam->schoolClass->name_ar ?? '-' }} {{ $exam->section->section_name ?? '' }}</td>
                        <td><span class="badge badge-{{ $exam->exam_type == 'final' ? 'danger' : ($exam->exam_type == 'midterm' ? 'warning' : 'info') }}">{{ __( ucfirst($exam->exam_type) ) }}</span></td>
                        <td>{{ $exam->exam_date->format('Y-m-d') }}</td>
                        <td>{{ $exam->start_time }} - {{ $exam->end_time }}</td>
                        <td>{{ $exam->room ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">{{ __('No exams scheduled.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $exams->links() }}
    </div>
</div>
</div>

@endsection
