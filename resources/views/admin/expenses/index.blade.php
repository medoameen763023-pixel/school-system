@extends('layouts.app')

@section('header')
    <i class="fas fa-money-bill-wave"></i> {{ __('إدارة المصروفات (المدفوعات)') }}
@endsection

@section('content')
<!--
    واجهة إدارة المصروفات (Expenses Index)
    تعرض قائمة بكافة المصروفات (المدفوعات) التي قامت بها المدرسة،
    وتوضيح تصنيف المصروف، المبلغ، التاريخ، ومن قام بتسجيله.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('قائمة المصروفات') }}</span>
            <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> {{ __('تسجيل مصروف جديد') }}
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('العنوان') }}</th>
                            <th>{{ __('التصنيف') }}</th>
                            <th>{{ __('المبلغ') }}</th>
                            <th>{{ __('التاريخ') }}</th>
                            <th>{{ __('طباعة') }}</th>
                            <th>{{ __('سجل بواسطة') }}</th>
                            <th>{{ __('العمليات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $expense->title }}</td>
                                <td>{{ $expense->category->name_ar ?? '-' }}</td>
                                <td><strong>{{ number_format($expense->amount, 2) }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}</td>
                                <td>
                                    <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.expenses.print', $expense) }}')" class="btn btn-sm btn-info" title="{{ __('طباعة') }}">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                                <td>{{ $expense->recordedBy->name ?? '-' }}</td>
                                <td>
                                    <div class="crud-actions">
                                        <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-warning btn-sm" title="{{ __('تعديل') }}">
                                            <i class="fas fa-edit"></i> {{ __('تعديل') }}
                                        </a>
                                        <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" style="display:inline-block;" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-delete" title="{{ __('حذف') }}">
                                                <i class="fas fa-trash"></i> {{ __('حذف') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">{{ __('لا توجد مصروفات مسجلة.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

@endsection
