@extends('layouts.app')

@section('header')
    <i class="fas fa-plus"></i> {{ __('Create Announcement') }}
@endsection

@section('content')
<!--
    واجهة إنشاء إعلان جديد (Create Announcement)
    نموذج يتيح للأدمن كتابة إعلان باللغتين العربية والإنجليزية،
    وتحديد الفئة المستهدفة (الكل، المعلمين، الطلاب، صف محدد) وتاريخ العرض.
-->
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>{{ __('Title (Arabic)') }}</label>
                    <input type="text" name="title_ar" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>{{ __('Title (English)') }}</label>
                    <input type="text" name="title_en" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>{{ __('Content (Arabic)') }}</label>
                <textarea name="content_ar" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>{{ __('Content (English)') }}</label>
                <textarea name="content_en" class="form-control" rows="3" required></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>{{ __('Target Audience') }}</label>
                    <select name="target_audience" id="targetAudience" class="form-control" required>
                        <option value="all">{{ __('All Users') }}</option>
                        <option value="teachers">{{ __('Teachers Only') }}</option>
                        <option value="students">{{ __('Students Only') }}</option>
                        <option value="class">{{ __('Specific Class') }}</option>
                    </select>
                </div>
                <div class="form-group" id="classSelectDiv" style="display: none;">
                    <label>{{ __('Class') }}</label>
                    <select name="class_id" class="form-control">
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->{'name_'.app()->getLocale()} }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>{{ __('Priority') }}</label>
                    <select name="priority" class="form-control" required>
                        <option value="normal">{{ __('Normal') }}</option>
                        <option value="urgent">{{ __('Urgent') }}</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>{{ __('Start Date') }}</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>{{ __('End Date') }}</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Publish Announcement') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('targetAudience').addEventListener('change', function() {
    var classDiv = document.getElementById('classSelectDiv');
    if (this.value === 'class') {
        classDiv.style.display = 'block';
    } else {
        classDiv.style.display = 'none';
        classDiv.querySelector('select').value = '';
    }
});
</script>
@endsection
