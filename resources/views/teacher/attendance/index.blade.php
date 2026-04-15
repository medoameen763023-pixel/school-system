@extends('layouts.app')
@section('header', __('Mark Attendance'))

@section('content')
<!--
    واجهة تسجيل الحضور (Mark Attendance)
    تتيح للمعلم تسجيل حضور وغياب الطلاب يومياً لكل شعبة يدرسها.
    يختار المعلم التاريخ والشعبة، ثم يحدد حالة كل طالب (حاضر، غائب، متأخر، معذور).
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header"><h3><i class="fas fa-clipboard-check"></i> {{ __('Mark Attendance') }}</h3></div>
    <div class="card-body">
        <form method="GET" class="filter-form mb-3">
            <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" onchange="this.form.submit()">
            <select name="section_id" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">{{ __('Select Section') }}</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ $section_id == $section->id ? 'selected' : '' }}>{{ $section->schoolClass ? $section->schoolClass->name_ar : '' }} - {{ $section->section_name }}</option>
                @endforeach
            </select>
        </form>

        @if($students->count() > 0)
        <form method="POST" action="{{ route('teacher.attendance.store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="section_id" value="{{ $section_id }}">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>#</th><th>{{ __('Student') }}</th><th>{{ __('Status') }}</th></tr></thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $student->full_name_ar }}</td>
                            <td>
                                <select name="attendance[{{ $student->id }}]" class="form-control form-control-sm">
                                    <option value="present" {{ ($attendance[$student->id] ?? '') == 'present' ? 'selected' : '' }}>{{ __('Present') }}</option>
                                    <option value="absent" {{ ($attendance[$student->id] ?? '') == 'absent' ? 'selected' : '' }}>{{ __('Absent') }}</option>
                                    <option value="late" {{ ($attendance[$student->id] ?? '') == 'late' ? 'selected' : '' }}>{{ __('Late') }}</option>
                                    <option value="excused" {{ ($attendance[$student->id] ?? '') == 'excused' ? 'selected' : '' }}>{{ __('Excused') }}</option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
        </form>
        @elseif($section_id)
            <p class="text-center">{{ __('No data available') }}</p>
        @endif
    </div>
</div>
</div>

@endsection
