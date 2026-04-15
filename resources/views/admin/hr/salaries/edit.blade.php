@extends('layouts.app')

@section('header')
    <i class="fas fa-money-check-alt"></i> {{ __('تعديل الراتب') }}
@endsection

@section('content')
<!--
    واجهة تعديل الراتب الأساسي (Edit Salary)
    تتيح لإدارة الموارد البشرية تحديث الراتب الأساسي لموظف أو معلم محدد.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('تعديل الراتب') }} - {{ $employee->full_name_ar ?? ($employee->user->name ?? '') }}</span>
            <a href="{{ route('admin.hr.salaries.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('رجوع') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.hr.salaries.update', ['type' => $employee->staff_type, 'id' => $employee->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('الموظف') }} ({{ $employee->staff_type_label }})</label>
                        <input type="text" class="form-control" value="{{ $employee->full_name_ar ?? ($employee->user->name ?? '') }}" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('الراتب الأساسي (ر.ي)') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" name="salary" value="{{ old('salary', $employee->salary) }}" required>
                        @error('salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Update') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
