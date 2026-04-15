{{--
    قالب طباعة التقرير الذكي — تصميم رسمي مدمج في صفحة واحدة
    يطابق هوية المدرسة (نفس ألوان الشهادات والكشوف)
    مُحسَّن ليكون كل المحتوى في صفحة واحدة عند الطباعة
--}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>{{ __('تقرير ذكي') }} — {{ $report->month }}</title>
    <style>
        /* ── إعدادات أساسية مدمجة ── */
        * { font-family: 'amiri', 'Tajawal', sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: A4; margin: 8mm 10mm; }
        body { direction: rtl; padding: 8mm 10mm; color: #333; font-size: 10px; line-height: 1.4; }

        /* ── ترويسة المدرسة ── */
        .header { text-align: center; border-bottom: 3px double #1a5276; padding-bottom: 8px; margin-bottom: 8px; }
        .header h1 { color: #1a5276; font-size: 18px; margin-bottom: 2px; }
        .header p { color: #777; font-size: 9px; }

        /* ── عنوان التقرير ── */
        .report-title { text-align: center; background: #1a5276; color: white; padding: 5px 12px; border-radius: 4px; margin: 6px 0; font-size: 13px; font-weight: bold; }

        /* ── صندوق المعلومات ── */
        .info-box { background: #eaf2f8; border: 1.5px solid #1a5276; border-radius: 4px; padding: 6px 10px; margin: 6px 0; display: flex; flex-wrap: wrap; gap: 4px 20px; font-size: 10px; }
        .info-box .item { display: inline; }
        .info-box .label { font-weight: bold; color: #555; }
        .info-box .value { color: #1a5276; font-weight: bold; }

        /* ── الجداول ── */
        table { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 9px; }
        table th, table td { border: 1px solid #ccc; padding: 3px 6px; text-align: right; }
        table th { background: #1a5276; color: white; font-weight: bold; font-size: 9px; }
        table tr:nth-child(even) { background: #f8f9fa; }

        /* ── ملخص الحضور ── */
        .att-row { display: flex; gap: 8px; margin: 6px 0; }
        .att-box { flex: 1; text-align: center; background: #eaf2f8; border: 1px solid #1a5276; border-radius: 4px; padding: 4px; }
        .att-box .num { font-size: 14px; font-weight: bold; color: #1a5276; }
        .att-box .lbl { font-size: 8px; color: #666; }

        /* ── النص التحليلي المُنسَّق ── */
        .narrative {
            border: 1.5px solid #1a5276;
            border-radius: 4px;
            margin: 6px 0;
            font-size: 9.5px;
            line-height: 1.5;
            overflow: hidden;
        }
        .narrative-header {
            background: #1a5276;
            color: white;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: bold;
        }
        .narrative-body {
            padding: 8px 10px;
            white-space: pre-wrap;
            background: #fafbfd;
        }

        /* ── الشارات ── */
        .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; color: white; font-size: 8px; font-weight: bold; }
        .bg { background: #27ae60; } .bw { background: #f39c12; } .bd { background: #e74c3c; }

        /* ── التوقيعات ── */
        .signatures { margin-top: 10px; display: flex; justify-content: space-between; }
        .sig-box { text-align: center; width: 30%; border-top: 1px solid #333; padding-top: 4px; font-size: 9px; font-weight: bold; }

        /* ── التذييل ── */
        .footer { text-align: center; margin-top: 8px; border-top: 1px solid #ccc; padding-top: 4px; color: #999; font-size: 8px; }

        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>

{{-- ═══ ترويسة المدرسة ═══ --}}
<div class="header">
    <h1>{{ config('app.name', 'المدرسة') }}</h1>
    <p>{{ __('العام الدراسي') }}: {{ $report->academic_year }} | {{ __('الفصل') }}: {{ $report->semester }}</p>
</div>

{{-- ═══ عنوان التقرير ═══ --}}
<div class="report-title">
    @if($report->type === 'student')
        {{ __('تقرير الأداء الشهري للطالب') }}
    @elseif($report->type === 'class')
        {{ __('تقرير أداء الصف الدراسي') }}
    @else
        {{ __('الملخص التنفيذي — أداء المدرسة') }}
    @endif
</div>

{{-- ═══ معلومات التقرير ═══ --}}
<div class="info-box">
    @if($report->type === 'student')
        <span class="item"><span class="label">{{ __('الطالب') }}:</span> <span class="value">{{ $report->student->full_name_ar ?? '' }}</span></span>
        <span class="item"><span class="label">{{ __('الرقم') }}:</span> {{ $report->student->student_id ?? '' }}</span>
        <span class="item"><span class="label">{{ __('الصف') }}:</span> {{ $report->schoolClass->name_ar ?? '' }}</span>
        <span class="item"><span class="label">{{ __('الشعبة') }}:</span> {{ $report->section->section_name ?? '' }}</span>
    @elseif($report->type === 'class')
        <span class="item"><span class="label">{{ __('الصف') }}:</span> <span class="value">{{ $report->schoolClass->name_ar ?? '' }}</span></span>
        <span class="item"><span class="label">{{ __('الشعبة') }}:</span> <span class="value">{{ $report->section->section_name ?? '' }}</span></span>
    @endif
    <span class="item"><span class="label">{{ __('الشهر') }}:</span> {{ $report->month }}</span>
    <span class="item"><span class="label">{{ __('التاريخ') }}:</span> {{ $report->created_at->format('Y-m-d') }}</span>
</div>

{{-- ═══ جدول الدرجات (تقرير الطالب) ═══ --}}
@if($report->type === 'student' && !empty($report->content['subject_grades']))
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>{{ __('المادة') }}</th>
            <th>{{ __('النسبة') }}</th>
            <th>{{ __('التقدير') }}</th>
            <th>{{ __('الاتجاه') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($report->content['subject_grades'] as $i => $sg)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $sg['name'] }}</td>
            <td style="text-align:center;">
                <span class="badge {{ $sg['percentage'] >= 80 ? 'bg' : ($sg['percentage'] >= 60 ? 'bw' : 'bd') }}">{{ $sg['percentage'] }}%</span>
            </td>
            <td style="text-align:center;">{{ $sg['rating'] }}</td>
            <td style="text-align:center;">
                @php $trend = $report->content['trends'][$i] ?? null; @endphp
                @if($trend && $trend['direction'] === 'improving')
                    <span style="color:#27ae60;">▲ +{{ $trend['change_percent'] }}%</span>
                @elseif($trend && $trend['direction'] === 'declining')
                    <span style="color:#e74c3c;">▼ {{ $trend['change_percent'] }}%</span>
                @else —
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@if(!empty($report->content['attendance']))
@php $att = $report->content['attendance']; @endphp
<div class="att-row">
    <div class="att-box"><div class="lbl">{{ __('حاضر') }}</div><div class="num" style="color:#27ae60;">{{ $att['present'] }}</div></div>
    <div class="att-box"><div class="lbl">{{ __('غائب') }}</div><div class="num" style="color:#e74c3c;">{{ $att['absent'] }}</div></div>
    <div class="att-box"><div class="lbl">{{ __('متأخر') }}</div><div class="num" style="color:#f39c12;">{{ $att['late'] }}</div></div>
    <div class="att-box"><div class="lbl">{{ __('نسبة الحضور') }}</div><div class="num">{{ $att['percentage'] }}%</div></div>
</div>
@endif
@endif

{{-- ═══ التحليل والتوصيات (مُنسَّق بهوية المدرسة) ═══ --}}
<div class="narrative">
    <div class="narrative-header"><i class="fas fa-chart-line"></i> {{ __('التحليل والتوصيات') }}</div>
    <div class="narrative-body">{{ $report->narrative }}</div>
</div>

{{-- ═══ التوقيعات ═══ --}}
<div class="signatures">
    <div class="sig-box">{{ __('معلم الفصل') }}</div>
    <div class="sig-box">{{ __('المشرف الأكاديمي') }}</div>
    <div class="sig-box">{{ __('مدير المدرسة') }}</div>
</div>

{{-- ═══ التذييل ═══ --}}
<div class="footer">{{ __('طُبع بتاريخ') }}: {{ now()->format('Y-m-d H:i') }} | {{ config('app.name') }} — {{ __('تقرير مُولّد آلياً') }}</div>

<script>
window.onload = function() { window.print(); window.onafterprint = function() { if (window.self === window.top) window.close(); }; }
</script>
</body>
</html>
