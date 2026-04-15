@extends('layouts.app')

@section('header')
    <i class="fas fa-chart-bar"></i> {{ __('Attendance Report') }}
@endsection

@section('content')
<!--
    واجهة تقرير الحضور (Attendance Report)
    تسمح للإدارة بتوليد واستعراض تقرير متكامل لحضور وغياب الطلاب
    خلال فترة زمنية محددة لصف وشعبة معينة، مع عرض إحصائيات المجموع ونسبة الحضور لكل طالب،
    وتوفر أزراراً لطباعة التقرير أو تصديره إلى PDF.
-->
<div class="card">
    <div class="card-header">{{ __('Attendance Report') }}</div>
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 20px;">
            <div class="form-group">
                <label>{{ __('Class') }}</label>
                <select name="class_id" id="classSelect" class="form-control" required>
                    <option value="">{{ __('Select Class') }}</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>
                            {{ $class->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>{{ __('Section') }}</label>
                <select name="section_id" id="sectionSelect" class="form-control" required>
                    <option value="">{{ __('Select Class First') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label>{{ __('From') }}</label>
                <input type="date" name="date_from" class="form-control" value="{{ $date_from }}">
            </div>
            <div class="form-group">
                <label>{{ __('To') }}</label>
                <input type="date" name="date_to" class="form-control" value="{{ $date_to }}">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
            </div>
        </form>

        @if($attendanceData->count())
        <div style="display: flex; gap: 10px; margin-bottom: 16px;">
            <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.reports.attendance.pdf', ['class_id' => $selected_class, 'section_id' => $selected_section, 'date_from' => $date_from, 'date_to' => $date_to]) }}')" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> {{ __('Export PDF') }}
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fas fa-print"></i> {{ __('Print') }}
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Student Name') }}</th>
                        <th>{{ __('Present') }}</th>
                        <th>{{ __('Absent') }}</th>
                        <th>{{ __('Late') }}</th>
                        <th>{{ __('Excused') }}</th>
                        <th>{{ __('Total') }}</th>
                        <th>{{ __('Attendance Rate') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendanceData as $i => $row)
                    @php
                        $color = $row['percentage'] >= 90 ? '#198754' : ($row['percentage'] >= 70 ? '#0d6efd' : ($row['percentage'] >= 50 ? '#ffc107' : '#dc3545'));
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row['student']->{'full_name_'.app()->getLocale()} }}</td>
                        <td><span class="badge badge-success">{{ $row['present'] }}</span></td>
                        <td><span class="badge badge-danger">{{ $row['absent'] }}</span></td>
                        <td><span class="badge badge-warning">{{ $row['late'] }}</span></td>
                        <td><span class="badge badge-info">{{ $row['excused'] }}</span></td>
                        <td>{{ $row['total'] }}</td>
                        <td><strong style="color: {{ $color }};">{{ $row['percentage'] }}%</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @elseif($selected_class && $selected_section)
            <div class="alert alert-warning">{{ __('No data available') }}</div>
        @endif
    </div>
</div>

<script>
document.getElementById('classSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('sectionSelect');
    fetch('{{ url("/api/sections") }}/' + classId)
        .then(r => r.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
            data.forEach(s => {
                let selected = s.id == "{{ $selected_section }}" ? "selected" : "";
                sectionSelect.innerHTML += `<option value="${s.id}" ${selected}>${s.name ?? s.section_name}</option>`;
            });
        });
});
if("{{ $selected_class }}") {
    document.getElementById('classSelect').dispatchEvent(new Event('change'));
}
</script>


@endsection

