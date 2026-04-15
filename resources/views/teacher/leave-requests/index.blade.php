@extends('layouts.app')
@section('header', __('Leave Requests'))

@section('content')
<!--
    واجهة طلبات الإجازة (Leave Requests)
    تعرض للمعلم سجل طلبات الإجازة التي قدمها (النوع، تاريخ البداية/النهاية، الحالة) مع زر لتقديم طلب جديد.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-plane-departure"></i> {{ __('Leave Requests') }}</h3>
        <a href="{{ route('teacher.leave-requests.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Leave Type') }}</th><th>{{ __('Start Date') }}</th><th>{{ __('End Date') }}</th><th>{{ __('Status') }}</th></tr></thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td>{{ __( ucfirst($req->leave_type) ) }}</td>
                        <td>{{ $req->start_date->format('Y-m-d') }}</td>
                        <td>{{ $req->end_date->format('Y-m-d') }}</td>
                        <td><span class="badge badge-{{ $req->status == 'approved' ? 'success' : ($req->status == 'pending' ? 'warning' : 'danger') }}">{{ __( ucfirst($req->status) ) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $requests->links() }}
    </div>
</div>
</div>

@endsection
