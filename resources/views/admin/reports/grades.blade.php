@extends('layouts.app')

@section('header')
    <i class="fas fa-chart-line"></i> {{ __('Grades Report') }}
@endsection

@section('content')
<!--
    واجهة تقرير الدرجات (Grades Report)
    تسمح للإدارة بتوليد واستعراض تقرير تفصيلي لدرجات الطلاب في مادة واختبار وفصل محددين،
    مع عرض إحصائيات عليا (المتوسط العام، عدد الناجحين والراسبين)، وعرض قائمة بدرجات كل طالب ونسبته المئوية وحالته،
    بالإضافة لخيارات الطباعة والتصدير.
-->
<div class="card">
    <div class="card-header">{{ __('Grades Report') }}</div>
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
                <label>{{ __('Subject') }}</label>
                <select name="subject_id" class="form-control" required>
                    <option value="">{{ __('Select Subject') }}</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ $selected_subject == $subject->id ? 'selected' : '' }}>
                            {{ $subject->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>{{ __('Exam Type') }}</label>
                <select name="exam_type" class="form-control" required>
                    <option value="">{{ __('Select Exam') }}</option>
                    <option value="monthly_1" {{ $selected_exam == 'monthly_1' ? 'selected' : '' }}>{{ __('شهري 1') }}</option>
                    <option value="monthly_2" {{ $selected_exam == 'monthly_2' ? 'selected' : '' }}>{{ __('شهري 2') }}</option>
                    <option value="monthly_3" {{ $selected_exam == 'monthly_3' ? 'selected' : '' }}>{{ __('شهري 3') }}</option>
                    <option value="final" {{ $selected_exam == 'final' ? 'selected' : '' }}>{{ __('Final Exam') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label>{{ __('Semester') }}</label>
                <select name="semester" class="form-control">
                    <option value="1" {{ $selected_semester == '1' ? 'selected' : '' }}>1</option>
                    <option value="2" {{ $selected_semester == '2' ? 'selected' : '' }}>2</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
            </div>
        </form>

        @if($gradesData->count())
        @php
            $totalStudents = $gradesData->count();
            $graded = $gradesData->filter(fn($r) => $r['grade'] !== null);
            $avg = $graded->count() > 0 ? round($graded->avg('grade'), 1) : 0;
            $passed = $graded->filter(fn($r) => ($r['max_grade'] > 0 ? ($r['grade'] / $r['max_grade'] * 100) : 0) >= 50)->count();
        @endphp

        <div style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
            <div class="card stat-card" style="padding: 15px; text-align: center; flex: 1; min-width: 150px; border-top: 3px solid #0d6efd;">
                <h3 style="color: #0d6efd;">{{ $avg }}</h3>
                <p>{{ __('Average') }}</p>
            </div>
            <div class="card stat-card" style="padding: 15px; text-align: center; flex: 1; min-width: 150px; border-top: 3px solid #198754;">
                <h3 style="color: #198754;">{{ $passed }}/{{ $graded->count() }}</h3>
                <p>{{ __('Passed') }}</p>
            </div>
            <div class="card stat-card" style="padding: 15px; text-align: center; flex: 1; min-width: 150px; border-top: 3px solid #dc3545;">
                <h3 style="color: #dc3545;">{{ $graded->count() - $passed }}/{{ $graded->count() }}</h3>
                <p>{{ __('Failed') }}</p>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-bottom: 16px;">
            <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.reports.grades.pdf', ['class_id' => $selected_class, 'section_id' => $selected_section, 'subject_id' => $selected_subject, 'exam_type' => $selected_exam, 'semester' => $selected_semester]) }}')" class="btn btn-danger">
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
                        <th>{{ __('Grade') }}</th>
                        <th>{{ __('Percentage') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gradesData as $i => $row)
                    @php
                        $pct = $row['max_grade'] > 0 && $row['grade'] !== null ? round(($row['grade'] / $row['max_grade']) * 100, 1) : null;
                        $color = $pct === null ? '#888' : ($pct >= 90 ? '#198754' : ($pct >= 70 ? '#0d6efd' : ($pct >= 50 ? '#ffc107' : '#dc3545')));
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row['student']->{'full_name_'.app()->getLocale()} }}</td>
                        <td>
                            @if($row['grade'] !== null)
                                <strong>{{ $row['grade'] }}/{{ $row['max_grade'] }}</strong>
                            @else
                                <span class="text-muted">â€”</span>
                            @endif
                        </td>
                        <td><strong style="color: {{ $color }};">{{ $pct !== null ? $pct.'%' : 'â€”' }}</strong></td>
                        <td>
                            @if($pct !== null)
                                @if($pct >= 50)
                                    <span class="badge badge-success">{{ __('Passed') }}</span>
                                @else
                                    <span class="badge badge-danger">{{ __('Failed') }}</span>
                                @endif
                            @else
                                <span class="badge badge-secondary">{{ __('Not Graded') }}</span>
                            @endif
                        </td>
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

