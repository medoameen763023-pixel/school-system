@extends('layouts.app')
@section('header')
    <i class="fas fa-percentage"></i> {{ __('Discounts') }}
@endsection

@section('content')
<!--
    واجهة إدارة الخصومات (Discounts Index)
    تعرض للأدمن قائمة بالخصومات المتاحة (مثل خصم الإخوة، خصم التفوق) مع تحديد
    نوع الخصم (نسبة مئوية أو مبلغ ثابت) وقيمته وحالته (نشط/غير نشط).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Discounts') }}</span>
            <a href="{{ route('admin.discounts.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Discount') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name (AR)') }}</th>
                        <th>{{ __('Name (EN)') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Value') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($discounts as $discount)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $discount->name_ar }}</strong></td>
                        <td>{{ $discount->name_en ?? '-' }}</td>
                        <td>
                            @if($discount->type == 'percentage')
                                <span class="badge bg-info">{{ __('Percentage') }}</span>
                            @else
                                <span class="badge bg-primary">{{ __('Fixed') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($discount->type == 'percentage')
                                {{ $discount->value }}%
                            @else
                                {{ number_format($discount->value, 2) }} ر.ي
                            @endif
                        </td>
                        <td>
                            @if($discount->is_active)
                                <span class="badge bg-success">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-danger">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.discounts.edit', $discount) }}" class="btn btn-warning btn-sm" title="{{ __('Edit') }}"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                                <form action="{{ route('admin.discounts.destroy', $discount) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">{{ __('No discounts found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $discounts->links() }}</div>
        </div>
    </div>
</div>
@endsection
