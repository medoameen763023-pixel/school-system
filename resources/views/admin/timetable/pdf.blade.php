<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <!--
        واجهة طباعة الجدول الدراسي (Timetable PDF Report)
        تصميم مخصص للطباعة (تصدير كـ PDF) لجدول الحصص الخاص بصف وشعبة محددين،
        يعرض الجدول بتنسيق مناسب للورق حيث الأيام عمودياً والفترات (الحصص) أفقياً.
    -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DejaVu Sans', 'Cairo', sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @page { size: auto; margin: 0mm; }
        body { font-size: 11px; color: #1e293b; direction: rtl; padding: 15mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #6366f1; padding-bottom: 12px; }
        .header h1 { font-size: 20px; color: #6366f1; margin-bottom: 4px; }
        .header h2 { font-size: 14px; color: #475569; }
        .header p { font-size: 10px; color: #94a3b8; margin-top: 4px; }
        .info { margin-bottom: 12px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 5px; text-align: center; vertical-align: middle; }
        thead th { background: #6366f1; color: #fff; font-size: 11px; font-weight: 600; }
        thead th.day-header { background: #4f46e5; min-width: 70px; }
        .cell-content { background: #f0f9ff; border-radius: 4px; padding: 4px; border: 1px solid #bae6fd; }
        .cell-subject { font-weight: 700; font-size: 11px; color: #1e293b; }
        .cell-teacher { font-size: 9px; color: #64748b; margin-top: 2px; }
        .cell-time { font-size: 8px; color: #94a3b8; margin-top: 1px; }
        .empty-cell { color: #cbd5e1; font-size: 18px; }
        .footer { margin-top: 15px; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name', 'نظام إدارة المدرسة') }}</h1>
        <h2>{{ __('Class Schedule') }}</h2>
        <p>{{ __('Academic Year') }}: {{ date('Y') }}</p>
    </div>

    <div class="info">
        <strong>{{ __('Class') }}:</strong> {{ $className }}
        &nbsp; | &nbsp;
        <strong>{{ __('Section') }}:</strong> {{ $sectionName }}
    </div>

    @php
        $days = [
            1 => __('Sunday'),
            2 => __('Monday'),
            3 => __('Tuesday'),
            4 => __('Wednesday'),
            5 => __('Thursday'),
        ];
    @endphp

    <table>
        <thead>
            <tr>
                <th class="day-header">{{ __('Day / Period') }}</th>
                @for($i=1; $i<=7; $i++)
                    <th>{{ __('Period') }} {{ $i }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach($days as $dayNum => $dayName)
            <tr>
                <th style="background: #f1f5f9; color: #475569; font-weight: 700;">{{ $dayName }}</th>
                @for($period=1; $period<=7; $period++)
                    @php $entry = $timetable[$dayNum][$period] ?? null; @endphp
                    <td>
                        @if($entry)
                            <div class="cell-content">
                                <div class="cell-subject">{{ $entry->subject->{'name_'.app()->getLocale()} }}</div>
                                <div class="cell-teacher">{{ $entry->teacher->{'full_name_'.app()->getLocale()} }}</div>
                                <div class="cell-time">{{ $entry->start_time }} - {{ $entry->end_time }}</div>
                            </div>
                        @else
                            <span class="empty-cell">—</span>
                        @endif
                    </td>
                @endfor
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>{{ config('app.name') }} — {{ __('Printed on') }}: {{ now()->format('Y-m-d H:i') }}</p>
    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                if (window.self === window.top) {
                    window.close();
                }
            };
        };
    </script>
</body>
</html>
