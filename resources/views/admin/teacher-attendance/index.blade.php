@extends('layouts.app')
@section('header')
    <i class="fas fa-user-check"></i> {{ __('Teacher Attendance') }}
@endsection

@section('content')
<!--
    واجهة تحضير المعلمين (Teacher Attendance)
    تسمح للمشرفين بتسجيل وتعديل حضور وانصراف المعلمين بشكل يومي، مع إمكانية طباعة كشف الحضور، وتحديد وقت الدخول والخروج والملاحظات.
-->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h3 style="margin: 0;"><i class="fas fa-user-check"></i> {{ __('Teacher Attendance') }}</h3>
        <div style="display: flex; gap: 10px; align-items: center;">
            <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" onchange="this.form.submit()">
            </form>
            <button type="button" onclick="window.print()" class="btn btn-info btn-sm text-white">
                <i class="fas fa-print"></i> {{ __('طباعة كشف الحضور') }}
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.teacher-attendance.store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>{{ __('Teacher') }}</th>
                            <th style="width: 80px;">{{ __('Employee ID') }}</th>
                            <th style="width: 130px;">{{ __('Status') }}</th>
                            <th style="width: 110px;"><i class="fas fa-clock"></i> {{ __('Check In') }}</th>
                            <th style="width: 110px;"><i class="fas fa-clock"></i> {{ __('Check Out') }}</th>
                            <th>{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr>
                            <td style="font-weight: 600;">{{ $loop->iteration }}</td>
                            <td>
                                <div style="font-weight: 600;">{{ $teacher->full_name_ar }}</div>
                                <small style="color: #6366f1;">{{ $teacher->specialization ?? '-' }}</small>
                            </td>
                            <td>{{ $teacher->employee_id }}</td>
                            <td>
                                <select name="attendance[{{ $teacher->id }}][status]" class="form-control form-control-sm">
                                    <option value="present" {{ ($attendance[$teacher->id] ?? '') == 'present' ? 'selected' : '' }}>{{ __('Present') }}</option>
                                    <option value="absent" {{ ($attendance[$teacher->id] ?? '') == 'absent' ? 'selected' : '' }}>{{ __('Absent') }}</option>
                                    <option value="late" {{ ($attendance[$teacher->id] ?? '') == 'late' ? 'selected' : '' }}>{{ __('Late') }}</option>
                                    <option value="excused" {{ ($attendance[$teacher->id] ?? '') == 'excused' ? 'selected' : '' }}>{{ __('Excused') }}</option>
                                </select>
                            </td>
                            <td>
                                <input type="time" name="attendance[{{ $teacher->id }}][check_in]" class="form-control form-control-sm" value="07:00">
                            </td>
                            <td>
                                <input type="time" name="attendance[{{ $teacher->id }}][check_out]" class="form-control form-control-sm" value="14:00">
                            </td>
                            <td>
                                <input type="text" name="attendance[{{ $teacher->id }}][notes]" class="form-control form-control-sm" placeholder="{{ __('Notes') }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="display: flex; gap: 10px; justify-content: center; margin-top: 15px;">
                <button type="submit" class="btn btn-primary" style="border-radius: 20px; padding: 8px 30px;">
                    <i class="fas fa-save"></i> {{ __('Save') }}
                </button>
                <button type="button" class="btn btn-success" style="border-radius: 20px; padding: 8px 30px;" onclick="markAllPresent()">
                    <i class="fas fa-check-double"></i> {{ __('Mark All Present') }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function markAllPresent() {
    document.querySelectorAll('select[name*="[status]"]').forEach(sel => sel.value = 'present');
}
</script>
@endsection
