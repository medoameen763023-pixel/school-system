@extends('layouts.app')

@section('title', __('طلبات السلف'))
@section('header')
    <i class="fas fa-hand-holding-usd"></i> {{ __('طلبات السلف المالية') }}
@endsection

@section('content')
<!--
    واجهة طلبات السلف المالية للمعلم (Teacher Advances)
    تتيح للمعلم تقديم طلب سلفة مالية جديدة (المبلغ، التاريخ، شهر الخصم، السبب)،
    مع عرض سجل الطلبات السابقة وحالاتها (قيد الانتظار، معتمدة، تم الخصم، مرفوضة).
-->
<div class="admin-page">

<div class="row crud-card">

    {{-- نموذج الطلب --}}
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white;">
                <i class="fas fa-plus-circle"></i> {{ __('طلب سلفة جديدة') }}
            </div>
            <div class="card-body">
                <form action="{{ route('teacher.advances.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label">{{ __('المبلغ (ر.ي)') }} <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control" required min="1" placeholder="مثال: 50000">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">{{ __('تاريخ الطلب') }} <span class="text-danger">*</span></label>
                        <input type="date" name="advance_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">{{ __('شهر خصم السلفة (اختياري)') }}</label>
                        <input type="month" name="deduct_month" class="form-control" min="{{ date('Y-m') }}">
                        <small class="text-muted">{{ __('إذا تُرك فارغاً سيتم الخصم في أقرب راتب') }}</small>
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label">{{ __('سبب السلفة (اختياري)') }}</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="{{ __('اكتب سبب طلب السلفة هنا...') }}"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane"></i> {{ __('إرسال الطلب للإدارة') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- الطلبات السابقة --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history"></i> {{ __('سجل طلبات السلف') }}
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead style="background: var(--table-header-bg, #f8fafc);">
                            <tr>
                                <th>#</th>
                                <th>{{ __('المبلغ') }}</th>
                                <th>{{ __('التاريخ') }}</th>
                                <th>{{ __('الحالة') }}</th>
                                <th>{{ __('شهر الخصم المتوقع') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($advances as $advance)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong class="text-danger">{{ number_format($advance->amount, 2) }} ر.ي</strong></td>
                                <td>{{ date('Y-m-d', strtotime($advance->advance_date)) }}</td>
                                <td>
                                    @if($advance->status == 'pending')
                                        <span class="badge bg-warning text-dark">{{ __('قيد الانتظار') }}</span>
                                    @elseif($advance->status == 'approved')
                                        <span class="badge bg-info">{{ __('معتمدة - سيتم خصمها') }}</span>
                                    @elseif($advance->status == 'deducted')
                                        <span class="badge bg-success">{{ __('تم الخصم') }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('مرفوضة/ملغية') }}</span>
                                    @endif
                                </td>
                                <td>{{ $advance->deduct_month ?? __('عند صدور الراتب') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-box-open fs-4 mb-2"></i><br>
                                    {{ __('لم تقم بتقديم أي طلبات سلف سابقة.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($advances->hasPages())
            <div class="card-footer">
                {{ $advances->links() }}
            </div>
            @endif
        </div>
    </div>

</div>
</div>

@endsection
