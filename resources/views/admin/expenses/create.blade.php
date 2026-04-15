@extends('layouts.app')

@section('header', __('تسجيل مصروف جديد'))

@section('content')
<!--
    واجهة تسجيل مصروف جديد (Create Expense)
    نموذج يتيح للإدارة إدخال بيانات المصروف (مثل دفع فاتورة، شراء مستلزمات)،
    مع تحديد التصنيف، المبلغ، التاريخ، وإمكانية إرفاق صورة/ملف للفاتورة.
-->
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('بيانات المصروف') }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.expenses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">{{ __('التصنيف') }} <span class="text-danger">*</span></label>
                        <select name="expense_category_id" class="form-control" required>
                            <option value="">{{ __('اختر التصنيف') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('expense_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name_ar }}
                                </option>
                            @endforeach
                        </select>
                        @error('expense_category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('عنوان أو غرض المصروف') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="{{ __('مثال: فاتورة كهرباء شهر فبراير') }}" value="{{ old('title') }}" required>
                        @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('المبلغ') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount') }}" required>
                        @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('التاريخ') }} <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('وصف كامل (اختياري)') }}</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('مرفق الفاتورة أو الإيصال (اختياري)') }}</label>
                        <input type="file" name="receipt_attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="form-text text-muted">{{ __('الملفات المسموحة: الصور (JPG, PNG) وملفات PDF. الحجم الأقصى 2MB.') }}</small>
                        @error('receipt_attachment') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('حفظ') }}</button>
                        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">{{ __('إلغاء') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
