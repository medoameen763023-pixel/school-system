@extends('layouts.app')

@section('header')
    <i class="fas fa-receipt"></i> {{ __('Add Receipt') }}
@endsection

@section('content')
<!--
    واجهة إضافة سند قبض (Create Receipt)
    تسمح للمحاسب بتسجيل مبالغ مالية مستلمة من الطلاب (سواء كجزء من فاتورة رسوم أو مقبوضات أخرى).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Add Receipt') }}</span>
            <a href="{{ route('admin.receipts.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.receipts.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Student') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('student_id') is-invalid @enderror" name="student_id" required>
                            <option value="">{{ __('Select Student') }}</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>{{ $student->user->name ?? $student->id }}</option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Invoice') }}</label>
                        <select class="form-control @error('fee_invoice_id') is-invalid @enderror" name="fee_invoice_id">
                            <option value="">{{ __('None') }}</option>
                            @foreach($invoices as $invoice)
                                <option value="{{ $invoice->id }}" {{ old('fee_invoice_id') == $invoice->id ? 'selected' : '' }}>
                                    #{{ $invoice->id }} - {{ $invoice->feeType->name_ar ?? '' }} (الإجمالي: {{ number_format($invoice->amount, 2) }}, المتبقي: {{ number_format($invoice->remaining_amount, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('fee_invoice_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Amount') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount') }}" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Receipt Date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('receipt_date') is-invalid @enderror" name="receipt_date" value="{{ old('receipt_date', date('Y-m-d')) }}" required>
                        @error('receipt_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
