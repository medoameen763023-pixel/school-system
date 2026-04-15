@extends('layouts.app')

@section('header')
    <i class="fas fa-money-check-alt"></i> {{ __('My Salary Slips') }}
@endsection

@section('content')
<!--
    واجهة معلومات الراتب للمعلم (My Salary)
    تعرض للمعلم بياناته المالية الأساسية (الاسم، الراتب الحالي).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('My Salary Information') }}</span>
        </div>
        <div class="card-body">
            @if($teacher)
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>{{ __('Name') }}:</strong> {{ $teacher->{'full_name_'.app()->getLocale()} ?? $teacher->user->name ?? '-' }}
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>{{ __('Current Salary') }}:</strong> {{ number_format($teacher->salary ?? 0, 2) }} ر.ي
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">{{ __('No salary information available.') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
