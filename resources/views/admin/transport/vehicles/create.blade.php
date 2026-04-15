@extends('layouts.app')

@section('title', __('Add Transport Vehicle'))

@section('content')
<!--
    واجهة إضافة مركبة جديدة (Add Transport Vehicle)
    نموذج يسمح للإدارة بتسجيل حافلة نقل جديدة في النظام،
    يربط المركبة بخط سير محدد مع إدخال رقم اللوحة، عدد المقاعد الشاغرة (السعة)،
    والبيانات الخاصة بسائق المركبة للتمكن من التواصل معه.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-bus text-primary me-2"></i> {{ __('Add Transport Vehicle') }}</h2>
    <a href="{{ route('admin.transport-vehicles.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right"></i> {{ __('Back') }}
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.transport-vehicles.store') }}" method="POST">
            @csrf
            
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-info-circle text-muted"></i> {{ __('Vehicle Information') }}</h5>
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('Plate Number') }} <span class="text-danger">*</span></label>
                    <input type="text" name="plate_number" class="form-control text-center text-uppercase fw-bold @error('plate_number') is-invalid @enderror" value="{{ old('plate_number') }}" required placeholder="ABC-1234" dir="ltr">
                    @error('plate_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('Capacity (Seats)') }} <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', 20) }}" min="1" required>
                    @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('Assigned Route') }} <span class="text-danger">*</span></label>
                    <select name="route_id" class="form-select @error('route_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Route') }}</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}" {{ old('route_id') == $route->id ? 'selected' : '' }}>{{ $route->name }}</option>
                        @endforeach
                    </select>
                    @error('route_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h5 class="fw-bold mb-3 border-bottom pb-2 mt-2"><i class="fas fa-id-card text-muted"></i> {{ __('Driver Information') }}</h5>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Driver Name') }} <span class="text-danger">*</span></label>
                    <input type="text" name="driver_name" class="form-control @error('driver_name') is-invalid @enderror" value="{{ old('driver_name') }}" required>
                    @error('driver_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Driver Phone') }}</label>
                    <input type="text" name="driver_phone" class="form-control @error('driver_phone') is-invalid @enderror" value="{{ old('driver_phone') }}" dir="ltr">
                    @error('driver_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> {{ __('Save Vehicle') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
