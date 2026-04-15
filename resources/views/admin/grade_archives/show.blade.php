@extends('layouts.app')

@push('styles')
<style>
    .archive-year-header {
        background: linear-gradient(135deg, #1f2937, #374151);
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        margin-top: 25px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .term-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }
    
    .term-header {
        background: #f3f4f6;
        padding: 10px 15px;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
        color: #1f2937;
    }

    .table-archive th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
    }

    .table-archive td, .table-archive th {
        vertical-align: middle;
        text-align: center;
    }
    .table-archive td.subject-name {
        text-align: right;
        font-weight: 500;
    }
</style>
@endpush

@section('header')
    <i class="fas fa-folder-open"></i> {{ __('أرشيف درجات الطالب') }}: <span class="text-primary">{{ $student->{"full_name_".app()->getLocale()} }}</span>
@endsection

@section('content')

{{-- Student Info Header --}}
<div class="card mb-4" style="border-top: 4px solid #1a5276;">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <p class="mb-1 text-muted small"><i class="fas fa-id-badge"></i> {{ __('الرقم الدراسي') }}</p>
                <h6 class="font-weight-bold">{{ $student->student_id }}</h6>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted small"><i class="fas fa-layer-group"></i> {{ __('الصف الحالي') }}</p>
                <h6 class="font-weight-bold">{{ $student->schoolClass->{"name_".app()->getLocale()} ?? '-' }}</h6>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted small"><i class="fas fa-th-large"></i> {{ __('الشعبة الحالية') }}</p>
                <h6 class="font-weight-bold">{{ $student->section->section_name ?? $student->section->name_ar ?? '-' }}</h6>
            </div>
            <div class="col-md-3 text-left">
                <a href="{{ route('admin.grade-archives.index') }}" class="btn btn-secondary mt-2">
                    <i class="fas fa-arrow-right"></i> {{ __('العودة للقائمة') }}
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Archive Iteration by Year --}}
@foreach($archiveData as $year => $subjects)
    @php 
        $summary = $yearSummaries[$year] ?? null; 
        $prevClass = isset($promotions[$year]) ? $promotions[$year]->fromClass : null;
    @endphp

    <div class="archive-year-header mt-5">
        <div>
            <h5 class="m-0 d-inline-block mr-3"><i class="fas fa-calendar-alt"></i> {{ __('العام الدراسي') }}: {{ $year }}</h5>
            @if($prevClass)
                <span class="badge badge-info text-white" style="font-size: 0.9rem; margin-inline-start: 10px;">
                    <i class="fas fa-layer-group"></i> {{ __('الصف') }}: {{ $prevClass->{"name_".app()->getLocale()} ?? $prevClass->name_ar }}
                </span>
            @endif
        </div>
        <span class="badge badge-light text-dark"><i class="fas fa-book"></i> {{ count($subjects) }} {{ __('مواد دراسية') }}</span>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-white">
            <h6 class="m-0 text-primary font-weight-bold"><i class="fas fa-clipboard-list"></i> {{ __('كشف الدرجات الشامل') }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-archive mb-0" style="font-size: 13px;">
                    <thead>
                        <tr style="background:#1a5276; color:white;">
                            <th rowspan="2" style="vertical-align:middle; text-align: center; width: 15%;">{{ __('المادة') }}</th>
                            <th colspan="5" style="background:#1a6f9e; color:white; text-align: center;">{{ __('الفصل الأول') }} (50)</th>
                            <th colspan="5" style="background:#1a8f4e; color:white; text-align: center;">{{ __('الفصل الثاني') }} (50)</th>
                            <th rowspan="2" style="vertical-align:middle; background:#c9302c; color:white; text-align: center;">{{ __('المجموع') }}<br>(100)</th>
                        </tr>
                        <tr style="background:#f8f9fa; color:#333;">
                            <th style="padding: 8px 4px; font-size:11px;">{{ __('ش1') }}</th>
                            <th style="padding: 8px 4px; font-size:11px;">{{ __('ش2') }}</th>
                            <th style="padding: 8px 4px; font-size:11px;">{{ __('ش3') }}</th>
                            <th style="background:#d6eaf8; font-size:11px;">{{ __('شهري') }}<br>(20)</th>
                            <th style="background:#d5f5e3; font-size:11px;">{{ __('نهائي') }}<br>(30)</th>
                            <th style="padding: 8px 4px; font-size:11px;">{{ __('ش1') }}</th>
                            <th style="padding: 8px 4px; font-size:11px;">{{ __('ش2') }}</th>
                            <th style="padding: 8px 4px; font-size:11px;">{{ __('ش3') }}</th>
                            <th style="background:#d6eaf8; font-size:11px;">{{ __('شهري') }}<br>(20)</th>
                            <th style="background:#d5f5e3; font-size:11px;">{{ __('نهائي') }}<br>(30)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subjectId => $data)
                            <tr>
                                <td class="subject-name text-primary">{{ $data['subject']->{"name_".app()->getLocale()} ?? $data['subject']->name_ar ?? '-' }}</td>
                                
                                {{-- Semester 1 --}}
                                <td>{{ $data['sem1_m1'] }}</td>
                                <td>{{ $data['sem1_m2'] }}</td>
                                <td>{{ $data['sem1_m3'] }}</td>
                                <td style="background:#eaf5fc; font-weight:600;">{{ round($data['sem1_monthly'], 1) }}</td>
                                <td style="background:#eafff0; font-weight:600;">{{ $data['sem1_final'] }}</td>
                                
                                {{-- Semester 2 --}}
                                <td>{{ $data['sem2_m1'] }}</td>
                                <td>{{ $data['sem2_m2'] }}</td>
                                <td>{{ $data['sem2_m3'] }}</td>
                                <td style="background:#eaf5fc; font-weight:600;">{{ round($data['sem2_monthly'], 1) }}</td>
                                <td style="background:#eafff0; font-weight:600;">{{ $data['sem2_final'] }}</td>
                                
                                {{-- Year Total --}}
                                <td style="font-weight:700; background:#fff3cd; color: {{ $data['year_total'] < 50 ? '#dc3545' : '#198754' }};">
                                    {{ round($data['year_total'], 1) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">{{ __('لا توجد مواد مؤرشفة لهذا العام') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($summary)
                    <tfoot>
                        <tr style="background:#1a5276; color:white; font-weight:bold;">
                            <td class="text-right">{{ __('المجموع العام') }}</td>
                            <td colspan="10"></td>
                            <td style="font-size:14px;">{{ round($summary['grandTotal'], 1) }} / {{ $summary['maxPossible'] }}</td>
                        </tr>
                        <tr style="background:#f8f9fa; font-weight:bold;">
                            <td class="text-right text-dark">{{ __('النسبة المئوية') }}</td>
                            <td colspan="10"></td>
                            <td style="font-size:14px; color:#1a5276;">{{ $summary['percentage'] }}%</td>
                        </tr>
                        <tr style="background:#f8f9fa; font-weight:bold;">
                            <td class="text-right text-dark">{{ __('التقدير') }}</td>
                            <td colspan="10"></td>
                            <td style="font-size:14px; color:{{ $summary['percentage'] >= 60 ? '#198754' : '#dc3545' }};">{{ __($summary['rating']) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endforeach

@endsection
