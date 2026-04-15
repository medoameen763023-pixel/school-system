<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>{{ __('سند صرف') }} #{{ $expense->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 30px;
            position: relative;
        }
        .header img {
            max-height: 80px;
            position: absolute;
            right: 0;
            top: 0;
        }
        .school-info {
            text-align: center;
        }
        .school-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .contact-info {
            font-size: 14px;
            color: #7f8c8d;
        }
        .document-title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #2980b9;
            margin: 30px 0;
            text-decoration: underline;
        }
        .voucher-meta {
            width: 100%;
            margin-bottom: 30px;
        }
        .voucher-meta td {
            padding: 5px;
            font-size: 16px;
        }
        .meta-label {
            font-weight: bold;
            width: 120px;
        }
        .meta-value {
            border-bottom: 1px dotted #ccc;
        }
        .voucher-body {
            line-height: 2.5;
            font-size: 18px;
            margin-bottom: 50px;
        }
        .fill-blank {
            display: inline-block;
            border-bottom: 1px solid #333;
            min-width: 200px;
            text-align: center;
            font-weight: bold;
            padding: 0 10px;
        }
        .amount-box {
            display: inline-block;
            border: 2px solid #2980b9;
            padding: 10px 20px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .signatures {
            width: 100%;
            margin-top: 50px;
            text-align: center;
        }
        .signatures td {
            width: 33%;
            padding: 20px 0;
        }
        .sig-line {
            border-top: 1px solid #333;
            width: 80%;
            margin: 40px auto 10px auto;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
<!--
    صفحة طباعة سند الصرف (Print Expense Voucher)
    تعرض تفاصيل سند الصرف (رقم السند، التاريخ، المبلغ، المستفيد، الوصف) في قالب مخصص للطباعة.
    تتضمن ترويسة بشعار المدرسة ومعلومات التواصل، ومساحات لتواقيع المستلم والمحاسب والمدير.
-->
    <div class="header">
        @if($logo)
            <img src="{{ asset('storage/' . $logo) }}" alt="Logo">
        @endif
        <div class="school-info">
            <div class="school-name">{{ $schoolName }}</div>
            <div class="contact-info">
                @if($schoolPhone) {{ __('هاتف') }}: {{ $schoolPhone }} <br> @endif
                @if($schoolEmail) {{ __('البريد') }}: {{ $schoolEmail }} @endif
            </div>
        </div>
    </div>

    <div class="document-title">
        {{ __('سند صرف') }} (Payment Voucher)
    </div>

    <div class="amount-box">
        {{ __('المبلغ') }}: {{ number_format($expense->amount, 2) }}
    </div>

    <table class="voucher-meta">
        <tr>
            <td class="meta-label">{{ __('رقم السند') }}:</td>
            <td class="meta-value">#{{ str_pad($expense->id, 5, '0', STR_PAD_LEFT) }}</td>
            <td class="meta-label">{{ __('التاريخ') }}:</td>
            <td class="meta-value">{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}</td>
        </tr>
    </table>

    <div class="voucher-body">
        <p>
            <strong>{{ __('اصرفوا للمكرم / السادة') }}:</strong>
            <span class="fill-blank" style="width: 60%;">{{ $expense->title }}</span>
        </p>
        <p>
            <strong>{{ __('مبلغ وقدره') }}:</strong>
            <span class="fill-blank" style="width: 60%;">{{ number_format($expense->amount, 2) }}</span>
        </p>
        <p>
            <strong>{{ __('وذلك عن') }}:</strong>
            <span class="fill-blank" style="width: 60%;">
                {{ $expense->category->name_ar ?? '' }} 
                @if($expense->description)
                - {{ $expense->description }}
                @endif
            </span>
        </p>
    </div>

    <table class="signatures">
        <tr>
            <td>
                <div><strong>{{ __('المستلم') }}</strong></div>
                <div class="sig-line"></div>
            </td>
            <td>
                <div><strong>{{ __('المحاسب') }}</strong></div>
                <div class="sig-line"></div>
                <div>{{ $expense->recordedBy->name ?? '' }}</div>
            </td>
            <td>
                <div><strong>{{ __('المدير / الاعتماد') }}</strong></div>
                <div class="sig-line"></div>
            </td>
        </tr>
    </table>

    <div class="footer">
        {{ __('تم إصدار هذا السند من النظام المالي الإلكتروني.') }}<br>
        {{ __('تاريخ الطباعة') }}: {{ now()->format('Y-m-d H:i') }}
    </div>

    <script>
        window.onload = function() {
            window.print();
            // Close after printing if opened directly
            window.onafterprint = function() {
                if (window.self === window.top) {
                    window.close();
                }
            };
        }
    </script>
</body>
</html>
