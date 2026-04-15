@extends('pdf.layout')

@section('pdf-content')
<!--
    واجهة طباعة التقرير الشهري (Monthly PDF Report)
    تصميم مخصص للطباعة (تصدير كـ PDF) يعرض ملخص غياب/حضور الطلاب
    وإحصائيات الإجازات لشهر معين، معدة للطباعة المباشرة من المتصفح.
-->
<h2 style="text-align: center; color: #1a5276;">@arfix(__('Comprehensive Monthly Report')) — @arfix($monthName) {{ $year }}</h2>

<h3 style="color: #1a5276; border-bottom: 2px solid #1a5276; padding-bottom: 5px;">@arfix(__('Student Attendance Statistics'))</h3>
@if(count($attendanceStats) > 0)
<table class="data-table" style="margin-bottom: 20px;">
    <thead>
        <tr>
            <th style="background: #2e86c1; color: white;">@arfix(__('Section'))</th>
            <th style="background: #2e86c1; color: white;">@arfix(__('Class'))</th>
            <th style="background: #2e86c1; color: white;">@arfix(__('Students'))</th>
            <th style="background: #27ae60; color: white;">@arfix(__('Present'))</th>
            <th style="background: #e74c3c; color: white;">@arfix(__('Absent'))</th>
            <th style="background: #f39c12; color: white;">@arfix(__('Late'))</th>
            <th style="background: #1a5276; color: white;">@arfix(__('Rate'))</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendanceStats as $stat)
        <tr>
            <td>@arfix($stat['section']->section_name)</td>
            <td>@arfix($stat['section']->schoolClass->{'name_'.app()->getLocale()} ?? '-')</td>
            <td style="text-align: center;">{{ $stat['total_students'] }}</td>
            <td style="text-align: center; color: #27ae60;">{{ $stat['present'] }}</td>
            <td style="text-align: center; color: #e74c3c;">{{ $stat['absent'] }}</td>
            <td style="text-align: center; color: #f39c12;">{{ $stat['late'] }}</td>
            <td style="text-align: center; font-weight: bold;">{{ $stat['percentage'] }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<h3 style="color: #1a5276; border-bottom: 2px solid #1a5276; padding-bottom: 5px;">@arfix(__('Leave Requests'))</h3>
<table class="data-table">
    <tr>
        <td style="background: #2e86c1; color: white; font-weight: bold;">@arfix(__('Pending'))</td>
        <td style="text-align: center;">{{ $pendingLeaves }}</td>
        <td style="background: #27ae60; color: white; font-weight: bold;">@arfix(__('Approved'))</td>
        <td style="text-align: center;">{{ $approvedLeaves }}</td>
        <td style="background: #e74c3c; color: white; font-weight: bold;">@arfix(__('Rejected'))</td>
        <td style="text-align: center;">{{ $rejectedLeaves }}</td>
    </tr>
</table>
@endsection
