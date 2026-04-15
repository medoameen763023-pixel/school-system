@extends('layouts.app')
@section('header')
    <i class="fas fa-plus"></i> {{ __('Add Discount') }}
@endsection
@section('content')
<!--
    واجهة إنشاء خصم جديد (Create Discount)
    نموذج يتيح للإدارة إضافة خصم مالي جديد (مثل خصم الأيتام، خصم الإخوة)
    مع إمكانية تحديد نوع الخصم (نسبة % أو مبلغ ثابت).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('New Discount') }}</span>
            <a href="{{ route('admin.discounts.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.discounts.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Name (Arabic)') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name_ar" class="form-control" required placeholder="{{ __('e.g. خصم الأخوة') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Name (English)') }}</label>
                        <input type="text" name="name_en" class="form-control" placeholder="e.g. Sibling Discount">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Type') }}</label>
                        <select name="type" class="form-control">
                            <option value="percentage">{{ __('Percentage') }} (%)</option>
                            <option value="fixed">{{ __('Fixed Amount') }}</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Value') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="value" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
