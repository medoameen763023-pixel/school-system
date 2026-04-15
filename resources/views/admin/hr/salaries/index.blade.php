@extends('layouts.app')

@section('header')
    <i class="fas fa-money-check-alt"></i> {{ __('Employee Salaries') }}
@endsection

@section('content')
<!--
    واجهة إدارة الرواتب الأساسية (Salaries Index)
    تعرض قائمة بجميع المعلمين والموظفين ورواتبهم الأساسية مع إمكانية تعديل الراتب لكل فرد.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Salaries') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Specialization') }}</th>
                        <th>{{ __('Salary') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $member->full_name_ar ?? ($member->user->name ?? '-') }}</td>
                        <td>
                            @if($member->staff_type == 'teacher')
                                <span class="badge bg-primary"><i class="fas fa-chalkboard-teacher"></i> {{ $member->staff_type_label }}</span>
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-user-tie"></i> {{ $member->staff_type_label }}</span>
                            @endif
                        </td>
                        <td>{{ $member->specialization ?? $member->job_title ?? '-' }}</td>
                        <td><strong class="text-success">{{ number_format($member->salary ?? 0, 2) }} ر.ي</strong></td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.hr.salaries.edit', ['type' => $member->staff_type, 'id' => $member->id]) }}" class="btn btn-warning btn-sm" title="{{ __('تعديل الراتب') }}">
                                    <i class="fas fa-edit"></i> {{ __('تعديل') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">{{ __('لا يوجد موظفين مسجلين') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
