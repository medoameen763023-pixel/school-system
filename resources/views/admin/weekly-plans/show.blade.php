@extends('layouts.app')
@section('header', __('Weekly Plan'))

@section('content')
<!--
    واجهة تفاصيل الخطة الأسبوعية (Weekly Plan Details)
    تعرض تفاصيل خطة درس أسبوعية محددة مقدمة من معلم (الأهداف، تفاصيل الخطة، الأنشطة، والواجبات).
    تسمح للإدارة بمراجعة المحتوى واتخاذ قرار إما بالموافقة (Approve) أو الرفض (Reject) 
    إذا كانت الخطة في حالة "مقدمة" (Submitted).
-->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-tasks"></i> {{ __('Weekly Plan') }}</h3></div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-item"><strong>{{ __('Teacher') }}:</strong> {{ $weeklyPlan->teacher->full_name_ar ?? '-' }}</div>
            <div class="info-item"><strong>{{ __('Subject') }}:</strong> {{ $weeklyPlan->subject->name_ar ?? '-' }}</div>
            <div class="info-item"><strong>{{ __('Class') }}:</strong> {{ $weeklyPlan->schoolClass->name_ar ?? '-' }} - {{ $weeklyPlan->section->section_name ?? '' }}</div>
            <div class="info-item"><strong>{{ __('Week Start') }}:</strong> {{ $weeklyPlan->week_start->format('Y-m-d') }}</div>
            <div class="info-item"><strong>{{ __('Week End') }}:</strong> {{ $weeklyPlan->week_end->format('Y-m-d') }}</div>
            <div class="info-item"><strong>{{ __('Status') }}:</strong>
                <span class="badge badge-{{ $weeklyPlan->status == 'approved' ? 'success' : ($weeklyPlan->status == 'submitted' ? 'warning' : 'secondary') }}">
                    {{ __( ucfirst($weeklyPlan->status) ) }}
                </span>
            </div>
        </div>
        <hr>
        @if($weeklyPlan->objectives)
        <h4>{{ __('Objectives') }}</h4>
        <p>{{ $weeklyPlan->objectives }}</p>
        @endif
        <h4>{{ __('Plan Details') }}</h4>
        <p style="white-space: pre-wrap;">{{ $weeklyPlan->plan_details }}</p>
        <hr>
        @if($weeklyPlan->status == 'submitted')
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.weekly-plans.approve', $weeklyPlan) }}">
                @csrf
                <button class="btn btn-success"><i class="fas fa-check"></i> {{ __('Approve') }}</button>
            </form>
            <form method="POST" action="{{ route('admin.weekly-plans.reject', $weeklyPlan) }}">
                @csrf
                <button class="btn btn-danger"><i class="fas fa-times"></i> {{ __('Reject') }}</button>
            </form>
        </div>
        @endif
        <a href="{{ route('admin.weekly-plans.index') }}" class="btn btn-secondary mt-2"><i class="fas fa-arrow-right"></i> {{ __('Back') }}</a>
    </div>
</div>
@endsection
