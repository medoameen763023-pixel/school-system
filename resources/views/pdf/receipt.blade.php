{{-- قالب كود طباعة سند القبض (Receipt PDF) --}}
@extends('pdf.layout')

@section('pdf-content')
<h2 style="text-align:center; color:#1a5276;">@arfix(__('Receipt')) - @arfix('سند قبض')</h2>
<p style="text-align:center; color:#888;">@arfix(__('Receipt No')): {{ $receipt->id }}</p>

<table style="border: none;">
    <tr><td style="border:none; width:50%;"><span class="info-label">@arfix(__('Student')):</span> @arfix($receipt->student->user->name ?? '-')</td>
        <td style="border:none;"><span class="info-label">@arfix(__('Date')):</span> {{ $receipt->receipt_date }}</td></tr>
    <tr><td style="border:none;"><span class="info-label">@arfix(__('Class')):</span> @arfix($receipt->student->schoolClass->class_name ?? '-')</td>
        <td style="border:none;"><span class="info-label">@arfix(__('Academic Year')):</span> {{ $receipt->academic_year }}</td></tr>
    @if($receipt->feeInvoice)
    <tr><td style="border:none;" colspan="2"><span class="info-label">@arfix(__('Invoice')):</span> #{{ $receipt->feeInvoice->id }} - @arfix($receipt->feeInvoice->feeType->name_ar ?? '')</td></tr>
    @endif
</table>

<div class="amount-box">
    <div class="big">{{ number_format($receipt->amount, 2) }} @arfix('ر.ي')</div>
</div>

<div class="tafqeet">
    @arfix(\App\Helpers\Tafqeet::toWords($receipt->amount))
</div>

@if($receipt->description)
<p><span class="info-label">@arfix(__('Description')):</span> @arfix($receipt->description)</p>
@endif

<div style="margin-top:50px;">
    <table style="border:none; width:100%;">
        <tr>
            <td style="border:none; text-align:center; width:33%;">
                <div class="signature-line">@arfix(__('Accountant'))</div>
            </td>
            <td style="border:none; text-align:center; width:33%;">
                <div class="signature-line">@arfix(__('Parent/Guardian'))</div>
            </td>
            <td style="border:none; text-align:center; width:33%;">
                <div class="signature-line">@arfix(__('Principal'))</div>
            </td>
        </tr>
    </table>
</div>
@endsection
