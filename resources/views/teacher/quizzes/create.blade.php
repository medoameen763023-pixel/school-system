@extends('layouts.app')
@section('header', __('Add Quiz'))

@section('content')
<!--
    واجهة إضافة اختبار قصير جديد (Add Quiz)
    تتيح للمعلم إنشاء اختبار قصير بتحديد العنوان، المادة، الفصل، المدة الزمنية، والوصف.
-->
<div class="admin-page">

<div class="card crud-card">
    <div class="card-header"><h3><i class="fas fa-plus"></i> {{ __('Add Quiz') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('teacher.quizzes.store') }}">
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
                    <select name="class_id" class="form-control" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Time Limit') }} ({{ __('Minutes') }})</label>
                    <input type="number" name="duration_minutes" class="form-control" min="1">
                </div>
            </div>
            <div class="form-group"><label>{{ __('Description') }}</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            <a href="{{ route('teacher.quizzes.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
</div>
</div>

@endsection
