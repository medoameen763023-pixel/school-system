{{-- قالب كود طباعة شهادة نهاية العام للطالب (Certificate PDF) --}}
@extends('pdf.layout')

@section('pdf-content')
<h2 style="text-align:center; color:#1a5276; margin-bottom:5px;">@arfix('شهادة نهاية العام الدراسي')</h2>
<p style="text-align:center; color:#888; margin-top:0;">@arfix('العام الدراسي'): {{ $academic_year ?? '' }}</p>

{{-- معلومات الطالب --}}
<table style="border:none; margin-bottom:15px;">
    <tr>
        <td style="border:none; width:50%;"><span class="info-label">@arfix('اسم الطالب'):</span> <strong style="color:#1a5276;">@arfix($student->user->name ?? $student->full_name_ar)</strong></td>
        <td style="border:none;"><span class="info-label">@arfix('الرقم الدراسي'):</span> <strong>{{ $student->student_id }}</strong></td>
    </tr>
    <tr>
        <td style="border:none;"><span class="info-label">@arfix('الصف'):</span> @arfix($student->schoolClass->name_ar ?? '-')</td>
        <td style="border:none;"><span class="info-label">@arfix('الشعبة'):</span> @arfix($student->section->name ?? '-')</td>
    </tr>
</table>

{{-- جدول الدرجات --}}
@if(count($gradeData) > 0)
<table style="font-size:11px;">
    <thead>
        <tr style="background:#1a5276; color:white;">
            <th>#</th>
            <th>@arfix('المادة')</th>
            <th>@arfix('الفصل الأول') (50)</th>
            <th>@arfix('الفصل الثاني') (50)</th>
            <th>@arfix('المجموع') (100)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gradeData as $i => $data)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td style="text-align:right;">@arfix($data['subject']->name_ar ?? '-')</td>
            <td style="text-align:center; font-weight:600;">{{ round($data['sem1_total'], 1) }}</td>
            <td style="text-align:center; font-weight:600;">{{ round($data['sem2_total'], 1) }}</td>
            @php $color = $data['year_total'] >= 50 ? '#198754' : '#dc3545'; @endphp
            <td style="text-align:center; font-weight:700; color:{{ $color }};">{{ round($data['year_total'], 1) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background:#1a5276; color:white; font-weight:bold;">
            <td colspan="2">@arfix('المجموع العام')</td>
            <td colspan="2"></td>
            <td style="font-size:14px;">{{ round($grandTotal, 1) }} / {{ $maxPossible }}</td>
        </tr>
    </tfoot>
</table>

{{-- مربع الملخص --}}
<div style="margin:20px 0; padding:15px; background:#eaf2f8; border:2px solid #1a5276; border-radius:8px; text-align:center;">
    <table style="border:none; width:100%;">
        <tr>
            <td style="border:none; text-align:center; width:33%;">
                <div style="font-size:10px; color:#666;">@arfix('النسبة المئوية')</div>
                <div style="font-size:22px; font-weight:bold; color:#1a5276;">{{ $percentage }}%</div>
            </td>
            <td style="border:none; text-align:center; width:33%;">
                <div style="font-size:10px; color:#666;">@arfix('التقدير')</div>
                <div style="font-size:22px; font-weight:bold; color:{{ $percentage >= 60 ? '#198754' : '#dc3545' }};">@arfix($rating)</div>
            </td>
            <td style="border:none; text-align:center; width:33%;">
                <div style="font-size:10px; color:#666;">@arfix('الحالة')</div>
                <div style="font-size:22px; font-weight:bold; color:{{ $percentage >= 50 ? '#198754' : '#dc3545' }};">
                    @arfix($percentage >= 50 ? 'ناجح' : 'راسب')
                </div>
            </td>
        </tr>
    </table>
</div>
@else
<p style="text-align:center; color:#999; margin:30px;">@arfix('لا توجد درجات مسجلة للعام الدراسي الحالي')</p>
@endif

{{-- التوقيعات --}}
<div style="margin-top:40px;">
    <table style="border:none; width:100%;">
        <tr>
            <td style="border:none; text-align:center; width:33%;">
                <div class="signature-line">@arfix('معلم الفصل')</div>
            </td>
            <td style="border:none; text-align:center; width:33%;">
                <div class="signature-line">@arfix('المشرف الأكاديمي')</div>
            </td>
            <td style="border:none; text-align:center; width:33%;">
                <div class="signature-line">@arfix('مدير المدرسة')</div>
            </td>
        </tr>
    </table>
</div>

<div style="text-align:center; margin-top:20px;">
    <p style="font-size:10px; color:#999;">@arfix('ختم المدرسة') ________________</p>
</div>
@endsection
