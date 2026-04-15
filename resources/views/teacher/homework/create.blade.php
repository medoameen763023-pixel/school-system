@extends('layouts.app')
@section('header', __('Add New') . ' - ' . __('Homework'))

@section('content')
<!--
    واجهة إضافة واجب منزلي جديد (Add Homework)
    تتيح للمعلم إنشاء واجب منزلي بأكمله (العنوان، المادة، الفصل، الشعبة، الوصف، تاريخ التسليم).
    يستخدم AJAX لتحميل الشعب ديناميكياً بناءً على الفصل المختار.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header"><h3><i class="fas fa-plus"></i> {{ __('Add New') }} {{ __('Homework') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('teacher.homework.store') }}">
            @csrf
            <div class="form-group"><label>{{ __('Title') }}</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>{{ __('Subject') }}</label>
                    <select name="subject_id" class="form-control" required>
                        <option value="">{{ __('Select Subject') }}</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Class') }}</label>
                    <select name="class_id" class="form-control" id="class_id" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Section') }}</label>
                    <select name="section_id" class="form-control" id="section_id" required>
                        <option value="">{{ __('Select Section') }}</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label>{{ __('Description') }}</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
            <div class="form-group"><label>{{ __('Due Date') }}</label><input type="date" name="due_date" class="form-control" required></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            <a href="{{ route('teacher.homework.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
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
</script>
@endsection
