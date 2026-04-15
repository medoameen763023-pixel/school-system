@extends('layouts.app')
@section('header', __('Daily Report'))

@section('content')
<!--
    واجهة عرض تفاصيل التقرير اليومي المعين (Daily Report Show)
    تعرض للأدمن تفاصيل التقرير الذي قدمه المعلم (المواضيع المغطاة، الواجبات، الملاحظات) 
    لحصة دراسية معينة.
-->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-clipboard-list"></i> {{ __('Daily Report') }} - {{ $dailyReport->report_date->format('Y-m-d') }}</h3></div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-item"><strong>{{ __('Teacher') }}:</strong> {{ $dailyReport->teacher->full_name_ar ?? '-' }}</div>
            <div class="info-item"><strong>{{ __('Class') }}:</strong> {{ $dailyReport->schoolClass->name_ar ?? '-' }} - {{ $dailyReport->section->section_name ?? '' }}</div>
            <div class="info-item"><strong>{{ __('Subject') }}:</strong> {{ $dailyReport->subject->name_ar ?? '-' }}</div>
            <div class="info-item"><strong>{{ __('Date') }}:</strong> {{ $dailyReport->report_date->format('Y-m-d') }}</div>
        </div>
        <hr>
        <h4>{{ __('Topics Covered') }}</h4>
        <p>{{ $dailyReport->topics_covered }}</p>
        @if($dailyReport->homework_assigned)
        <h4>{{ __('Homework Assigned') }}</h4>
        <p>{{ $dailyReport->homework_assigned }}</p>
        @endif
        @if($dailyReport->notes)
        <h4>{{ __('Notes') }}</h4>
        <p>{{ $dailyReport->notes }}</p>
        @endif
        <a href="{{ route('admin.daily-reports.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> {{ __('Back') }}</a>
    </div>
</div>
@endsection
