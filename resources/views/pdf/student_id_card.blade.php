{{-- قالب كود تصميم وثيقة طباعة بطاقة الطالب (Student ID Card PDF) --}}
@extends('pdf.layout')

@section('pdf-styles')
<style>
    .id-card {
        border: 3px solid #1a5276;
        border-radius: 12px;
        padding: 0;
        width: 325px;
        margin: 20px auto;
        overflow: hidden;
        font-family: 'amiri', sans-serif;
    }
    .id-card-header {
        background: linear-gradient(135deg, #1a5276, #2980b9);
        color: white;
        padding: 12px 15px;
        text-align: center;
    }
    .id-card-header h3 {
        margin: 0; font-size: 16px;
    }
    .id-card-header p {
        margin: 3px 0 0; font-size: 10px; opacity: 0.85;
    }
    .id-card-body {
        padding: 15px;
        display: flex;
        gap: 12px;
    }
    .id-card-photo {
        width: 90px; height: 110px;
        border: 2px solid #1a5276;
        border-radius: 6px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-size: 11px;
        flex-shrink: 0;
    }
    .id-card-info {
        flex: 1;
    }
    .id-card-name {
        font-size: 15px;
        color: #1a5276;
        font-weight: bold;
        margin-bottom: 8px;
        border-bottom: 1px solid #eee;
        padding-bottom: 5px;
    }
    .id-card-row {
        display: flex;
        justify-content: space-between;
        margin: 4px 0;
        font-size: 10px;
    }
    .id-card-row .label {
        font-weight: bold;
        color: #555;
    }
    .id-card-row .value {
        color: #333;
    }
    .id-card-footer {
        background: #f8f9fa;
        border-top: 2px solid #1a5276;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .id-card-qr {
        text-align: center;
    }
    .id-card-status {
        font-size: 9px;
        text-align: left;
    }
    .status-badge {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 9px;
        font-weight: bold;
        color: white;
    }
    .badge-green { background: #27ae60; }
    .badge-red { background: #e74c3c; }
    .badge-gray { background: #95a5a6; }
    .id-card-validity {
        text-align: center;
        padding: 6px;
        font-size: 8px;
        color: #999;
        border-top: 1px dashed #ccc;
    }
</style>
@endsection

@section('pdf-content')
<div class="id-card">
    {{-- الترويسة --}}
    <div class="id-card-header">
        <h3>@arfix('بطاقة طالب')</h3>
        <p>Student ID Card - {{ $academic_year }}</p>
    </div>

    {{-- المحتوى --}}
    <div class="id-card-body">
        <div class="id-card-photo">
            @arfix('صورة الطالب')
        </div>
        <div class="id-card-info">
            <div class="id-card-name">@arfix($student->user->name ?? $student->full_name_ar)</div>

            <div class="id-card-row">
                <span class="label">@arfix('الرقم الدراسي'):</span>
                <span class="value"><strong>{{ $student->student_id }}</strong></span>
            </div>
            <div class="id-card-row">
                <span class="label">@arfix('الصف'):</span>
                <span class="value">@arfix($student->schoolClass->name_ar ?? '-')</span>
            </div>
            <div class="id-card-row">
                <span class="label">@arfix('الشعبة'):</span>
                <span class="value">@arfix($student->section->name ?? '-')</span>
            </div>
            <div class="id-card-row">
                <span class="label">@arfix('العام الدراسي'):</span>
                <span class="value">{{ $academic_year }}</span>
            </div>
            @if($student->date_of_birth)
            <div class="id-card-row">
                <span class="label">@arfix('تاريخ الميلاد'):</span>
                <span class="value">{{ $student->date_of_birth }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- التذييل مع رمز الاستجابة السريعة والحالة --}}
    <div class="id-card-footer">
        <div class="id-card-qr">
            @php
                try {
                    $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                        ->size(80)
                        ->margin(1)
                        ->generate($qrData);
                } catch (\Exception $e) {
                    $qrSvg = null;
                }
            @endphp
            @if($qrSvg)
                {!! $qrSvg !!}
            @else
                <div style="width:80px;height:80px;border:1px solid #ccc;display:flex;align-items:center;justify-content:center;font-size:9px;color:#999;">QR</div>
            @endif
        </div>
        <div class="id-card-status">
            <div style="margin-bottom:4px;">
                <span class="label">@arfix('الباص'):</span>
                <span class="status-badge {{ $hasTransport ? 'badge-green' : 'badge-gray' }}">
                    @arfix($hasTransport ? 'مشترك' : 'غير مشترك')
                </span>
            </div>
            <div>
                <span class="label">@arfix('الرسوم'):</span>
                <span class="status-badge {{ $feesPaid ? 'badge-green' : 'badge-red' }}">
                    @arfix($feesPaid ? 'مسدد' : 'غير مكتمل')
                </span>
            </div>
        </div>
    </div>

    {{-- الصلاحية --}}
    <div class="id-card-validity">
        @arfix('هذه البطاقة صالحة للعام الدراسي الحالي فقط') | {{ now()->format('Y-m-d') }}
    </div>
</div>
@endsection
