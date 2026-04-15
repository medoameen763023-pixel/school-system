@extends('layouts.app')
@section('header', __('Enter Grades'))

@section('content')
<!--
    واجهة إدخال الدرجات (Enter Grades)
    تتيح للمعلم إدخال درجات الطلاب باختيار الشعبة والمادة والفصل الدراسي ونوع الاختبار.
    تعرض قائمة الطلاب مع حقل للدرجة لكل طالب والحد الأقصى المسموح.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header"><h3><i class="fas fa-star"></i> {{ __('Enter Grades') }}</h3></div>
    <div class="card-body">
        <form method="GET" class="filter-form mb-3">
            <select name="section_id" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">{{ __('Select Section') }}</option>
                @foreach($classes as $class)
                    @foreach($class->sections as $section)
                        <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>{{ $class->name_ar }} - {{ $section->section_name }}</option>
                    @endforeach
                @endforeach
            </select>
            <select name="subject_id" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">{{ __('Select Subject') }}</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name_ar }}</option>
                @endforeach
            </select>
            <select name="semester" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="1" {{ ($selected_semester ?? '1') == '1' ? 'selected' : '' }}>{{ __('Semester 1') }}</option>
                <option value="2" {{ ($selected_semester ?? '1') == '2' ? 'selected' : '' }}>{{ __('Semester 2') }}</option>
            </select>
            <select name="exam_type" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="monthly_1" {{ ($selected_exam ?? '') == 'monthly_1' ? 'selected' : '' }}>{{ __('شهري 1') }} (40)</option>
                <option value="monthly_2" {{ ($selected_exam ?? '') == 'monthly_2' ? 'selected' : '' }}>{{ __('شهري 2') }} (40)</option>
                <option value="monthly_3" {{ ($selected_exam ?? '') == 'monthly_3' ? 'selected' : '' }}>{{ __('شهري 3') }} (40)</option>
                <option value="final" {{ ($selected_exam ?? '') == 'final' ? 'selected' : '' }}>{{ __('نهائي') }} (30)</option>
            </select>
        </form>

        @if($students->count() > 0)
        <div style="background:#e8f4fd; padding:10px 15px; border-radius:8px; margin-bottom:15px; display:flex; justify-content:space-between; align-items:center;">
            <span><i class="fas fa-info-circle text-primary"></i> {{ __('الحد الأقصى للدرجة') }}: <strong>{{ $maxGrade }}</strong></span>
            <span><i class="fas fa-users"></i> {{ $students->count() }} {{ __('طالب') }}</span>
        </div>
        <form method="POST" action="{{ route('teacher.grades.store') }}">
            @csrf
            <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
            <input type="hidden" name="exam_type" value="{{ $selected_exam ?? 'monthly_1' }}">
            <input type="hidden" name="semester" value="{{ $selected_semester ?? '1' }}">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>#</th><th>{{ __('Student') }}</th><th>{{ __('Grade') }} / {{ $maxGrade }}</th></tr></thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $student->full_name_ar }}</td>
                            <td><input type="number" name="grades[{{ $student->id }}]" class="form-control form-control-sm" value="{{ $grades[$student->id] ?? '' }}" min="0" max="{{ $maxGrade }}" step="0.5" style="width:100px;"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save Grades') }}</button>
        </form>
        @endif
    </div>
</div>
</div>

@endsection
