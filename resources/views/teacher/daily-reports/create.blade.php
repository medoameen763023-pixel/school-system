@extends('layouts.app')

@section('header')
    <i class="fas fa-plus-circle"></i> {{ __('Add Daily Report') }}
@endsection

@section('content')
<!--
    واجهة إضافة تقرير يومي جديد (Add Daily Report)
    تتيح للمعلم إنشاء تقرير يومي بتحديد المادة والفصل والتاريخ، مع كتابة المواضيع المغطاة
    والواجبات المعطاة والملاحظات. يستخدم JavaScript لتحليل بيانات المادة/الفصل/الشعبة.
-->
<div class="admin-page">

<div class="card crud-card">
    <div class="card-header">{{ __('New Daily Report') }}</div>
    <div class="card-body">
        @if($assignments->isEmpty())
            <div class="alert alert-warning">{{ __('No assigned subjects found.') }}</div>
        @else
        <form action="{{ route('teacher.daily-reports.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label>{{ __('Subject') }} / {{ __('Class') }} *</label>
                    <select name="assignment" class="form-control" required onchange="parseAssignment(this.value)">
                        <option value="">{{ __('Select') }}</option>
                        @foreach($assignments as $a)
                            <option value="{{ $a->subject_id }}|{{ $a->class_id }}|{{ $a->section_id }}">
                                {{ app()->getLocale() == 'ar' ? $a->subject_ar : $a->subject_en }} —
                                {{ app()->getLocale() == 'ar' ? $a->class_ar : $a->class_en }} ({{ $a->section_name }})
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="subject_id" id="subject_id">
                    <input type="hidden" name="class_id" id="class_id">
                    <input type="hidden" name="section_id" id="section_id">
                </div>
                <div class="form-group">
                    <label>{{ __('Date') }} *</label>
                    <input type="date" name="report_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label>{{ __('Topics Covered') }} *</label>
                <textarea name="topics_covered" class="form-control" rows="4" required></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label>{{ __('Homework Assigned') }}</label>
                <textarea name="homework_assigned" class="form-control" rows="2"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label>{{ __('Notes') }}</label>
                <textarea name="notes" class="form-control" rows="2"></textarea>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin:0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            <a href="{{ route('teacher.daily-reports.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
        @endif
    </div>
</div>

<script>
function parseAssignment(val) {
    if (val) {
        const parts = val.split('|');
        document.getElementById('subject_id').value = parts[0];
        document.getElementById('class_id').value = parts[1];
        document.getElementById('section_id').value = parts[2];
    }
}
</script>
@endsection
