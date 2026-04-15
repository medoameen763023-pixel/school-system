@extends('layouts.app')
@section('header')
    <i class="fas fa-user-plus"></i> {{ __('Add Employee') }}
@endsection

@section('content')
<!--
    واجهة إضافة موظف جديد (Create Employee)
    تتضمن نموذجاً لجمع البيانات الأساسية للموظف (الاسم، الوظيفة، الراتب، الخ) بالإضافة لبيانات الحساب الاختيارية.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('New Employee') }}</span>
            <a href="{{ route('admin.hr.employees.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            <form action="{{ route('admin.hr.employees.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Full Name (Arabic)') }} <span class="text-danger">*</span></label>
                        <input type="text" name="full_name_ar" class="form-control" value="{{ old('full_name_ar') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Full Name (English)') }}</label>
                        <input type="text" name="full_name_en" class="form-control" value="{{ old('full_name_en') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Employee ID') }} <span class="text-danger">*</span></label>
                        <input type="text" name="employee_id" class="form-control" value="{{ old('employee_id') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Job Title') }} <span class="text-danger">*</span></label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}" required placeholder="{{ __('e.g. Accountant, Driver, Security') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Department') }}</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Phone') }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Salary') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="salary" class="form-control" value="{{ old('salary', 0) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Contract Type') }}</label>
                        <select name="contract_type" class="form-control">
                            <option value="full_time">{{ __('Full Time') }}</option>
                            <option value="part_time">{{ __('Part Time') }}</option>
                            <option value="temporary">{{ __('Temporary') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Hire Date') }}</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('National ID') }}</label>
                        <input type="text" name="national_id" class="form-control" value="{{ old('national_id') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Bank Account') }}</label>
                        <input type="text" name="bank_account" class="form-control" value="{{ old('bank_account') }}">
                    </div>
                </div>

                <hr>
                <h5><i class="fas fa-user-shield"></i> {{ __('Account (Optional)') }}</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Email') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Password') }}</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
