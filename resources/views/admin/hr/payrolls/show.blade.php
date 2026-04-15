@extends('layouts.app')
@section('header')
    <i class="fas fa-eye"></i> {{ __('Payroll Details') }} - {{ $payroll->month_name }} {{ $payroll->year }}
@endsection

@section('content')
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Payroll Slips') }} | {{ $payroll->month_name }} {{ $payroll->year }}
                @if($payroll->status == 'draft')
                    <span class="badge bg-secondary">{{ __('Draft') }}</span>
                @elseif($payroll->status == 'approved')
                    <span class="badge bg-warning text-dark">{{ __('Approved') }}</span>
                @else
                    <span class="badge bg-success">{{ __('Paid') }}</span>
                @endif
            </span>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn-primary btn-sm" onclick="printPayrollSheet()"><i class="fas fa-print"></i> {{ __('طباعة الكشف كاملاً') }}</button>
                <a href="{{ route('admin.hr.payrolls.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
            </div>
        </div>
        <div class="card-body" id="payrollPrintArea">
            <!-- Print Header (hidden normally, shown when printing) -->
            <div id="printHeader" style="display:none; text-align:center; margin-bottom: 20px;">
                <h2 style="margin-bottom: 5px;">{{ config('app.name', 'نظام إدارة المدرسة') }}</h2>
                <h3 style="color: #2c3e50;">{{ __('كشف المرتبات') }} — {{ $payroll->month_name }} {{ $payroll->year }}</h3>
                <p style="color: #666;">{{ __('تاريخ الطباعة') }}: {{ now()->format('Y-m-d H:i') }}</p>
                <hr>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="card" style="background: var(--card-bg); border: 1px solid var(--border-color); padding: 15px; text-align: center;">
                        <h5 style="color: var(--text-muted);">{{ __('Total Amount') }}</h5>
                        <h3 style="color: var(--primary-color);">{{ number_format($payroll->total_amount, 2) }} ر.ي</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card" style="background: var(--card-bg); border: 1px solid var(--border-color); padding: 15px; text-align: center;">
                        <h5 style="color: var(--text-muted);">{{ __('Slips') }}</h5>
                        <h3 style="color: var(--info-color);">{{ $slips->count() }}</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card" style="background: var(--card-bg); border: 1px solid var(--border-color); padding: 15px; text-align: center;">
                        <h5 style="color: var(--text-muted);">{{ __('Status') }}</h5>
                        <h3>
                            @if($payroll->status == 'paid') <span class="text-success">{{ __('Paid') }}</span>
                            @elseif($payroll->status == 'approved') <span class="text-warning">{{ __('Approved') }}</span>
                            @else <span class="text-secondary">{{ __('Draft') }}</span>
                            @endif
                        </h3>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" id="payrollTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Basic Salary') }}</th>
                        <th>{{ __('Bonuses') }}</th>
                        <th>{{ __('Deductions') }}</th>
                        <th>{{ __('Advances') }}</th>
                        <th>{{ __('Net Salary') }}</th>
                        <th class="no-print">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slips as $slip)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $slip->staff->full_name_ar ?? '-' }}</strong></td>
                        <td><span class="badge bg-{{ $slip->employee_type == 'App\\Models\\Teacher' ? 'primary' : 'secondary' }}">{{ $slip->staff_type_label }}</span></td>
                        <td>{{ number_format($slip->basic_salary, 2) }}</td>
                        <td class="text-success">+{{ number_format($slip->bonuses, 2) }}</td>
                        <td class="text-danger">-{{ number_format($slip->deductions, 2) }}</td>
                        <td class="text-warning">-{{ number_format($slip->advances_deducted, 2) }}</td>
                        <td><strong class="text-primary">{{ number_format($slip->net_salary, 2) }} ر.ي</strong></td>
                        <td class="no-print">
                            <div class="crud-actions">
                                <a href="{{ route('admin.hr.payrolls.slips.edit', $slip) }}" class="btn btn-warning btn-sm" title="{{ __('Edit') }}"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                                <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.hr.payrolls.slips.pdf', $slip) }}')" class="btn btn-info btn-sm" title="{{ __('Print') }}"><i class="fas fa-file-pdf"></i> {{ __('Print') }}</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td colspan="3">{{ __('الإجمالي') }}</td>
                        <td>{{ number_format($slips->sum('basic_salary'), 2) }}</td>
                        <td class="text-success">+{{ number_format($slips->sum('bonuses'), 2) }}</td>
                        <td class="text-danger">-{{ number_format($slips->sum('deductions'), 2) }}</td>
                        <td class="text-warning">-{{ number_format($slips->sum('advances_deducted'), 2) }}</td>
                        <td><strong class="text-primary">{{ number_format($slips->sum('net_salary'), 2) }} ر.ي</strong></td>
                        <td class="no-print"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</div>

<style>
@media print {
    /* Hide non-print elements */
    .no-print, .sidebar, .sidebar-overlay, .top-header, .app-header, .app-footer, 
    nav, .card-header, .btn, .crud-actions, .pagination-wrap, .mobile-toggle, 
    .mobile-bottom-nav, .breadcrumb, .footer, .sidebar-toggle, .dark-mode-toggle,
    .lang-switcher, .notification-wrapper, .welcome-banner-pro, .quick-actions-card,
    .welcome-actions, .row.mb-3 { 
        display: none !important; 
    }

    /* Show print header */
    #printHeader { display: block !important; }

    /* Reset layout - make everything visible and full width */
    body, html { 
        background: #fff !important; 
        margin: 0 !important; 
        padding: 0 !important;
        overflow: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .main-content {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        min-height: auto !important;
        overflow: visible !important;
    }

    .content-body {
        padding: 0 !important;
        overflow: visible !important;
    }

    .admin-page, .card, .card-body, .crud-card { 
        margin: 0 !important; 
        padding: 10px !important; 
        border: none !important; 
        box-shadow: none !important; 
        background: #fff !important; 
        overflow: visible !important;
        max-width: 100% !important;
        width: 100% !important;
    }

    /* Fix table-responsive overflow that clips content */
    .table-responsive {
        overflow: visible !important;
        width: 100% !important;
    }

    /* Table styles */
    .table { 
        font-size: 11px; 
        width: 100% !important; 
        min-width: 0 !important;
        table-layout: auto !important;
    }
    .table th, .table td { 
        padding: 5px 8px !important; 
        border: 1px solid #333 !important; 
        color: #000 !important; 
        white-space: normal !important;
    }
    thead tr { background: #ddd !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .text-success { color: #198754 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .text-danger { color: #dc3545 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .text-warning { color: #cc8800 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .text-primary { color: #0d6efd !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    tfoot tr { background: #eee !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    /* Ensure badges show text properly */
    .badge { 
        border: 1px solid #333 !important; 
        color: #000 !important; 
        background: #eee !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
<script>
function printPayrollSheet() {
    document.getElementById('printHeader').style.display = 'block';
    window.print();
    setTimeout(function() {
        document.getElementById('printHeader').style.display = 'none';
    }, 1000);
}
</script>

@endsection

