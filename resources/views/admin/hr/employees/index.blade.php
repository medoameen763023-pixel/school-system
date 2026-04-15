@extends('layouts.app')

@section('header')
    <i class="fas fa-users-cog"></i> {{ __('Staff Management') }}
@endsection

@section('content')
<!--
    واجهة إدارة الموظفين والعاملين (Employees Index)
    تعرض للأدمن قائمة بجميع الموظفين المسجلين في النظام، وتشمل تفاصيل الراتب، القسم، وحالة العقد.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('All Employees') }}</span>
            <a href="{{ route('admin.hr.employees.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Employee') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Employee ID') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Job Title') }}</th>
                        <th>{{ __('Department') }}</th>
                        <th>{{ __('Salary') }}</th>
                        <th>{{ __('Contract') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-secondary">{{ $employee->employee_id }}</span></td>
                        <td><strong>{{ $employee->full_name_ar }}</strong></td>
                        <td>{{ $employee->job_title }}</td>
                        <td>{{ $employee->department ?? '-' }}</td>
                        <td><strong class="text-primary">{{ number_format($employee->salary, 2) }} ر.ي</strong></td>
                        <td>
                            @if($employee->contract_type == 'full_time')
                                <span class="badge bg-success">{{ __('Full Time') }}</span>
                            @elseif($employee->contract_type == 'part_time')
                                <span class="badge bg-warning text-dark">{{ __('Part Time') }}</span>
                            @else
                                <span class="badge bg-info">{{ __('Temporary') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($employee->status == 'active')
                                <span class="badge bg-success">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-danger">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.hr.employees.edit', $employee) }}" class="btn btn-warning btn-sm" title="{{ __('Edit') }}"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                                <form action="{{ route('admin.hr.employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center">{{ __('No employees found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $employees->links() }}</div>
        </div>
    </div>
</div>
@endsection
