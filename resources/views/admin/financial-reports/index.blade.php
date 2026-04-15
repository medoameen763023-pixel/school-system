@extends('layouts.app')

@section('header', __('التقرير المالي (الأرباح والخسائر)'))

@section('content')

<!--
    واجهة التقرير المالي (Financial Report)
    تعرض ملخصاً للأرباح والخسائر، إجمالي الدخل (المقبوضات)، تكاليف الرواتب للموارد البشرية،
    والمصروفات العامة. تُظهر هذه الصفحة أيضًا قائمة بأحدث الإيرادات والمصروفات، مع إمكانية التصفية حسب التاريخ.
-->

<!-- Filter Form -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card bg-light">
            <div class="card-body">
                <form action="{{ route('admin.financial-reports.index') }}" method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label>{{ __('من تاريخ') }}</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label>{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> {{ __('تصفية التقرير') }}</button>
                        <a href="{{ route('admin.financial-reports.index') }}" class="btn btn-secondary">{{ __('إلغاء') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Financial Summary Cards -->
<div class="row mb-4">
    <!-- Total Income -->
    <div class="col-md-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <h5 class="card-title"><i class="fas fa-arrow-down mb-2"></i><br> {{ __('إجمالي الدخل (المقبوضات)') }}</h5>
                <h3 class="mb-0">{{ number_format($totalIncome, 2) }}</h3>
            </div>
        </div>
    </div>
    
    <!-- HR Costs -->
    <div class="col-md-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <h5 class="card-title text-center"><i class="fas fa-users-cog mb-2"></i><br> {{ __('تكاليف الرواتب (الموارد البشرية)') }}</h5>
                <h3 class="mb-0">{{ number_format($totalPayrolls, 2) }}</h3>
            </div>
        </div>
    </div>

    <!-- General Expenses -->
    <div class="col-md-3">
        <div class="card text-white bg-danger h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <h5 class="card-title text-center"><i class="fas fa-money-bill-wave mb-2"></i><br> {{ __('المصروفات العامة (تسيير)') }}</h5>
                <h3 class="mb-0">{{ number_format($totalGeneralExpenses, 2) }}</h3>
            </div>
        </div>
    </div>

    <!-- Net Profit/Loss -->
    <div class="col-md-3">
        <div class="card text-white {{ $netProfit >= 0 ? 'bg-primary' : 'bg-dark' }} h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <h5 class="card-title text-center"><i class="fas fa-balance-scale mb-2"></i><br> {{ __('صافي الربح / الخسارة') }}</h5>
                <h3 class="mb-0" dir="ltr">
                    @if($netProfit < 0)
                        - {{ number_format(abs($netProfit), 2) }}
                    @else
                        {{ number_format($netProfit, 2) }}
                    @endif
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Lists Row -->
<div class="row">
    <!-- Recent Income -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h4 class="card-title m-0"><i class="fas fa-receipt"></i> {{ __('أحدث المقبوضات (إيرادات)') }}</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('التاريخ') }}</th>
                                <th>{{ __('الطالب') }}</th>
                                <th>{{ __('البيان') }}</th>
                                <th class="text-success">{{ __('المبلغ') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentIncome as $receipt)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('Y-m-d') }}</td>
                                    <td>{{ $receipt->student->user->name ?? '-' }}</td>
                                    <td>{{ $receipt->description }}</td>
                                    <td class="text-success fw-bold">{{ number_format($receipt->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">{{ __('لا توجد إيرادات حديثة.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('admin.receipts.index') }}" class="btn btn-sm btn-outline-success">{{ __('عرض كل الإيصالات') }}</a>
            </div>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-danger text-white">
                <h4 class="card-title m-0"><i class="fas fa-file-invoice-dollar"></i> {{ __('أحدث المصروفات (مدفوعات)') }}</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('التاريخ') }}</th>
                                <th>{{ __('التصنيف') }}</th>
                                <th>{{ __('العنوان') }}</th>
                                <th class="text-danger">{{ __('المبلغ') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentExpenses as $expense)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}</td>
                                    <td>{{ $expense->category->name_ar ?? '-' }}</td>
                                    <td>{{ $expense->title }}</td>
                                    <td class="text-danger fw-bold">{{ number_format($expense->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">{{ __('لا توجد مصروفات حديثة.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-sm btn-outline-danger">{{ __('عرض كل المصروفات') }}</a>
            </div>
        </div>
    </div>
</div>

@endsection
