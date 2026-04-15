@extends('layouts.app')

@section('header')
    <i class="fas fa-file-invoice-dollar"></i> {{ __('Fee Invoices') }}
@endsection

@section('content')
<!--
    واجهة إدارة فواتير الرسوم الدراسية (Fee Invoices Index)
    تعرض للأدمن قائمة بالفواتير المصدرة للطلاب، توضح نوع الرسوم، المبلغ الإجمالي،
    المبلغ المدفوع والمتبقي، وحالة الفاتورة (مدفوعة كلياً، جزئياً، أو غير مدفوعة).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Fee Invoices') }}</span>
            <a href="{{ route('admin.fee-invoices.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Invoice') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Student') }}</th>
                        <th>{{ __('Fee Type') }}</th>
                        <th>{{ __('Total Amount') }}</th>
                        <th>{{ __('Paid') }}</th>
                        <th>{{ __('Remaining') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $invoice->student->{'full_name_'.app()->getLocale()} ?? $invoice->student->user->name ?? '-' }}</td>
                        <td>{{ $invoice->feeType->{'name_'.app()->getLocale()} ?? '-' }}</td>
                        <td><strong class="text-primary">{{ number_format($invoice->amount, 2) }} ر.ي</strong></td>
                        <td><span class="text-success">{{ number_format($invoice->paid_amount, 2) }} ر.ي</span></td>
                        <td><strong class="text-danger">{{ number_format($invoice->remaining_amount, 2) }} ر.ي</strong></td>
                        <td>
                            @if($invoice->status == 'paid')
                                <span class="badge bg-success">{{ __('Paid') }}</span>
                            @elseif($invoice->status == 'partial')
                                <span class="badge bg-warning text-dark">{{ __('Partial') }}</span>
                            @else
                                <span class="badge bg-danger">{{ __('Unpaid') }}</span>
                            @endif
                        </td>
                        <td>{{ $invoice->invoice_date }}</td>
                        <td>
                            <div class="crud-actions">
                                <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.fee-invoices.pdf', $invoice->id) }}')" class="btn btn-info btn-sm" title="{{ __('Print') }}"><i class="fas fa-print"></i> {{ __('Print') }}</a>
                                <a href="{{ route('admin.fee-invoices.edit', $invoice->id) }}" class="btn btn-warning btn-sm" title="{{ __('Edit') }}"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                                <form action="{{ route('admin.fee-invoices.destroy', $invoice->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center">{{ __('No invoices found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $invoices->links() }}</div>
        </div>
    </div>
</div>


@endsection

