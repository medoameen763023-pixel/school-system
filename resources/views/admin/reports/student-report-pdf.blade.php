@extends('pdf.layout')

@section('pdf-content')
<!--
    واجهة طباعة تقرير الطالب الأكاديمي
    تقرير متكامل يخص طالباً واحداً، يتم تصديره للطباعة ليتم تسليمه للطالب أو ولي أمره.
    يشمل البيانات الأساسية، ملخص شامل للحضور والغياب، وكشف درجات تفصيلي
    لجميع المواد لكلا الفصلين الدراسيين، والمجموع العام والنسبة المئوية.
-->
<h2 style="text-align: center; color: #1a5276;">@arfix('تقرير الطالب')</h2>

<table class="data-table" style="margin-bottom: 20px;">
    <tr>
        <td style="font-weight: bold; width: 30%; background: #f0f0f0;">@arfix('اسم الطالب')</td>
        <td>@arfix($student->full_name_ar ?? $student->user->name ?? '-')</td>
        <td style="font-weight: bold; width: 20%; background: #f0f0f0;">@arfix('رقم الهوية')</td>
        <td>{{ $student->national_id ?? '-' }}</td>
    </tr>
    <tr>
        <td style="font-weight: bold; background: #f0f0f0;">@arfix('الفصل')</td>
        <td>@arfix($student->schoolClass->{'name_'.app()->getLocale()} ?? '-')</td>
        <td style="font-weight: bold; background: #f0f0f0;">@arfix('الشعبة')</td>
        <td>@arfix($student->section->section_name ?? '-')</td>
    </tr>
</table>

{{-- الحضور --}}
<h3 style="color: #1a5276; border-bottom: 2px solid #1a5276; padding-bottom: 5px;">@arfix('ملخص الحضور')</h3>
<table class="data-table" style="margin-bottom: 20px;">
    <thead>
        <tr>
            <th style="background: #2e86c1; color: white;">@arfix('حاضر')</th>
            <th style="background: #e74c3c; color: white;">@arfix('غائب')</th>
            <th style="background: #f39c12; color: white;">@arfix('متأخر')</th>
            <th style="background: #27ae60; color: white;">@arfix('مستأذن')</th>
            <th style="background: #8e44ad; color: white;">@arfix('الإجمالي')</th>
            <th style="background: #1a5276; color: white;">@arfix('النسبة')</th>
        </tr>
    </thead>
    <tbody>
        <tr style="text-align: center; font-weight: bold;">
            <td>{{ $present }}</td>
            <td>{{ $absent }}</td>
            <td>{{ $late }}</td>
            <td>{{ $excused }}</td>
            <td>{{ $total }}</td>
            <td>{{ $attendancePct }}%</td>
        </tr>
    </tbody>
</table>

{{-- الدرجات --}}
<h3 style="color: #1a5276; border-bottom: 2px solid #1a5276; padding-bottom: 5px; margin-top: 20px;">@arfix('كشف الدرجات التفصيلي')</h3>
@if(count($gradeData) > 0)
<table class="data-table" style="font-size:11px; margin-bottom: 20px; text-align: center;">
    <thead>
        <tr style="background:#1a5276; color:white;">
            <th rowspan="2" style="vertical-align:middle; text-align: center;">@arfix('المادة')</th>
            <th colspan="5" style="background:#1a6f9e; text-align: center;">@arfix('الفصل الأول') (50)</th>
            <th colspan="5" style="background:#1a8f4e; text-align: center;">@arfix('الفصل الثاني') (50)</th>
            <th rowspan="2" style="vertical-align:middle; background:#c9302c; text-align: center;">@arfix('المجموع')<br>(100)</th>
        </tr>
        <tr style="background:#e9ecef; color:#333; font-size:10px;">
            <th style="text-align: center;">@arfix('ش1')</th>
            <th style="text-align: center;">@arfix('ش2')</th>
            <th style="text-align: center;">@arfix('ش3')</th>
            <th style="background:#d6eaf8; text-align: center;">@arfix('شهري')<br>(20)</th>
            <th style="background:#d5f5e3; text-align: center;">@arfix('نهائي')<br>(30)</th>
            <th style="text-align: center;">@arfix('ش1')</th>
            <th style="text-align: center;">@arfix('ش2')</th>
            <th style="text-align: center;">@arfix('ش3')</th>
            <th style="background:#d6eaf8; text-align: center;">@arfix('شهري')<br>(20)</th>
            <th style="background:#d5f5e3; text-align: center;">@arfix('نهائي')<br>(30)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gradeData as $subjectId => $data)
        <tr>
            <td style="text-align:right; font-weight:600;">@arfix($data['subject']->{'name_'.app()->getLocale()} ?? $data['subject']->name_ar ?? '-')</td>
            <td>{{ $data['sem1_m1'] }}</td>
            <td>{{ $data['sem1_m2'] }}</td>
            <td>{{ $data['sem1_m3'] }}</td>
            <td style="background:#eaf5fc; font-weight:600;">{{ round($data['sem1_monthly'], 1) }}</td>
            <td style="background:#eafff0; font-weight:600;">{{ $data['sem1_final'] }}</td>
            <td>{{ $data['sem2_m1'] }}</td>
            <td>{{ $data['sem2_m2'] }}</td>
            <td>{{ $data['sem2_m3'] }}</td>
            <td style="background:#eaf5fc; font-weight:600;">{{ round($data['sem2_monthly'], 1) }}</td>
            <td style="background:#eafff0; font-weight:600;">{{ $data['sem2_final'] }}</td>
            <td style="font-weight:700; background:#fff3cd;">{{ round($data['year_total'], 1) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background:#1a5276; color:white; font-weight:bold;">
            <td style="text-align: right;">@arfix('المجموع العام')</td>
            <td colspan="10"></td>
            <td style="font-size:13px;">{{ round($grandTotal, 1) }} / {{ $maxPossible }}</td>
        </tr>
        <tr style="background:#f8f9fa; font-weight:bold;">
            <td style="text-align: right;">@arfix('النسبة المئوية')</td>
            <td colspan="10"></td>
            <td style="font-size:13px; color:#1a5276;">{{ $percentage }}%</td>
        </tr>
        <tr style="background:#f8f9fa; font-weight:bold;">
            <td style="text-align: right;">@arfix('التقدير')</td>
            <td colspan="10"></td>
            <td style="font-size:14px; color:{{ $percentage >= 60 ? '#198754' : '#dc3545' }};">@arfix($rating)</td>
        </tr>
    </tfoot>
</table>
@endif

{{-- الجدول الدراسي --}}
<h3 style="color: #1a5276; border-bottom: 2px solid #1a5276; padding-bottom: 5px; margin-top: 30px; page-break-before: always;">@arfix('الجدول الدراسي الأسبوعي')</h3>
@if(!empty($timetable))
<table class="data-table" style="font-size:11px; margin-bottom: 20px; text-align: center;">
    <thead>
        <tr style="background:#1a5276; color:white;">
            <th style="width: 12%;">@arfix('اليوم / الحصة')</th>
            @for($i=1; $i<=7; $i++)
                <th>@arfix('الحصة') {{ $i }}</th>
            @endfor
        </tr>
    </thead>
    <tbody>
        @php
            $days = [
                1 => 'الأحد',
                2 => 'الاثنين',
                3 => 'الثلاثاء',
                4 => 'الأربعاء',
                5 => 'الخميس',
            ];
        @endphp
        @foreach($days as $dayNum => $dayName)
            <tr>
                <td style="background: #f0f0f0; font-weight: bold;">@arfix($dayName)</td>
                @for($period=1; $period<=7; $period++)
                    @php
                        $entry = $timetable[$dayNum][$period] ?? null;
                    @endphp
                    <td>
                        @if($entry)
                            <div style="font-weight: bold; margin-bottom: 3px;">@arfix($entry->subject->{'name_'.app()->getLocale()} ?? $entry->subject->name_ar ?? '')</div>
                            <div style="font-size: 9px; color: #555;">@arfix($entry->teacher->{'full_name_'.app()->getLocale()} ?? $entry->teacher->user->full_name_ar ?? '')</div>
                        @else
                            <span style="color: #ccc;">-</span>
                        @endif
                    </td>
                @endfor
            </tr>
        @endforeach
    </tbody>
</table>
@else
<p style="text-align: center; color: #999;">@arfix('لا يوجد جدول دراسي مسجل لهذا الطالب.')</p>
@endif

@endsection
