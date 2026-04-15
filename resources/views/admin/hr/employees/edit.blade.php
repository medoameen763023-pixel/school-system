@extends('layouts.app')
@section('header')
    <i class="fas fa-user-edit"></i> {{ __('Edit Employee') }}
@endsection

@section('content')
<!--
    واجهة تعديل بيانات الموظف (Edit Employee)
    تتيح للإدارة تحديث المعلومات الوظيفية والمالية والشخصية لموظف موجود في النظام.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Edit Employee') }}: {{ $employee->full_name_ar }}</span>
            <a href="{{ route('admin.hr.employees.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            <form action="{{ route('admin.hr.employees.update', $employee) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Full Name (Arabic)') }} <span class="text-danger">*</span></label>
                        <input type="text" name="full_name_ar" class="form-control" value="{{ old('full_name_ar', $employee->full_name_ar) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Full Name (English)') }}</label>
                        <input type="text" name="full_name_en" class="form-control" value="{{ old('full_name_en', $employee->full_name_en) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Job Title') }} <span class="text-danger">*</span></label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $employee->job_title) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Department') }}</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Phone') }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Salary') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="salary" class="form-control" value="{{ old('salary', $employee->salary) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Contract Type') }}</label>
                        <select name="contract_type" class="form-control">
                            <option value="full_time" {{ $employee->contract_type == 'full_time' ? 'selected' : '' }}>{{ __('Full Time') }}</option>
                            <option value="part_time" {{ $employee->contract_type == 'part_time' ? 'selected' : '' }}>{{ __('Part Time') }}</option>
                            <option value="temporary" {{ $employee->contract_type == 'temporary' ? 'selected' : '' }}>{{ __('Temporary') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Status') }}</label>
                        <select name="status" class="form-control">
                            <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                            <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Hire Date') }}</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('National ID') }}</label>
                        <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $employee->national_id) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Bank Account') }}</label>
                        <input type="text" name="bank_account" class="form-control" value="{{ old('bank_account', $employee->bank_account) }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save Changes') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
