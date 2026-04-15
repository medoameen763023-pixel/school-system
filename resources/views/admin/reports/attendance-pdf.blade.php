<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <!--
        واجهة طباعة تقرير الحضور (Attendance PDF Report)
        تصميم مخصص للطباعة (أو التصدير كملف PDF) لتقرير حضور غياب الطلاب،
        يعرض الجدول بتنسيق مناسب للورق بدون عناصر الواجهة (القوائم والأزرار).
    -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'amiri', sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @page { size: auto; margin: 0mm; }
        body { font-size: 12px; color: #1e293b; direction: rtl; padding: 15mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px solid #6366f1; padding-bottom: 15px; }
        .header h1 { font-size: 22px; color: #6366f1; margin-bottom: 5px; }
        .header h2 { font-size: 16px; color: #475569; margin-bottom: 3px; }
        .header p { font-size: 11px; color: #94a3b8; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead th { background: #6366f1; color: #fff; padding: 10px 8px; font-size: 11px; font-weight: 600; text-align: center; }
        tbody td { padding: 8px; text-align: center; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: 600; color: #fff; }
        .badge-success { background: #10b981; }
        .badge-danger { background: #ef4444; }
        .badge-warning { background: #f59e0b; color: #1e293b; }
        .badge-info { background: #06b6d4; }
        .pct-high { color: #10b981; font-weight: 700; }
        .pct-mid { color: #3b82f6; font-weight: 700; }
        .pct-low { color: #f59e0b; font-weight: 700; }
        .pct-danger { color: #ef4444; font-weight: 700; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>@arfix(config('app.name', 'نظام إدارة المدرسة'))</h1>
        <h2>@arfix(__('Attendance Report'))</h2>
        <p>@arfix(__('From')): {{ $date_from }} — @arfix(__('To')): {{ $date_to }}</p>
    </div>

    @if(isset($className))
    <div style="margin-bottom: 10px; font-size: 12px;">
        <strong>@arfix(__('Class')):</strong> @arfix($className)
        &nbsp; | &nbsp;
        <strong>@arfix(__('Section')):</strong> @arfix($sectionName)
    </div>
    @endif

    @if($attendanceData->count())
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>@arfix(__('Student Name'))</th>
                <th>@arfix(__('Present'))</th>
                <th>@arfix(__('Absent'))</th>
                <th>@arfix(__('Late'))</th>
                <th>@arfix(__('Excused'))</th>
                <th>@arfix(__('Total'))</th>
                <th>@arfix(__('Attendance Rate'))</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceData as $i => $row)
            @php
                $pctClass = $row['percentage'] >= 90 ? 'pct-high' : ($row['percentage'] >= 70 ? 'pct-mid' : ($row['percentage'] >= 50 ? 'pct-low' : 'pct-danger'));
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="text-align: right;">@arfix($row['student']->{'full_name_'.app()->getLocale()})</td>
                <td><span class="badge badge-success">{{ $row['present'] }}</span></td>
                <td><span class="badge badge-danger">{{ $row['absent'] }}</span></td>
                <td><span class="badge badge-warning">{{ $row['late'] }}</span></td>
                <td><span class="badge badge-info">{{ $row['excused'] }}</span></td>
                <td>{{ $row['total'] }}</td>
                <td class="{{ $pctClass }}">{{ $row['percentage'] }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p style="text-align: center; padding: 30px; color: #94a3b8;">@arfix(__('No data available'))</p>
    @endif

    <div class="footer">
        <p>@arfix(config('app.name')) — @arfix(__('Printed on')): {{ now()->format('Y-m-d H:i') }}</p>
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
