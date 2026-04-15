@extends('layouts.app')

@section('title', __('Transport Subscribers'))

@section('content')
<!--
    واجهة إدارة المشتركين في النقل (Transport Subscribers Management)
    تعرض جميع الطلاب المشتركين في خدمة النقل المدرسي مع تفاصيل كل اشتراك:
    اسم الطالب، الصف، خط السير، الحافلة (المرتبطة بالخط)، ونوع الاشتراك (ذهاب/عودة/كلاهما).
    تتضمن إحصائيات علوية (Total Subscriptions, Active Vehicles, Available Seats)
    وأزرار لإضافة اشتراك جديد، تعديل، أو إلغاء اشتراك.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users-cog text-primary me-2"></i> {{ __('Transport Subscribers') }}</h2>
    <a href="{{ route('admin.transport-subscribers.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> {{ __('Subscribe Student') }}
    </a>
</div>

<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            {{ __('Total Subscriptions') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSubscribers }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            {{ __('Active Vehicles') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalVehicles }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bus fa-2x text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            {{ __('Global Available Seats') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $availableSeats }} <span class="text-muted small">/ {{ $totalCapacity }}</span></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chair fa-2x text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                        <th>{{ __('Student Name') }}</th>
                        <th>{{ __('Class') }}</th>
                        <th>{{ __('Route') }}</th>
                        <th>{{ __('Vehicle') }}</th>
                        <th>{{ __('Subscription Type') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscribers as $subscriber)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $subscriber->student->full_name_ar ?? '--' }}</td>
                            <td><span class="badge bg-secondary">{{ $subscriber->student->schoolClass->name ?? '--' }}</span></td>
                            <td class="text-primary">{{ $subscriber->route->name ?? '--' }}</td>
                            <td>
                                @if($subscriber->vehicle)
                                    <span class="badge bg-dark bg-opacity-10 text-dark border border-secondary" dir="ltr">{{ $subscriber->vehicle->plate_number }}</span>
                                @else
                                    <span class="text-muted small">{{ __('Not Assigned') }}</span>
                                @endif
                            </td>
                            <td><span class="badge {{ $subscriber->subscription_type == 'two_way' ? 'bg-success' : 'bg-info text-dark' }}">{{ $subscriber->subscriptionTypeLabel }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.transport-subscribers.edit', $subscriber) }}" class="btn btn-sm btn-outline-primary mb-1">
                                    <i class="fas fa-edit"></i> {{ __('Edit') }}
                                </a>
                                <form action="{{ route('admin.transport-subscribers.destroy', $subscriber->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger text-white mb-1" onclick="return confirm('{{ __('Are you sure you want to cancel this student\'s subscription?') }}')">
                                        <i class="fas fa-times"></i> {{ __('Delete') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-user-slash fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">{{ __('No transport subscriptions found.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $subscribers->links() }}
        </div>
    </div>
</div>
@endsection
