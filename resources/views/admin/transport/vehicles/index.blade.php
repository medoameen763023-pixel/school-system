@extends('layouts.app')

@section('title', __('Transport Vehicles'))

@section('content')
<!--
    واجهة إدارة المركبات (Transport Vehicles Management)
    تعرض جميع حافلات النقل المسجلة في المدرسة مع تفاصيلها:
    رقم اللوحة، الخط المرتبط بها، السعة الإجمالية والمتاحة، بيانات السائق (الاسم ورقم الجوال).
    تمكن الإدارة من تسجيل مركبة جديدة وتوفير خيارات التعديل والحذف.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-bus text-primary me-2"></i> {{ __('Transport Vehicles') }}</h2>
    <a href="{{ route('admin.transport-vehicles.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> {{ __('Add New Vehicle') }}
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('Plate Number') }}</th>
                        <th>{{ __('Route') }}</th>
                        <th>{{ __('Capacity') }}</th>
                        <th>{{ __('Driver Details') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark border border-secondary fs-6" dir="ltr">{{ $vehicle->plate_number }}</span>
                            </td>
                            <td><span class="fw-bold text-primary">{{ $vehicle->route->name ?? '--' }}</span></td>
                            <td>
                                @php
                                    $vacancy = $vehicle->capacity - $vehicle->subscribers_count;
                                @endphp
                                <div><span class="text-muted small">{{ __('Total:') }}</span> {{ $vehicle->capacity }}</div>
                                <div><span class="text-muted small">{{ __('Available:') }}</span> 
                                    <strong class="{{ $vacancy > 0 ? 'text-success' : 'text-danger' }}">{{ $vacancy }}</strong>
                                </div>
                            </td>
                            <td>
                                <div><strong>{{ $vehicle->driver_name }}</strong></div>
                                <div><a href="tel:{{ $vehicle->driver_phone }}" class="text-muted small" dir="ltr"><i class="fas fa-phone-alt fx-1"></i> {{ $vehicle->driver_phone }}</a></div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.transport-vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($vehicle->subscribers_count == 0)
                                    <form action="{{ route('admin.transport-vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('Are you sure you want to delete this vehicle?') }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-bus-alt fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">{{ __('No transport vehicles found.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $vehicles->links() }}
        </div>
    </div>
</div>
@endsection
