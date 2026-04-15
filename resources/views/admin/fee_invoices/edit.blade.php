@extends('layouts.app')

@section('header')
    <i class="fas fa-file-invoice-dollar"></i> {{ __('Edit Fee Invoice') }}
@endsection

@section('content')
<!--
    واجهة تعديل فاتورة رسوم دراسية (Edit Fee Invoice)
    تسمح بتحديث بيانات الفاتورة (مثل تغيير الطالب المعني، نوع الرسوم، 
    تعديل قيمة المبلغ أو التاريخ، وإضافة/إزالة خصم معين).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Edit Fee Invoice') }}</span>
            <a href="{{ route('admin.fee-invoices.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.fee-invoices.update', $feeInvoice->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Student') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('student_id') is-invalid @enderror" name="student_id" required>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $feeInvoice->student_id == $student->id ? 'selected' : '' }}>{{ $student->user->name ?? $student->id }}</option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Fee Type') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('fee_type_id') is-invalid @enderror" name="fee_type_id" required>
                            @foreach($feeTypes as $feeType)
                                <option value="{{ $feeType->id }}" {{ $feeInvoice->fee_type_id == $feeType->id ? 'selected' : '' }}>{{ $feeType->{'name_'.app()->getLocale()} }}</option>
                            @endforeach
                        </select>
                        @error('fee_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Amount') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $feeInvoice->amount) }}" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Invoice Date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" name="invoice_date" value="{{ old('invoice_date', $feeInvoice->invoice_date) }}" required>
                        @error('invoice_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Discount') }}</label>
                        <select class="form-control @error('discount_id') is-invalid @enderror" name="discount_id">
                            <option value="">{{ __('None') }}</option>
                            @if(isset($discounts))
                            @foreach($discounts as $discount)
                                <option value="{{ $discount->id }}" {{ old('discount_id', $feeInvoice->discount_id) == $discount->id ? 'selected' : '' }}>
                                    {{ $discount->name }} ({{ $discount->type == 'percentage' ? $discount->value.'%' : number_format($discount->value, 2).' ر.ي' }})
                                </option>
                            @endforeach
                            @endif
                        </select>
                        @error('discount_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3">{{ old('description', $feeInvoice->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Update') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
