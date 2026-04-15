@extends('layouts.app')

@section('title', __('Edit Transport Subscription'))

@section('content')
<!--
    واجهة تعديل اشتراك النقل (Edit Transport Subscription)
    تسمح للإدارة بتعديل تفاصيل اشتراك طالب مسجل في خدمة النقل.
    يمكن تعديل نوع الاشتراك (ذهاب/عودة)، وتغيير خط السير المخصص له، 
    وكذلك إعادة تعيين أو تغيير المركبة بناءً على الخط المحدد لتغييرات النقل.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit text-primary me-2"></i> {{ __('Edit Transport Subscription') }}</h2>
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
        
        <form action="{{ route('admin.transport-subscribers.update', $transportSubscriber->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-muted">{{ __('Student') }}</label>
                    <input type="text" class="form-control" value="{{ $transportSubscriber->student->full_name_ar ?? '--' }}" disabled>
                    <div class="form-text small"><i class="fas fa-info-circle"></i> {{ __('The student assigned to the subscription cannot be changed. Delete and re-create instead.') }}</div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">{{ __('Subscription Type') }} <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3 mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="subscription_type" id="type_two_way" value="two_way" {{ old('subscription_type', $transportSubscriber->subscription_type) == 'two_way' ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_two_way">
                                {{ __('Two-way (Round Trip)') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="subscription_type" id="type_one_way" value="one_way" {{ old('subscription_type', $transportSubscriber->subscription_type) == 'one_way' ? 'checked' : '' }}>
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
                            <option value="{{ $route->id }}" {{ old('route_id', $transportSubscriber->route_id) == $route->id ? 'selected' : '' }}>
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
                            <option value="{{ $vehicle->id }}" data-route="{{ $vehicle->route_id }}" {{ old('vehicle_id', $transportSubscriber->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }} ({{ $vehicle->subscribers()->count() }}/{{ $vehicle->capacity }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> {{ __('Update Subscription') }}</button>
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
    
    // Store original selected so we don't clear it inappropriately
    const initialSelectedVehicle = '{{ old('vehicle_id', $transportSubscriber->vehicle_id) }}';

    function filterVehicles() {
        const routeId = routeSelect.value;
        const currentSelected = vehicleSelect.value;
        
        // Reset vehicles
        vehicleSelect.innerHTML = '<option value="">{{ __('Select Vehicle') }}</option>';
        
        if (routeId) {
            allVehicles.forEach(option => {
                if (option.getAttribute('data-route') === routeId) {
                    vehicleSelect.appendChild(option.cloneNode(true));
                }
            });
            
            // Re-select value if it's in the new list
            let oldOpt = Array.from(vehicleSelect.options).find(opt => opt.value === initialSelectedVehicle);
            if(oldOpt && currentSelected === "" && initialSelectedVehicle !== "") {
               vehicleSelect.value = initialSelectedVehicle;
            } else if (currentSelected !== "") {
                let currentOpt = Array.from(vehicleSelect.options).find(opt => opt.value === currentSelected);
                if(currentOpt) {
                     vehicleSelect.value = currentSelected;
                }
            }
        }
    }

    routeSelect.addEventListener('change', function() {
        vehicleSelect.value = ""; // clear vehicle selection when route changes
        filterVehicles();
    });
    
    // Initial filter on page load
    filterVehicles();
});
</script>
@endpush
@endsection
