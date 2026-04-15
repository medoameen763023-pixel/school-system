@extends('layouts.app')

@section('title', __('Subscribe Student to Transport'))

@section('content')
<!--
    واجهة إضافة مشترك في النقل (Add Transport Subscription)
    نموذج يسمح للإدارة بتسجيل طالب في خدمة النقل المدرسي. يتطلب تحديد الطالب
    (من غير المشتركين حالياً)، ونوع الاشتراك (ذهاب فقط أو ذهاب وعودة).
    كما يتيح تحديد خط السير وإمكانية تخصيص الحافلة من بين حافلات الخط المختار.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-plus text-primary me-2"></i> {{ __('Subscribe Student to Transport') }}</h2>
    <a href="{{ route('admin.transport-subscribers.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right"></i> {{ __('Back') }}
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <form action="{{ route('admin.transport-subscribers.store') }}" method="POST">
            @csrf
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Select Student') }} <span class="text-danger">*</span></label>
                    <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                        <option value="">{{ __('Search Student...') }}</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name_ar }} - {{ $student->schoolClass->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text small text-muted"><i class="fas fa-info-circle"></i> {{ __('Only students without an active subscription are shown.') }}</div>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Subscription Type') }} <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3 mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="subscription_type" id="type_two_way" value="two_way" {{ old('subscription_type', 'two_way') == 'two_way' ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_two_way">
                                {{ __('Two-way (Round Trip)') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="subscription_type" id="type_one_way" value="one_way" {{ old('subscription_type') == 'one_way' ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_one_way">
                                {{ __('One-way') }}
                            </label>
                        </div>
                    </div>
                    @error('subscription_type') <div class="small text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <h5 class="fw-bold mb-3 border-bottom pb-2 mt-4"><i class="fas fa-route text-muted"></i> {{ __('Bus Assignment') }}</h5>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Transport Route') }} <span class="text-danger">*</span></label>
                    <select name="route_id" id="route_id" class="form-select @error('route_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Route') }}</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}" {{ old('route_id') == $route->id ? 'selected' : '' }}>
                                {{ $route->name }} ({{ number_format($route->cost, 2) }} ر.ي)
                            </option>
                        @endforeach
                    </select>
                    @error('route_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Assign Vehicle (Optional)') }}</label>
                    <select name="vehicle_id" id="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror">
                        <option value="">{{ __('Select Vehicle') }}</option>
                        {{-- Initially loaded with all, will be filtered by JS --}}
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" data-route="{{ $vehicle->route_id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }} ({{ $vehicle->subscribers()->count() }}/{{ $vehicle->capacity }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> {{ __('Create Subscription') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const routeSelect = document.getElementById('route_id');
    const vehicleSelect = document.getElementById('vehicle_id');
    const allVehicles = Array.from(vehicleSelect.options).slice(1); // skip the placeholder

    function filterVehicles() {
        const routeId = routeSelect.value;
        const selectedVehicle = '{{ old('vehicle_id') }}';
        
        // Reset vehicles
        vehicleSelect.innerHTML = '<option value="">{{ __('Select Vehicle') }}</option>';
        
        if (routeId) {
            allVehicles.forEach(option => {
                if (option.getAttribute('data-route') === routeId) {
                    vehicleSelect.appendChild(option.cloneNode(true));
                }
            });
            
            // re-select original value if it exists in the new list
            if (selectedVehicle) {
                vehicleSelect.value = selectedVehicle;
            }
        }
    }

    routeSelect.addEventListener('change', filterVehicles);
    
    // Initial filter on page load (in case of old data)
    filterVehicles();
});
</script>
@endpush
@endsection
