{{-- قالب كود طباعة فاتورة الرسوم (Fee Invoice PDF) --}}
@extends('pdf.layout')

@section('title', __('Fee Invoice'))

@section('pdf-content')
<div style="text-align: center; margin-bottom: 20px;">
    <h2 style="color: #1a5276; margin: 0;">@arfix(__('Fee Invoice'))</h2>
    <p style="color: #666; font-size: 12px; margin: 4px 0 0;">@arfix(__('Invoice Date')): {{ $invoice->invoice_date }}</p>
</div>

<table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
    <tr>
        <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; width: 30%;">@arfix(__('Student Name'))</td>
        <td style="padding: 8px; border: 1px solid #ddd;">@arfix($invoice->student->user->name ?? '-')</td>
        <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; width: 30%;">@arfix(__('Class'))</td>
        <td style="padding: 8px; border: 1px solid #ddd;">@arfix($invoice->student->schoolClass->{'name_'.app()->getLocale()} ?? '-')</td>
    </tr>
    <tr>
        <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold;">@arfix(__('Fee Type'))</td>
        <td style="padding: 8px; border: 1px solid #ddd;">@arfix($invoice->feeType->{'name_'.app()->getLocale()} ?? '-')</td>
        <td style="padding: 8px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold;">@arfix(__('Academic Year'))</td>
        <td style="padding: 8px; border: 1px solid #ddd;">{{ $invoice->academic_year ?? '-' }}</td>
    </tr>
</table>

<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
    <thead>
        <tr style="background: #1a5276; color: white;">
            <th style="padding: 10px; text-align: right;">@arfix(__('Item'))</th>
            <th style="padding: 10px; text-align: center;">@arfix(__('Amount'))</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 10px; border: 1px solid #ddd;">@arfix($invoice->feeType->{'name_'.app()->getLocale()} ?? __('Fee Type'))</td>
            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ number_format($invoice->amount, 2) }} @arfix('ر.ي')</td>
        </tr>
        @if($invoice->discount_amount > 0)
        <tr style="color: #e74c3c;">
            <td style="padding: 10px; border: 1px solid #ddd;">@arfix(__('Discount')) {{ $invoice->discount ? '('.$invoice->discount->name.')' : '' }}</td>
            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">- {{ number_format($invoice->discount_amount, 2) }} @arfix('ر.ي')</td>
        </tr>
        @endif
        <tr style="background: #f8f9fa; font-weight: bold;">
            <td style="padding: 10px; border: 1px solid #ddd;">@arfix(__('Total'))</td>
            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ number_format($invoice->amount - ($invoice->discount_amount ?? 0), 2) }} @arfix('ر.ي')</td>
        </tr>
        <tr style="color: #27ae60;">
            <td style="padding: 10px; border: 1px solid #ddd;">@arfix(__('Paid'))</td>
            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ number_format($invoice->paid_amount, 2) }} @arfix('ر.ي')</td>
        </tr>
        <tr style="font-weight: bold; color: #e74c3c;">
            <td style="padding: 10px; border: 1px solid #ddd;">@arfix(__('Remaining'))</td>
            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ number_format($invoice->remaining_amount, 2) }} @arfix('ر.ي')</td>
        </tr>
    </tbody>
</table>

@if($invoice->description)
<div style="margin-bottom: 20px; padding: 10px; background: #f8f9fa; border-radius: 6px;">
    <strong>@arfix(__('Notes')):</strong> @arfix($invoice->description)
</div>
@endif

<div style="margin-top: 40px; display: flex; justify-content: space-between;">
    <div style="text-align: center; width: 45%; display: inline-block;">
        <div style="border-top: 1px solid #333; padding-top: 8px; margin-top: 40px;">@arfix(__('Accountant'))</div>
    </div>
    <div style="text-align: center; width: 45%; display: inline-block; float: left;">
        <div style="border-top: 1px solid #333; padding-top: 8px; margin-top: 40px;">@arfix(__('Parent/Guardian'))</div>
    </div>
</div>
@endsection
