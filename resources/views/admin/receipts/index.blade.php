@extends('layouts.app')

@section('header')
    <i class="fas fa-receipt"></i> {{ __('Receipts') }}
@endsection

@section('content')
<!--
    واجهة سندات القبض (Receipts Index)
    تعرض قائمة بجميع السندات المالية المحصلة من الطلاب، مع إمكانية عرض وطباعة السند أو حذفه.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Receipts') }}</span>
            <a href="{{ route('admin.receipts.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Receipt') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Student') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receipts as $receipt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $receipt->student->{'full_name_'.app()->getLocale()} ?? $receipt->student->user->name ?? '-' }}</td>
                        <td>{{ number_format($receipt->amount, 2) }} ر.ي</td>
                        <td>{{ $receipt->receipt_date }}</td>
                        <td>{{ Str::limit($receipt->description, 40) }}</td>
                        <td>
                            <div class="crud-actions">
                                <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.receipts.pdf', $receipt->id) }}')" class="btn btn-info btn-sm" title="{{ __('Print') }}"><i class="fas fa-print"></i> {{ __('Print') }}</a>
                                <form action="{{ route('admin.receipts.destroy', $receipt->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">{{ __('No receipts found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $receipts->links() }}</div>
        </div>
    </div>
</div>


@endsection

