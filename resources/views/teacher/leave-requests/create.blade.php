@extends('layouts.app')
@section('header', __('Leave Request'))

@section('content')
<!--
    واجهة تقديم طلب إجازة جديد (Leave Request Form)
    تتيح للمعلم تقديم طلب إجازة بتحديد النوع (مرضية/شخصية/طارئة)، التواريخ، السبب، والمرفقات.
-->
<div class="admin-page">

<div class="card crud-card">
    <div class="card-header"><h3><i class="fas fa-plus"></i> {{ __('Leave Request') }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('teacher.leave-requests.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>{{ __('Leave Type') }}</label>
                <select name="leave_type" class="form-control" required>
                    <option value="sick">{{ __('Sick') }}</option>
                    <option value="personal">{{ __('Personal') }}</option>
                    <option value="emergency">{{ __('Emergency') }}</option>
                    <option value="other">{{ __('Other') }}</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6"><label>{{ __('Start Date') }}</label><input type="date" name="start_date" class="form-control" required></div>
                <div class="form-group col-md-6"><label>{{ __('End Date') }}</label><input type="date" name="end_date" class="form-control" required></div>
            </div>
            <div class="form-group"><label>{{ __('Reason') }}</label><textarea name="reason" class="form-control" rows="3" required></textarea></div>
            <div class="form-group"><label>{{ __('Attachment') }}</label><input type="file" name="attachment" class="form-control"></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> {{ __('Submit') }}</button>
            <a href="{{ route('teacher.leave-requests.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
</div>
</div>

@endsection
