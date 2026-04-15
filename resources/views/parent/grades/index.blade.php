@extends('layouts.app')
@section('header', __('Children Grades'))

@section('content')
<!--
    واجهة كشف الدرجات الشامل للأطفال (Children Grades)
    تعرض لولي الأمر تقريراً تفصيلياً بدرجات كل ابن من أبنائه لجميع المواد الدراسية.
    يقدم الجدول درجات الفصلين الدراسيين (اختبارات شهرية ونهائية) بالإضافة إلى المجموع العام للمادة.
    في نهاية الجدول، يتم عرض إحصائيات عامة تشمل: المجموع العام، النسبة المئوية، والتقدير النهائي للطالب.
-->
<div class="admin-page">
@forelse($students as $student)
    @php 
        $studentInfo = $gradesData[$student->id] ?? null; 
    @endphp
    
    <div class="card crud-card mb-5">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 text-primary font-weight-bold"><i class="fas fa-clipboard-list"></i> {{ __('كشف الدرجات الشامل') }} - {{ $student->full_name_ar }}</h6>
        </div>
        <div class="card-body p-0">
            @if($studentInfo && count($studentInfo['data']) > 0)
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
                            <th style="padding: 8px 4px; font-size:11px; text-align: center;">{{ __('ش1') }}</th>
                            <th style="padding: 8px 4px; font-size:11px; text-align: center;">{{ __('ش2') }}</th>
                            <th style="padding: 8px 4px; font-size:11px; text-align: center;">{{ __('ش3') }}</th>
                            <th style="background:#d6eaf8; font-size:11px; text-align: center;">{{ __('شهري') }}<br>(20)</th>
                            <th style="background:#d5f5e3; font-size:11px; text-align: center;">{{ __('نهائي') }}<br>(30)</th>
                            <th style="padding: 8px 4px; font-size:11px; text-align: center;">{{ __('ش1') }}</th>
                            <th style="padding: 8px 4px; font-size:11px; text-align: center;">{{ __('ش2') }}</th>
                            <th style="padding: 8px 4px; font-size:11px; text-align: center;">{{ __('ش3') }}</th>
                            <th style="background:#d6eaf8; font-size:11px; text-align: center;">{{ __('شهري') }}<br>(20)</th>
                            <th style="background:#d5f5e3; font-size:11px; text-align: center;">{{ __('نهائي') }}<br>(30)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentInfo['data'] as $subjectId => $data)
                            <tr style="text-align: center;">
                                <td class="subject-name text-primary" style="text-align: right;">{{ $data['subject']->{"name_".app()->getLocale()} ?? $data['subject']->name_ar ?? '-' }}</td>
                                
                                {{-- الفصل الأول --}}
                                <td>{{ $data['sem1_m1'] }}</td>
                                <td>{{ $data['sem1_m2'] }}</td>
                                <td>{{ $data['sem1_m3'] }}</td>
                                <td style="background:#eaf5fc; font-weight:600;">{{ round($data['sem1_monthly'], 1) }}</td>
                                <td style="background:#eafff0; font-weight:600;">{{ $data['sem1_final'] }}</td>
                                
                                {{-- الفصل الثاني --}}
                                <td>{{ $data['sem2_m1'] }}</td>
                                <td>{{ $data['sem2_m2'] }}</td>
                                <td>{{ $data['sem2_m3'] }}</td>
                                <td style="background:#eaf5fc; font-weight:600;">{{ round($data['sem2_monthly'], 1) }}</td>
                                <td style="background:#eafff0; font-weight:600;">{{ $data['sem2_final'] }}</td>
                                
                                {{-- المجموع الكلي --}}
                                <td style="font-weight:700; background:#fff3cd; color: {{ $data['year_total'] < 50 ? '#dc3545' : '#198754' }};">
                                    {{ round($data['year_total'], 1) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#1a5276; color:white; font-weight:bold;">
                            <td style="text-align: right;">{{ __('المجموع العام') }}</td>
                            <td colspan="10"></td>
                            <td style="font-size:14px; text-align: center;">{{ round($studentInfo['grandTotal'], 1) }} / {{ $studentInfo['maxPossible'] }}</td>
                        </tr>
                        <tr style="background:#f8f9fa; font-weight:bold;">
                            <td style="text-align: right; color:#333;">{{ __('النسبة المئوية') }}</td>
                            <td colspan="10"></td>
                            <td style="font-size:14px; text-align: center; color:#1a5276;">{{ $studentInfo['percentage'] }}%</td>
                        </tr>
                        <tr style="background:#f8f9fa; font-weight:bold;">
                            <td style="text-align: right; color:#333;">{{ __('التقدير') }}</td>
                            <td colspan="10"></td>
                            <td style="font-size:14px; text-align: center; color:{{ $studentInfo['percentage'] >= 60 ? '#198754' : '#dc3545' }};">{{ __($studentInfo['rating']) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
                <div class="crud-empty py-5 text-center">
                    <i class="fas fa-folder-open text-muted mb-3" style="font-size: 2rem;"></i>
                    <p class="text-muted">{{ __('لا توجد درجات مسجلة') }}</p>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="crud-empty py-5 text-center w-100">
        <i class="fas fa-users text-muted mb-3" style="font-size: 2rem;"></i>
        <p class="text-muted">{{ __('لا يوجد أبناء مسجلين') }}</p>
    </div>
@endforelse
</div>
@endsection
