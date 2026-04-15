@extends('layouts.app')
@section('header', __('Add New') . ' - ' . __('Calendar'))

@section('content')
<!--
    واجهة إضافة حدث جديد للتقويم (Create Calendar Event)
    تسمح بإدخال تفاصيل الحدث (الاسم، الوصف) باللغتين العربية والإنجليزية،
    وتحديد نوع الحدث، فترة البداية والنهاية، واللون المميز له في التقويم.
-->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-plus"></i> {{ __('Add New') }} {{ __('Event') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.calendar.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>{{ __('Title') }} ({{ __('Name (Arabic)') }})</label>
                    <input type="text" name="title_ar" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label>{{ __('Title') }} ({{ __('Name (English)') }})</label>
                    <input type="text" name="title_en" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>{{ __('Type') }}</label>
                    <select name="type" class="form-control" required>
                        <option value="event">{{ __('Event') }}</option>
                        <option value="holiday">{{ __('Holiday') }}</option>
                        <option value="exam">{{ __('Exam') }}</option>
                        <option value="meeting">{{ __('Meeting') }}</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('Start Date') }}</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>{{ __('End Date') }}</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>{{ __('Color') }}</label>
                <input type="color" name="color" class="form-control" value="#4e73df" style="width: 80px; height: 38px;">
            </div>
            <div class="form-group">
                <label>{{ __('Description') }} ({{ __('Name (Arabic)') }})</label>
                <textarea name="description_ar" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>{{ __('Description') }} ({{ __('Name (English)') }})</label>
                <textarea name="description_en" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            <a href="{{ route('admin.calendar.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
