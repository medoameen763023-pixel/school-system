@extends('layouts.app')
@section('header')
    <i class="fas fa-edit"></i> {{ __('Edit Payroll Slip') }}
@endsection

@section('content')
<!--
    واجهة تعديل قسيمة الراتب (Edit Payroll Slip)
    تتيح للإدارة إجراء تعديلات يدوية على قسيمة راتب محددة بإضافة مكافآت أو خصميات وملاحظات إضافية.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Edit Slip') }}: {{ $slip->staff->full_name_ar ?? '-' }}</span>
            <a href="{{ route('admin.hr.payrolls.show', $slip->payroll) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <p><strong>{{ __('Basic Salary') }}:</strong> {{ number_format($slip->basic_salary, 2) }} ر.ي</p>
            <p><strong>{{ __('Advances Deducted') }}:</strong> {{ number_format($slip->advances_deducted, 2) }} ر.ي</p>
            <form action="{{ route('admin.hr.payrolls.slips.update', $slip) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Bonuses') }}</label>
                        <input type="number" step="0.01" name="bonuses" class="form-control" value="{{ $slip->bonuses }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Deductions') }}</label>
                        <input type="number" step="0.01" name="deductions" class="form-control" value="{{ $slip->deductions }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Notes') }}</label>
                        <input type="text" name="notes" class="form-control" value="{{ $slip->notes }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Update') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
