@extends('layouts.app')
@section('header', __('Leave Requests'))

@section('content')
<!--
    واجهة إدارة طلبات الإجازة (Leave Requests Index)
    تعرض للإدارة (الـ Admin) طلبات الإجازة المقدمة من المعلمين والموظفين،
    مع تفاصيل مثل نوع الإجازة، مدتها، والسبب. كما تتضمن أزراراً للموافقة (Approve) أو الرفض (Reject).
-->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-plane-departure"></i> {{ __('Leave Requests') }}</h3></div>
    <div class="card-body">
        <form method="GET" class="filter-form mb-3">
            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">{{ __('All') }}</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('Approved') }}</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('Rejected') }}</option>
            </select>
        </form>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Teacher') }}</th>
                        <th>{{ __('Leave Type') }}</th>
                        <th>{{ __('Start Date') }}</th>
                        <th>{{ __('End Date') }}</th>
                        <th>{{ __('Reason') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td>{{ $req->teacher->full_name_ar ?? '-' }}</td>
                        <td>{{ __( ucfirst($req->leave_type) ) }}</td>
                        <td>{{ $req->start_date->format('Y-m-d') }}</td>
                        <td>{{ $req->end_date->format('Y-m-d') }}</td>
                        <td>{{ Str::limit($req->reason, 40) }}</td>
                        <td>
                            <span class="badge badge-{{ $req->status == 'approved' ? 'success' : ($req->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ __( ucfirst($req->status) ) }}
                            </span>
                        </td>
                        <td>
                            @if($req->status == 'pending')
                            <form method="POST" action="{{ route('admin.leave-requests.approve', $req) }}" style="display:inline;">
                                @csrf
                                <button class="btn btn-sm btn-success" title="{{ __('Approve') }}"><i class="fas fa-check"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.leave-requests.reject', $req) }}" style="display:inline;">
                                @csrf
                                <button class="btn btn-sm btn-danger" title="{{ __('Reject') }}"><i class="fas fa-times"></i></button>
                            </form>
                            @else
                                <small>{{ $req->reviewer->name ?? '' }}</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $requests->links() }}
    </div>
</div>
@endsection
