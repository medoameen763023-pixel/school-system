@extends('layouts.app')

@section('title', __('Transport Routes'))

@section('content')
<!--
    واجهة إدارة خطوط النقل (Transport Routes Management)
    تعرض قائمة بجميع خطوط سير الحافلات المتاحة في المدرسة.
    يحتوي كل خط على معلومات حول الاسم، الوصف، التكلفة، عدد المركبات المسجلة فيه، 
    وعدد الطلاب المشتركين. وتتيح للإدارة إضافة خط جديد، تعديل خط حالي، أو حذفه (إذا لم يكن مرتبطاً بمركبات أو مشتركين).
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-route text-primary me-2"></i> {{ __('Transport Routes') }}</h2>
    <a href="{{ route('admin.transport-routes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> {{ __('Add New Route') }}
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
                        <th>{{ __('Route Name') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Cost') }}</th>
                        <th>{{ __('Vehicles') }}</th>
                        <th>{{ __('Subscribers') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $route)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold text-primary">{{ $route->name }}</td>
                            <td><span class="text-muted small">{{ Str::limit($route->description, 50) ?: '--' }}</span></td>
                            <td><span class="badge bg-success bg-opacity-10 text-success fs-6 border border-success">{{ number_format($route->cost, 2) }} ر.ي</span></td>
                            <td><span class="badge bg-info text-dark">{{ $route->vehicles_count }}</span></td>
                            <td><span class="badge bg-secondary">{{ $route->subscribers_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.transport-routes.edit', $route) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($route->vehicles_count == 0 && $route->subscribers_count == 0)
                                    <form action="{{ route('admin.transport-routes.destroy', $route) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('Are you sure you want to delete this route?') }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-map-marked-alt fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">{{ __('No transport routes found.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $routes->links() }}
        </div>
    </div>
</div>
@endsection
