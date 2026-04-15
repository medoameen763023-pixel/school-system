{{-- قالب كود طباعة كشف الدرجات (Grade Report PDF) --}}
@extends('pdf.layout')

@section('pdf-content')
<h2 style="text-align:center; color:#1a5276;">@arfix('كشف درجات الطالب')</h2>
<p style="text-align:center; color:#888;">@arfix('العام الدراسي'): {{ $academic_year ?? '' }}</p>

<table style="border:none; margin-bottom:20px;">
    <tr>
        <td style="border:none; width:50%;"><span class="info-label">@arfix('اسم الطالب'):</span> <strong>@arfix($student->user->name ?? $student->full_name_ar)</strong></td>
        <td style="border:none;"><span class="info-label">@arfix('الفصل'):</span> @arfix($student->schoolClass->name_ar ?? '-')</td>
    </tr>
    <tr>
        <td style="border:none;"><span class="info-label">@arfix('الشعبة'):</span> @arfix($student->section->name ?? '-')</td>
        <td style="border:none;"><span class="info-label">@arfix('التاريخ'):</span> {{ now()->format('Y-m-d') }}</td>
    </tr>
</table>

@if(count($gradeData) > 0)
<table style="font-size:10px;">
    <thead>
        <tr style="background:#1a5276; color:white;">
            <th rowspan="2" style="vertical-align:middle;">@arfix('المادة')</th>
            <th colspan="5" style="background:#1a6f9e;">@arfix('الفصل الأول') (50)</th>
            <th colspan="5" style="background:#1a8f4e;">@arfix('الفصل الثاني') (50)</th>
            <th rowspan="2" style="vertical-align:middle; background:#c9302c;">@arfix('المجموع')<br>(100)</th>
        </tr>
        <tr style="background:#e9ecef; color:#333; font-size:9px;">
            <th>@arfix('ش1')</th>
            <th>@arfix('ش2')</th>
            <th>@arfix('ش3')</th>
            <th style="background:#d6eaf8;">@arfix('شهري')<br>(20)</th>
            <th style="background:#d5f5e3;">@arfix('نهائي')<br>(30)</th>
            <th>@arfix('ش1')</th>
            <th>@arfix('ش2')</th>
            <th>@arfix('ش3')</th>
            <th style="background:#d6eaf8;">@arfix('شهري')<br>(20)</th>
            <th style="background:#d5f5e3;">@arfix('نهائي')<br>(30)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gradeData as $subjectId => $data)
        <tr>
            <td style="text-align:right; font-weight:600;">@arfix($data['subject']->name_ar ?? '-')</td>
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
            <td>@arfix('المجموع العام')</td>
            <td colspan="10"></td>
            <td style="font-size:13px;">{{ round($grandTotal, 1) }} / {{ $maxPossible }}</td>
        </tr>
        <tr style="background:#f8f9fa; font-weight:bold;">
            <td>@arfix('النسبة المئوية')</td>
            <td colspan="10"></td>
            <td style="font-size:13px; color:#1a5276;">{{ $percentage }}%</td>
        </tr>
        <tr style="background:#f8f9fa; font-weight:bold;">
            <td>@arfix('التقدير')</td>
            <td colspan="10"></td>
            <td style="font-size:14px; color:{{ $percentage >= 60 ? '#198754' : '#dc3545' }};">@arfix($rating)</td>
        </tr>
    </tfoot>
</table>
@else
<p style="text-align: center; color: #999; margin: 30px;">@arfix('لا يوجد درجات مسجلة')</p>
@endif

<div style="margin-top:40px;">
    <table style="border:none; width:100%;">
        <tr>
            <td style="border:none; text-align:center; width:33%;"><div class="signature-line">@arfix('معلم الفصل')</div></td>
            <td style="border:none; text-align:center; width:33%;"><div class="signature-line">@arfix('المشرف الأكاديمي')</div></td>
            <td style="border:none; text-align:center; width:33%;"><div class="signature-line">@arfix('مدير المدرسة')</div></td>
        </tr>
    </table>
</div>
@endsection
