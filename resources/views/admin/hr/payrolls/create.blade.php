@extends('layouts.app')
@section('header')
    <i class="fas fa-plus"></i> {{ __('Generate Payroll') }}
@endsection

@section('content')
<!--
    واجهة إنشاء مسير الرواتب (Generate Payroll)
    تسمح للإدارة بتوليد قسائم الرواتب الشهرية لجميع المعلمين والموظفين بشكل آلي مع الخصم التلقائي للسلف.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Generate Monthly Payroll') }}</span>
            <a href="{{ route('admin.hr.payrolls.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                {{ __('This will generate payroll slips for ALL active teachers and employees with their current salaries. Pending advances will be automatically deducted.') }}
            </div>
            <form action="{{ route('admin.hr.payrolls.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Month') }} <span class="text-danger">*</span></label>
                        <select name="month" class="form-control" required>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $m == date('m') ? 'selected' : '' }}>
                                    {{ ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'][$m-1] }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Year') }} <span class="text-danger">*</span></label>
                        <input type="number" name="year" class="form-control" value="{{ date('Y') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Notes') }}</label>
                        <input type="text" name="notes" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-cogs"></i> {{ __('Generate Payroll') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
