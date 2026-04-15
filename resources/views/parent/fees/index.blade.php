@extends('layouts.app')

@section('title', __('Financial Management'))

@section('content')
<!--
    واجهة الإدارة المالية والرسوم (Financial Management)
    تتيح لولي الأمر استعراض الرسوم الدراسية المطلوبة لأبنائه مع ملخص للمبالغ (الإجمالي، المدفوع، المتبقي).
    تعرض الواجهة جدولاً بفواتير الرسوم شاملة تفاصيل كل فاتورة (النوع، المبلغ، الخصم، حالة السداد).
    كما توفر زر لطباعة كل فاتورة، وزر لعرض تفاصيل الدفع (رقم الحساب وطرق التحويل) للفواتير غير المسددة بالكامل.
-->
<div class="admin-page">

    {{-- بطاقات الإحصائيات --}}
    <div class="fee-stats-grid">
        <div class="fee-stat-card">
            <div class="fee-stat-icon" style="background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.06)); color: #6366f1;">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="fee-stat-info">
                <span class="fee-stat-label">{{ __('Total Fees') }}</span>
                <span class="fee-stat-value" style="color: #6366f1;">{{ number_format($totalAmount, 2) }} ر.ي</span>
            </div>
        </div>
        <div class="fee-stat-card">
            <div class="fee-stat-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.06)); color: #10b981;">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="fee-stat-info">
                <span class="fee-stat-label">{{ __('Total Paid') }}</span>
                <span class="fee-stat-value" style="color: #10b981;">{{ number_format($totalPaid, 2) }} ر.ي</span>
            </div>
        </div>
        <div class="fee-stat-card">
            <div class="fee-stat-icon" style="background: linear-gradient(135deg, rgba(239,68,68,0.12), rgba(239,68,68,0.06)); color: #ef4444;">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="fee-stat-info">
                <span class="fee-stat-label">{{ __('Remaining Balance') }}</span>
                <span class="fee-stat-value" style="color: #ef4444;">{{ number_format($totalDue, 2) }} ر.ي</span>
            </div>
        </div>
    </div>

    {{-- جدول الفواتير --}}
    <div class="card crud-card" style="margin-top: 20px;">
        <div class="card-header">
            <span><i class="fas fa-file-invoice" style="margin-inline-end: 8px; color: #6366f1;"></i> {{ __('Fee Invoices') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: var(--table-header-bg, #f8fafc);">
                        <tr>
                            <th>#</th>
                            <th>{{ __('Student Name') }}</th>
                            <th>{{ __('Fee Type') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Discount') }}</th>
                            <th>{{ __('Net Amount') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Invoice Date') }}</th>
                            <th class="text-end">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            @php
                                $netAmount = $invoice->amount - ($invoice->discount_amount ?? 0);
                                $paidAmount = $invoice->receipts->sum('amount');
                                $remaining = max(0, $netAmount - $paidAmount);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $invoice->student->full_name_ar ?? '--' }}</strong></td>
                                <td><span class="badge" style="background: rgba(99,102,241,0.1); color: #6366f1; padding: 4px 10px; border-radius: 8px;">{{ $invoice->feeType->name_ar ?? '--' }}</span></td>
                                <td>{{ number_format($invoice->amount, 2) }} ر.ي</td>
                                <td>
                                    @if($invoice->discount_amount > 0)
                                        <span style="color: #16a34a; font-weight: 600;">
                                            <i class="fas fa-tag"></i> -{{ number_format($invoice->discount_amount, 2) }} ر.ي
                                        </span>
                                        @if($invoice->discount)
                                            <br><small style="color: #64748b;">{{ $invoice->discount->{'name_'.app()->getLocale()} ?? $invoice->discount->name_ar }}</small>
                                        @endif
                                    @else
                                        <span style="color: #94a3b8;">—</span>
                                    @endif
                                </td>
                                <td><strong style="color: #1e40af;">{{ number_format($netAmount, 2) }} ر.ي</strong></td>
                                <td>
                                    @if($remaining <= 0)
                                        <span class="badge" style="background: rgba(16,185,129,0.1); color: #10b981; padding: 5px 12px; border-radius: 8px;"><i class="fas fa-check-circle"></i> {{ __('Paid') }}</span>
                                    @elseif($paidAmount > 0)
                                        <span class="badge" style="background: rgba(245,158,11,0.1); color: #d97706; padding: 5px 12px; border-radius: 8px;"><i class="fas fa-clock"></i> {{ __('Partial') }}</span>
                                    @else
                                        <span class="badge" style="background: rgba(239,68,68,0.1); color: #ef4444; padding: 5px 12px; border-radius: 8px;"><i class="fas fa-exclamation-circle"></i> {{ __('Unpaid') }}</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    @if($remaining > 0)
                                        <button type="button" class="btn btn-sm btn-outline-success mb-1" style="border-radius: 8px;" onclick="document.getElementById('paymentInstructionModal').classList.add('show')">
                                            <i class="fas fa-university"></i> {{ __('إرشادات الدفع') }}
                                        </button>
                                    @endif
                                    <a href="javascript:void(0)" onclick="inlinePrint('{{ route('parent.fees.exportPdf', $invoice) }}')" class="btn btn-sm btn-info mb-1" style="border-radius: 8px;" title="{{ __('Print') }}">
                                        <i class="fas fa-print"></i> {{ __('Print') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-check-circle" style="font-size: 2.5rem; opacity: 0.3; display: block; margin-bottom: 12px; color: #10b981;"></i>
                                    <p class="mb-0">{{ __('No fee invoices found for your children.') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($invoices->hasPages())
        <div class="card-footer">
            {{ $invoices->links() }}
        </div>
        @endif
    </div>

    <!-- Payment Instruction Modal -->
    <div id="paymentInstructionModal" class="admin-modal" onclick="if(event.target===this) this.classList.remove('show')">
        <div class="modal-dialog" style="max-width: 500px; margin: 1.75rem auto;">
            <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header" style="padding: 1.2rem 1.5rem; border-bottom: 1px solid #e9ecef; background: linear-gradient(135deg, #10b981, #059669); color: #fff;">
                    <h5 class="modal-title m-0"><i class="fas fa-info-circle" style="margin-inline-end: 8px;"></i> {{ __('طرق الدفع المتاحة') }}</h5>
                    <button type="button" onclick="document.getElementById('paymentInstructionModal').classList.remove('show')" aria-label="Close" style="background: rgba(255,255,255,0.2); border: none; font-size: 1.2rem; color: #fff; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        &times;
                    </button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-university" style="font-size: 2.5rem; color: #10b981; margin-bottom: 12px; display: block;"></i>
                        <h5 class="fw-bold" style="color: #d32f2f;">{{ \App\Models\Setting::getValue('bank_name', 'ar', 'بنك الكريمي الإسلامي') }}</h5>
                    </div>
                    
                    <p class="text-muted mb-4">{{ __('يرجى التأكد من كتابة اسم الطالب ومرحلته الدراسية في الملاحظات عند التحويل لتأكيد سداد الرسوم.') }}</p>
                    
                    <div style="background: var(--dp-surface, #f8fafc); padding: 16px; border-radius: 12px; margin-bottom: 16px; border: 1px solid var(--dp-border, #e2e8f0); text-align: start;">
                        <div style="margin-bottom: 10px;"><strong><i class="fas fa-hashtag" style="color: #10b981; margin-inline-end: 8px;"></i> رقم الحساب:</strong> <span style="font-size: 1.1rem; font-weight: 700; color: #6366f1; user-select: all;">{{ \App\Models\Setting::getValue('bank_account_number', 'ar', '3081539827') }}</span></div>
                        <div style="margin-bottom: 10px;"><strong><i class="fas fa-user" style="color: #10b981; margin-inline-end: 8px;"></i> اسم الحساب:</strong> <span>{{ \App\Models\Setting::getValue('bank_account_name', 'ar', 'محمد أمين الجراش') }}</span></div>
                        <div><strong><i class="fas fa-phone" style="color: #10b981; margin-inline-end: 8px;"></i> للتواصل وإرسال الإشعار:</strong> <span style="font-size: 1.1rem; font-weight: 700; color: #6366f1; user-select: all;" dir="ltr">{{ \App\Models\Setting::getValue('bank_contact_phone', 'ar', '736023588') }}</span></div>
                    </div>

                    <div style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.15); border-radius: 12px; padding: 12px 16px; text-align: start; color: #92400e; font-size: 0.88rem;">
                        <i class="fas fa-exclamation-triangle" style="margin-inline-end: 6px;"></i> بعد إتمام الحوالة، يرجى إرسال الإشعار أو صورة السند عبر الواتساب إلى رقم الهاتف المذكور أعلاه ليتم اعتماد السداد في النظام.
                    </div>
                </div>
                <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--dp-border, #e9ecef); display: flex; justify-content: flex-end; background: var(--dp-surface, #f8fafc);">
                    <button type="button" class="btn btn-secondary" style="border-radius: 8px;" onclick="document.getElementById('paymentInstructionModal').classList.remove('show')">{{ __('إغلاق') }}</button>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.fee-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
}
.fee-stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 24px;
    background: var(--dp-card-bg, #fff);
    border-radius: 16px;
    border: 1px solid var(--dp-border, #e2e8f0);
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.fee-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.fee-stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}
.fee-stat-info {
    display: flex;
    flex-direction: column;
}
.fee-stat-label {
    font-size: 0.78rem;
    color: var(--dp-text-muted, #94a3b8);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.fee-stat-value {
    font-size: 1.3rem;
    font-weight: 800;
    margin-top: 2px;
}
body.dark-mode .fee-stat-card { background: var(--dp-card-bg, #1e293b); border-color: var(--dp-border, #334155); }
@media (max-width: 576px) { .fee-stats-grid { grid-template-columns: 1fr; } }
</style>
@endsection
