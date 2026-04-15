@extends('layouts.app')
@section('header')
    <i class="fas fa-file-invoice-dollar"></i> {{ __('Payrolls') }}
@endsection

@section('content')
<!--
    واجهة مسيرات الرواتب (Payrolls Index)
    تعرض سجل المسيرات الشهرية المكتملة أو المسودة، وتمكنك من الموافقة عليها أو الدفع واستعراض التفاصيل.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Monthly Payrolls') }}</span>
            <a href="{{ route('admin.hr.payrolls.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Generate Payroll') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Month') }}</th>
                        <th>{{ __('Year') }}</th>
                        <th>{{ __('Slips') }}</th>
                        <th>{{ __('Total Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $payroll->month_name }}</td>
                        <td>{{ $payroll->year }}</td>
                        <td><span class="badge bg-info">{{ $payroll->slips_count }}</span></td>
                        <td><strong class="text-primary">{{ number_format($payroll->total_amount, 2) }} ر.ي</strong></td>
                        <td>
                            @if($payroll->status == 'draft')
                                <span class="badge bg-secondary">{{ __('Draft') }}</span>
                            @elseif($payroll->status == 'approved')
                                <span class="badge bg-warning text-dark">{{ __('Approved') }}</span>
                            @else
                                <span class="badge bg-success">{{ __('Paid') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.hr.payrolls.show', $payroll) }}" class="btn btn-info btn-sm" title="{{ __('View') }}"><i class="fas fa-eye"></i> {{ __('View') }}</a>
                                @if($payroll->status == 'draft')
                                    <form action="{{ route('admin.hr.payrolls.approve', $payroll) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm" title="{{ __('Approve') }}"><i class="fas fa-check"></i> {{ __('Approve') }}</button>
                                    </form>
                                    <form action="{{ route('admin.hr.payrolls.destroy', $payroll) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                    </form>
                                @elseif($payroll->status == 'approved')
                                    <form action="{{ route('admin.hr.payrolls.markAsPaid', $payroll) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm" title="{{ __('Mark Paid') }}"><i class="fas fa-money-bill-wave"></i> {{ __('Mark Paid') }}</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">{{ __('No payrolls found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $payrolls->links() }}</div>
        </div>
    </div>
</div>
@endsection
