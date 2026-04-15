@extends('layouts.app')
@section('header')
    <i class="fas fa-user-shield"></i> {{ __('Admin Management') }}
@endsection

@section('content')
<!--
    واجهة استعراض المشرفين (Admins Index)
    تعرض هذه الصفحة قائمة بجميع مديري النظام والمشرفين الفرعيين.
    تتيح للمدير العام (Super Admin) إضافة مشرفين جدد أو تعديل/حذف الحاليين.
-->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3><i class="fas fa-users-cog"></i> {{ __('Admin Accounts') }}</h3>
        @if(auth()->user()->is_super_admin)
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> {{ __('Add Sub-Admin') }}
        </a>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Created At') }}</th>
                        @if(auth()->user()->is_super_admin)
                        <th>{{ __('Actions') }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight: 600;">{{ $admin->name }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>{{ $admin->phone ?? '—' }}</td>
                        <td>
                            @if($admin->is_super_admin)
                                <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    <i class="fas fa-crown"></i> {{ __('Super Admin') }}
                                </span>
                            @else
                                <span style="background: #e0e7ff; color: #4338ca; padding: 4px 12px; border-radius: 12px; font-size: 0.8rem;">
                                    <i class="fas fa-user-cog"></i> {{ __('Sub-Admin') }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $admin->created_at?->format('Y-m-d') ?? '—' }}</td>
                        @if(auth()->user()->is_super_admin)
                        <td>
                            @if(!$admin->is_super_admin)
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                            @else
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $admins->links() }}
    </div>
</div>
@endsection
