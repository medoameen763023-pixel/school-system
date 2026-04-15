@extends('layouts.app')
@section('header')
    <i class="fas fa-edit"></i> {{ __('Edit Discount') }}
@endsection
@section('content')
<!--
    واجهة تعديل خصم حالي (Edit Discount)
    نموذج لتحديث تفاصيل الخصم (اسمه، نوعه، قيمته) 
    أو تغيير حالته من نشط إلى غير نشط (مما يمنع تطبيقه مستقبلاً).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Edit Discount') }}</span>
            <a href="{{ route('admin.discounts.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.discounts.update', $discount) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Name (Arabic)') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name_ar" class="form-control" value="{{ $discount->name_ar }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Name (English)') }}</label>
                        <input type="text" name="name_en" class="form-control" value="{{ $discount->name_en }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Type') }}</label>
                        <select name="type" class="form-control">
                            <option value="percentage" {{ $discount->type == 'percentage' ? 'selected' : '' }}>{{ __('Percentage') }} (%)</option>
                            <option value="fixed" {{ $discount->type == 'fixed' ? 'selected' : '' }}>{{ __('Fixed Amount') }}</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Value') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="value" class="form-control" value="{{ $discount->value }}" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea name="description" class="form-control" rows="2">{{ $discount->description }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ $discount->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save Changes') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
