@extends('layouts.app')
@section('header')
    <i class="fas fa-hand-holding-usd"></i> {{ __('Salary Advances') }}
@endsection

@section('content')
<!--
    واجهة إدارة السلف المالية (Advances Index)
    تعرض للأدمن قائمة بالسلف المقدمة للموظفين والمعلمين مع حالة السلفة (قيد الانتظار، معتمدة، الخ) وإمكانية اتخاذ إجراءات عليها.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Advances') }}</span>
            <a href="{{ route('admin.hr.advances.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Advance') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Staff Member') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Advance Date') }}</th>
                        <th>{{ __('Deduct Month') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($advances as $advance)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $advance->advanceable->full_name_ar ?? '-' }}</td>
                        <td>
                            @if($advance->advanceable_type == 'App\\Models\\Teacher')
                                <span class="badge bg-primary">{{ __('Teacher') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Employee') }}</span>
                            @endif
                        </td>
                        <td><strong class="text-danger">{{ number_format($advance->amount, 2) }} ر.ي</strong></td>
                        <td>{{ $advance->advance_date }}</td>
                        <td>{{ $advance->deduct_month ?? __('Not specified') }}</td>
                        <td>
                            @if($advance->status == 'pending')
                                <span class="badge bg-warning text-dark">{{ __('قيد الانتظار') }}</span>
                            @elseif($advance->status == 'approved')
                                <span class="badge bg-info">{{ __('معتمدة') }}</span>
                            @elseif($advance->status == 'deducted')
                                <span class="badge bg-success">{{ __('تم الخصم') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('ملغية') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($advance->status == 'pending')
                            <div style="display: flex; gap: 5px;">
                                <form action="{{ route('admin.hr.advances.approve', $advance) }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد من اعتماد هذه السلفة؟') }}')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> {{ __('اعتماد السلفة') }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.hr.advances.destroy', $advance) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> {{ __('حذف السلفة') }}
                                    </button>
                                </form>
                            </div>
                            @elseif($advance->status == 'approved')
                            <form action="{{ route('admin.hr.advances.destroy', $advance) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> {{ __('حذف السلفة') }}
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">{{ __('No advances found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $advances->links() }}</div>
        </div>
    </div>
</div>
@endsection
