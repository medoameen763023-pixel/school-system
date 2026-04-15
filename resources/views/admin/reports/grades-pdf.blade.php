<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <!--
        واجهة طباعة تقرير الدرجات (Grades PDF Report)
        تصميم مخصص للطباعة (أو التصدير كملف PDF) لتقرير درجات الطلاب في مادة معينة 
        لاختبار محدد (مثل شهري 1, نهائي)، يشمل إحصائية سريعة (المتوسط، الناجحين، الراسبين) 
        ويعرض درجات الطلاب بنسب مئوية وتنسيق ملائم للورق.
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
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: 600; color: #fff; display: inline-block; }
        .badge-success { background: #10b981; }
        .badge-danger { background: #ef4444; }
        .badge-secondary { background: #94a3b8; }
        .pct-high { color: #10b981; font-weight: 700; }
        .pct-mid { color: #3b82f6; font-weight: 700; }
        .pct-low { color: #f59e0b; font-weight: 700; }
        .pct-danger { color: #ef4444; font-weight: 700; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .summary-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .summary-table td { padding: 8px 12px; text-align: center; border: 1px solid #e2e8f0; }
        .summary-table .label { font-size: 10px; color: #64748b; }
        .summary-table .value { font-size: 18px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="header">
        <h1>@arfix(config('app.name', 'نظام إدارة المدرسة'))</h1>
        <h2>@arfix(__('Grades Report'))</h2>
        <p>@arfix(__('Semester')): {{ $selected_semester }} | @arfix(__('Exam Type')): @arfix(
            $selected_exam == 'monthly_1' ? __('شهري 1') : 
            ($selected_exam == 'monthly_2' ? __('شهري 2') : 
            ($selected_exam == 'monthly_3' ? __('شهري 3') : 
            __($selected_exam ?? '-')))
        )</p>
    </div>

    @if(isset($className))
    <div style="margin-bottom: 10px; font-size: 12px;">
        <strong>@arfix(__('Class')):</strong> @arfix($className)
        &nbsp; | &nbsp;
        <strong>@arfix(__('Section')):</strong> @arfix($sectionName)
        &nbsp; | &nbsp;
        <strong>@arfix(__('Subject')):</strong> @arfix($subjectName)
    </div>
    @endif

    @if($gradesData->count())
    @php
        $graded = $gradesData->filter(fn($r) => $r['grade'] !== null);
        $avg = $graded->count() > 0 ? round($graded->avg('grade'), 1) : 0;
        $passed = $graded->filter(fn($r) => ($r['max_grade'] > 0 ? ($r['grade'] / $r['max_grade'] * 100) : 0) >= 50)->count();
    @endphp

    <table class="summary-table">
        <tr>
            <td>
                <div class="value" style="color: #3b82f6;">{{ $avg }}</div>
                <div class="label">@arfix(__('Average'))</div>
            </td>
            <td>
                <div class="value" style="color: #10b981;">{{ $passed }}/{{ $graded->count() }}</div>
                <div class="label">@arfix(__('Passed'))</div>
            </td>
            <td>
                <div class="value" style="color: #ef4444;">{{ $graded->count() - $passed }}/{{ $graded->count() }}</div>
                <div class="label">@arfix(__('Failed'))</div>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>@arfix(__('Student Name'))</th>
                <th>@arfix(__('Grade'))</th>
                <th>@arfix(__('Percentage'))</th>
                <th>@arfix(__('Status'))</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gradesData as $i => $row)
            @php
                $pct = $row['max_grade'] > 0 && $row['grade'] !== null ? round(($row['grade'] / $row['max_grade']) * 100, 1) : null;
                $pctClass = $pct === null ? '' : ($pct >= 90 ? 'pct-high' : ($pct >= 70 ? 'pct-mid' : ($pct >= 50 ? 'pct-low' : 'pct-danger')));
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="text-align: right;">@arfix($row['student']->{'full_name_'.app()->getLocale()})</td>
                <td>
                    @if($row['grade'] !== null)
                        <strong>{{ $row['grade'] }}/{{ $row['max_grade'] }}</strong>
                    @else
                        <span style="color: #94a3b8;">—</span>
                    @endif
                </td>
                <td class="{{ $pctClass }}">{{ $pct !== null ? $pct.'%' : '—' }}</td>
                <td>
                    @if($pct !== null)
                        @if($pct >= 50)
                            <span class="badge badge-success">@arfix(__('Passed'))</span>
                        @else
                            <span class="badge badge-danger">@arfix(__('Failed'))</span>
                        @endif
                    @else
                        <span class="badge badge-secondary">@arfix(__('Not Graded'))</span>
                    @endif
                </td>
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
