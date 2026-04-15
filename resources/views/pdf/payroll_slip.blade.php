{{-- قالب كود طباعة قسيمة الراتب (Payroll Slip PDF) --}}
@extends('pdf.layout')

@section('pdf-content')
<h2 style="text-align:center; color:#1a5276;">@arfix(__('Payroll Slip')) - @arfix('قسيمة راتب')</h2>
<p style="text-align:center; color:#888;">@arfix($slip->payroll->month_name ?? '') {{ $slip->payroll->year ?? '' }}</p>

<table style="border:none;">
    <tr>
        <td style="border:none; width:50%;"><span class="info-label">@arfix(__('Name')):</span> <strong>@arfix($slip->staff->full_name_ar ?? '-')</strong></td>
        <td style="border:none;"><span class="info-label">@arfix(__('Employee ID')):</span> {{ $slip->staff->employee_id ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border:none;"><span class="info-label">@arfix(__('Job Title')):</span> @arfix($slip->staff->job_title ?? '-')</td>
        <td style="border:none;"><span class="info-label">@arfix(__('Date')):</span> {{ now()->format('Y-m-d') }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>@arfix(__('Item'))</th>
            <th>@arfix(__('Amount')) (@arfix('ر.ي'))</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>@arfix(__('Basic Salary'))</td>
            <td>{{ number_format($slip->basic_salary, 2) }}</td>
        </tr>
        <tr>
            <td>@arfix(__('Bonuses'))</td>
            <td style="color:green;">+{{ number_format($slip->bonuses, 2) }}</td>
        </tr>
        <tr>
            <td>@arfix(__('Deductions'))</td>
            <td style="color:red;">-{{ number_format($slip->deductions, 2) }}</td>
        </tr>
        <tr>
            <td>@arfix(__('Advances Deducted'))</td>
            <td style="color:red;">-{{ number_format($slip->advances_deducted, 2) }}</td>
        </tr>
        <tr style="background: #1a5276; color: white; font-weight: bold;">
            <td>@arfix(__('Net Salary'))</td>
            <td>{{ number_format($slip->net_salary, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="tafqeet">
    @arfix(\App\Helpers\Tafqeet::toWords($slip->net_salary))
</div>

@if($slip->notes)
<p><span class="info-label">@arfix(__('Notes')):</span> @arfix($slip->notes)</p>
@endif

<div style="margin-top:50px;">
    <table style="border:none; width:100%;">
        <tr>
            <td style="border:none; text-align:center; width:33%;"><div class="signature-line">@arfix(__('Employee'))</div></td>
            <td style="border:none; text-align:center; width:33%;"><div class="signature-line">@arfix(__('Accountant'))</div></td>
            <td style="border:none; text-align:center; width:33%;"><div class="signature-line">@arfix(__('Principal'))</div></td>
        </tr>
    </table>
</div>
@endsection
