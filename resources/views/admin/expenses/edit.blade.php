@extends('layouts.app')

@section('header', __('تعديل مصروف'))

@section('content')
<!--
    واجهة تعديل مصروف مسجل (Edit Expense)
    نموذج يسمح للإدارة بتصحيح بيانات مصروف تم إدخاله مسبقاً،
    بما في ذلك تغيير المبلغ، التصنيف، أو تحديث المرفق (الإيصال).
-->
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('تعديل بيانات المصروف') }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.expenses.update', $expense) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">{{ __('التصنيف') }} <span class="text-danger">*</span></label>
                        <select name="expense_category_id" class="form-control" required>
                            <option value="">{{ __('اختر التصنيف') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (old('expense_category_id', $expense->expense_category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name_ar }}
                                </option>
                            @endforeach
                        </select>
                        @error('expense_category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('عنوان أو غرض المصروف') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $expense->title) }}" required>
                        @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('المبلغ') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" required>
                        @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('التاريخ') }} <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" value="{{ old('date', \Carbon\Carbon::parse($expense->date)->format('Y-m-d')) }}" required>
                        @error('date') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('وصف كامل (اختياري)') }}</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $expense->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('مرفق الفاتورة أو الإيصال (اختياري)') }}</label>
                        @if($expense->receipt_attachment)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $expense->receipt_attachment) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i> {{ __('عرض المرفق الحالي') }}
                                </a>
                            </div>
                        @endif
                        <input type="file" name="receipt_attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="form-text text-muted">{{ __('رفع ملف جديد سيلغي الملف القديم. الملفات المسموحة: الصور وملفات PDF. الحجم الأقصى 2MB.') }}</small>
                        @error('receipt_attachment') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('حفظ التعديلات') }}</button>
                        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">{{ __('إلغاء') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
