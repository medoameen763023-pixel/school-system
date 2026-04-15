<!--
    قالب التصميم الأساسي لملفات PDF للطباعة (الترويسة والتذييل)
-->
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <style>
        * { font-family: 'amiri', sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @page { size: auto; margin: 0mm; } /* Hides browser URL and Date headers */
        body { direction: rtl; padding: 15mm; color: #333; font-size: 12px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .header { text-align: center; border-bottom: 3px double #1a5276; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #1a5276; margin: 0; font-size: 22px; }
        .header h3 { color: #555; margin: 5px 0; font-size: 14px; }
        .header p { margin: 2px 0; color: #777; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; page-break-inside: avoid; }
        table th, table td { border: 1px solid #ccc; padding: 8px; text-align: right; }
        table th { background: #1a5276; color: white; font-weight: bold; }
        table tr:nth-child(even) { background: #f8f9fa; }
        .data-table { width: 100%; border-collapse: collapse; margin: 15px 0; page-break-inside: avoid; }
        .data-table th, .data-table td { border: 1px solid #ccc; padding: 8px; text-align: right; }
        .data-table th { background: #1a5276; color: white; font-weight: bold; }
        .data-table tr:nth-child(even) { background: #f8f9fa; }
        .info-row { display: flex; justify-content: space-between; margin: 5px 0; }
        .info-label { font-weight: bold; color: #555; display: inline-block; width: 120px; }
        .tafqeet { background: #fef9e7; border: 1px solid #f9e79f; padding: 8px; margin: 10px 0; border-radius: 4px; font-weight: bold; text-align: center; }
        .footer { text-align: center; margin-top: 30px; border-top: 1px solid #ccc; padding-top: 10px; color: #777; font-size: 10px; }
        .signature-area { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature-box { text-align: center; width: 30%; }
        .signature-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 5px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 3px; color: white; font-size: 11px; }
        .badge-success { background: #27ae60; }
        .badge-warning { background: #f39c12; }
        .badge-danger { background: #e74c3c; }
        .amount-box { background: #eaf2f8; border: 2px solid #1a5276; padding: 12px; text-align: center; border-radius: 5px; margin: 15px 0; }
        .amount-box .big { font-size: 24px; color: #1a5276; font-weight: bold; }
        @yield('pdf-styles')
    </style>
</head>
<body>
    <div class="header">
        <h1>@arfix($schoolName ?? 'المدرسة')</h1>
        <h3>@arfix($schoolSubtitle ?? '')</h3>
        <p>@arfix($schoolAddress ?? '') | {{ $schoolPhone ?? '' }}</p>
    </div>

    @yield('pdf-content')

    <div class="footer">
        <p>@arfix(__('Printed on')): {{ now()->format('Y-m-d H:i') }} | @arfix(__('System Generated'))</p>
    <script>
        window.onload = function() {
            window.print();
            // Optional: Close window if opened in a new tab
            window.onafterprint = function() {
                if (window.self === window.top) {
                    window.close();
                }
            };
        }
    </script>
</body>
</html>
