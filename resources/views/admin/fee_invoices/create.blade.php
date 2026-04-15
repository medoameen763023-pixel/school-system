@extends('layouts.app')

@section('header')
    <i class="fas fa-file-invoice-dollar"></i> {{ __('Add Fee Invoice') }}
@endsection

@section('content')
<!--
    واجهة إصدار فاتورة رسوم جديدة (Create Fee Invoice)
    تتيح تحديد الطالب ونوع الرسوم، بالإضافة إلى المبلغ وتاريخ الفاتورة.
    يُمكن هنا أيضًا تطبيق أي خصم (Discount) متاح للتقليل من إجمالي المبلغ المستحق.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Add Fee Invoice') }}</span>
            <a href="{{ route('admin.fee-invoices.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.fee-invoices.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Student') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('student_id') is-invalid @enderror" name="student_id" required>
                            <option value="">{{ __('Select Student') }}</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>{{ $student->user->name ?? $student->id }} - {{ $student->schoolClass->{'name_'.app()->getLocale()} ?? '' }}</option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Fee Type') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('fee_type_id') is-invalid @enderror" name="fee_type_id" required>
                            <option value="">{{ __('Select Fee Type') }}</option>
                            @foreach($feeTypes as $feeType)
                                <option value="{{ $feeType->id }}" {{ old('fee_type_id') == $feeType->id ? 'selected' : '' }}>{{ $feeType->{'name_'.app()->getLocale()} }}</option>
                            @endforeach
                        </select>
                        @error('fee_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Amount') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount') }}" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Invoice Date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                        @error('invoice_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Discount') }}</label>
                        <select class="form-control @error('discount_id') is-invalid @enderror" name="discount_id" id="discount_id">
                            <option value="">{{ __('None') }}</option>
                            @if(isset($discounts))
                            @foreach($discounts as $discount)
                                <option value="{{ $discount->id }}" data-type="{{ $discount->type }}" data-value="{{ $discount->value }}" {{ old('discount_id') == $discount->id ? 'selected' : '' }}>
                                    {{ $discount->name }} ({{ $discount->type == 'percentage' ? $discount->value.'%' : number_format($discount->value, 2).' ر.ي' }})
                                </option>
                            @endforeach
                            @endif
                        </select>
                        @error('discount_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
