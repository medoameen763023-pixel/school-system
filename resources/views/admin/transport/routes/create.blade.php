@extends('layouts.app')

@section('title', __('Add Transport Route'))

@section('content')
<!--
    واجهة إضافة خط نقل جديد (Add Transport Route)
    نموذج يسمح للإدارة بإنشاء خط سير جديد لحافلات المدرسة.
    يتضمن النموذج إدخال اسم الخط، التكلفة (بالريال اليمني)، ووصف لمسار الخط والمحطات التي يمر بها.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-route text-primary me-2"></i> {{ __('Add Transport Route') }}</h2>
    <a href="{{ route('admin.transport-routes.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right"></i> {{ __('Back') }}
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.transport-routes.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">{{ __('Route Name') }} <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. City Center Route">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('Cost') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">ر.ي</span>
                        <input type="number" step="0.01" min="0" name="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost', '0.00') }}" required>
                    </div>
                    @error('cost') <div class="small text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">{{ __('Description & Stops') }}</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> {{ __('Save Route') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
