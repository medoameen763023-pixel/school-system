@extends('layouts.app')
@section('header', __('Upload File'))

@section('content')
<!--
    واجهة رفع ملف جديد (Upload File)
    تتيح للمعلم رفع ملف تعليمي جديد مع تحديد العنوان (عربي/إنجليزي)، الفئة، المادة، الفصل.
-->
<div class="admin-page">

<div class="card crud-card">
    <div class="card-header"><h3><i class="fas fa-upload"></i> {{ __('Upload File') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('teacher.files.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6"><label>{{ __('Title') }} ({{ __('Name (Arabic)') }})</label><input type="text" name="title_ar" class="form-control" required></div>
                <div class="form-group col-md-6"><label>{{ __('Title') }} ({{ __('Name (English)') }})</label><input type="text" name="title_en" class="form-control" required></div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>{{ __('Category') }}</label>
                    <select name="category" class="form-control" required>
                        <option value="curriculum">{{ __('Subjects') }}</option>
                        <option value="homework">{{ __('Homework') }}</option>
                        <option value="exam">{{ __('Exam') }}</option>
                        <option value="presentation">{{ __('Files') }}</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Subject') }}</label>
                    <select name="subject_id" class="form-control">
                        <option value="">{{ __('Select Subject') }}</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Class') }}</label>
                    <select name="class_id" class="form-control">
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group"><label>{{ __('File') }}</label><input type="file" name="file" class="form-control" required></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> {{ __('Upload File') }}</button>
            <a href="{{ route('teacher.files.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
</div>
</div>

@endsection
