@extends('layouts.app')
@section('header', __('Record Behavior'))

@section('content')
<!--
    واجهة تسجيل سلوك جديد (Record Behavior)
    تسمح للأدمن بتسجيل سلوك (إيجابي أو سلبي) لطالب معين بعد اختيار الفصل والشعبة.
    تتطلب إدخال نوع السلوك، الفئة، النقاط، والوصف، واسم المعلم المرتبط بالحدث.
-->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-plus"></i> {{ __('Record Behavior') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.behavior.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>{{ __('Class') }}</label>
                    <select class="form-control" id="class_id" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>{{ __('Section') }}</label>
                    <select class="form-control" id="section_id">
                        <option value="">{{ __('Select Section') }}</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>{{ __('Student') }}</label>
                <select name="student_id" class="form-control" id="student_id" required>
                    <option value="">{{ __('Select Student') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label>{{ __('Teacher') }}</label>
                <select name="teacher_id" class="form-control" required>
                    <option value="">{{ __('Select Teacher') }}</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->full_name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>{{ __('Type') }}</label>
                    <select name="type" class="form-control" required>
                        <option value="positive">{{ __('Positive') }}</option>
                        <option value="negative">{{ __('Negative') }}</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Category') }}</label>
                    <input type="text" name="category" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Points') }}</label>
                    <input type="number" name="points" class="form-control" value="0" required>
                </div>
            </div>
            <div class="form-group">
                <label>{{ __('Description') }}</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>{{ __('Date') }}</label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            <a href="{{ route('admin.behavior.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
</div>
<script>
document.getElementById('class_id').addEventListener('change', function() {
    let classId = this.value;
    let sectionSelect = document.getElementById('section_id');
    sectionSelect.innerHTML = '<option value="">{{ __("Loading...") }}</option>';
    if(classId) {
        fetch('{{ url("/api/sections") }}/' + classId)
            .then(r => r.json())
            .then(sections => {
                let html = '<option value="">{{ __("Select Section") }}</option>';
                sections.forEach(s => { html += `<option value="${s.id}">${s.section_name || s.name}</option>`; });
                sectionSelect.innerHTML = html;
            })
            .catch(() => {
                sectionSelect.innerHTML = '<option value="">{{ __("Error loading sections") }}</option>';
            });
    } else {
        sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
    }
});
document.getElementById('section_id').addEventListener('change', function() {
    let sectionId = this.value;
    let studentSelect = document.getElementById('student_id');
    studentSelect.innerHTML = '<option value="">{{ __("Loading...") }}</option>';
    if(sectionId) {
        fetch('{{ url("/api/students") }}/' + sectionId)
            .then(r => r.json())
            .then(students => {
                let html = '<option value="">{{ __("Select Student") }}</option>';
                students.forEach(s => { html += `<option value="${s.id}">${s.full_name_ar || s.name_ar}</option>`; });
                studentSelect.innerHTML = html;
            })
            .catch(() => {
                studentSelect.innerHTML = '<option value="">{{ __("Error loading students") }}</option>';
            });
    } else {
        studentSelect.innerHTML = '<option value="">{{ __("Select Student") }}</option>';
    }
});
</script>
@endsection
