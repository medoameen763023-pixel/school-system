<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
{!! "\xEF\xBB\xBF" !!}

<table border="1" cellpadding="5" cellspacing="0" style="text-align: center; border-collapse: collapse;">
    <thead>
        <!-- Top header row for Subjects -->
        <tr style="background-color: #1a5276; color: white;">
            <th rowspan="3" style="vertical-align:middle; width:200px;">{{ __('اسم الطالب') }}</th>
            @foreach($subjects as $subject)
                <th colspan="11" style="background-color: #2c3e50;">{{ $subject->{'name_'.app()->getLocale()} }}</th>
            @endforeach
            <th rowspan="3" style="vertical-align:middle; background-color: #c9302c; color: white;">{{ __('المجموع العام') }}</th>
            <th rowspan="3" style="vertical-align:middle; background-color: #1a5276; color: white;">{{ __('النسبة') }}</th>
            <th rowspan="3" style="vertical-align:middle; background-color: #f39c12; color: white;">{{ __('التقدير') }}</th>
        </tr>
        <!-- Second header row for Semesters -->
        <tr style="background-color: #34495e; color: white;">
            @foreach($subjects as $subject)
                <th colspan="5" style="background-color: #1a6f9e;">{{ __('الفصل الأول') }}</th>
                <th colspan="5" style="background-color: #1a8f4e;">{{ __('الفصل الثاني') }}</th>
                <th rowspan="2" style="background-color: #c9302c; vertical-align:middle;">{{ __('كلي') }}<br>(100)</th>
            @endforeach
        </tr>
        <!-- Third header row for Breakdown -->
        <tr style="background-color: #e9ecef; color: #333;">
            @foreach($subjects as $subject)
                <!-- Sem 1 -->
                <th>{{ __('ش1') }}</th>
                <th>{{ __('ش2') }}</th>
                <th>{{ __('ش3') }}</th>
                <th style="background-color: #d6eaf8;">{{ __('شهري') }} (20)</th>
                <th style="background-color: #d5f5e3;">{{ __('نهائي') }} (30)</th>
                <!-- Sem 2 -->
                <th>{{ __('ش1') }}</th>
                <th>{{ __('ش2') }}</th>
                <th>{{ __('ش3') }}</th>
                <th style="background-color: #d6eaf8;">{{ __('شهري') }} (20)</th>
                <th style="background-color: #d5f5e3;">{{ __('نهائي') }} (30)</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
            @php 
                $studentTotal = 0; 
                $subjectCount = $subjects->count(); 
            @endphp
            <tr>
                <td style="text-align:right; font-weight:bold;">{{ $student->{'full_name_'.app()->getLocale()} }}</td>
                
                @foreach($subjects as $subject)
                    @php
                        $data = $gradeData[$student->id][$subject->id] ?? null;
                        $grades = $data ? $data['grades'] : collect();
                        $yearTotal = $data ? $data['year_total'] : 0;
                        $studentTotal += $yearTotal;
                        $subjectColor = $yearTotal >= 50 ? '#198754' : '#dc3545';
                    @endphp
                    
                    {{-- Semester 1 --}}
                    <td>{{ $grades->get('1_monthly_1')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('1_monthly_2')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('1_monthly_3')->grade ?? '-' }}</td>
                    <td style="background-color: #eaf5fc; font-weight:bold;">{{ $data ? round($data['sem1_monthly'], 1) : '-' }}</td>
                    <td style="background-color: #eafff0; font-weight:bold;">{{ $grades->get('1_final')->grade ?? '-' }}</td>
                    
                    {{-- Semester 2 --}}
                    <td>{{ $grades->get('2_monthly_1')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('2_monthly_2')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('2_monthly_3')->grade ?? '-' }}</td>
                    <td style="background-color: #eaf5fc; font-weight:bold;">{{ $data ? round($data['sem2_monthly'], 1) : '-' }}</td>
                    <td style="background-color: #eafff0; font-weight:bold;">{{ $grades->get('2_final')->grade ?? '-' }}</td>
                    
                    {{-- Total for Subject --}}
                    <td style="font-weight:bold; color:{{ $subjectColor }}; background-color: #fff3cd;">{{ round($yearTotal, 1) }}</td>
                @endforeach
                
                {{-- Final Aggregation --}}
                @php
                    $maxTotal = $subjectCount * 100;
                    $pct = $maxTotal > 0 ? round(($studentTotal / $maxTotal) * 100, 1) : 0;
                    $rating = \App\Models\Grade::getRating($pct);
                @endphp
                
                <td style="font-weight:bold; background-color: #f39c12; color:white;">{{ round($studentTotal, 1) }}</td>
                <td style="font-weight:bold; direction:ltr;">{{ $pct }}%</td>
                <td style="font-weight:bold;">{{ $rating }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
