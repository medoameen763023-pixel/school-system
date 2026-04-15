<!--
    صفحة تقديم طلب القبول والتسجيل للطلاب الجدد
    تحتوي على نموذج متعدد الخطوات لجمع بيانات الطالب وولي الأمر والمستندات.
-->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('طلب القبول والتسجيل') }} - {{ config('app.name', 'نظام إدارة المدرسة') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2dd4bf;
            --primary-light: #57f1db;
            --primary-dark: #14b8a6;
            --accent: #ffc640;
            --accent-light: #ffd97a;
            --green: #34d399;
            --amber: #fbbf24;
            --rose: #fb7185;
            --bg: #0a0f1e;
            --bg-card: rgba(15, 23, 42, 0.45);
            --border: rgba(255,255,255,0.1);
            --text: #dee1f7;
            --text-muted: #94a3b8;
            --text-dim: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            color: var(--text);
            background-image: linear-gradient(rgba(10, 15, 30, 0.85), rgba(10, 15, 30, 0.95)), url('{{ asset('assets/images/school_moody_building.png') }}');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(45,212,191,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(255,198,64,0.05) 0%, transparent 60%);
            z-index: 0;
            pointer-events: none;
        }

        /* === Navbar === */
        .adm-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 clamp(1rem, 4vw, 3rem);
            height: 68px;
            background: rgba(10,15,30,0.8);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .adm-nav .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text);
        }

        .adm-nav .logo-icon {
            width: 42px; height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--primary), #14b8a6);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 0 20px rgba(45,212,191,0.3);
        }

        .adm-nav .logo span {
            font-weight: 700;
            font-size: 1.05rem;
            background: linear-gradient(135deg, #fff 60%, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .adm-nav .btn-back {
            color: var(--text-muted);
            text-decoration: none;
            display: flex; align-items: center; gap: 8px;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 8px 18px;
            border-radius: 10px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .adm-nav .btn-back:hover {
            color: var(--primary-light);
            border-color: rgba(6,182,212,0.3);
            background: rgba(6,182,212,0.06);
        }

        /* === Layout === */
        .adm-wrapper {
            position: relative;
            z-index: 1;
            max-width: 960px;
            margin: 0 auto;
            padding: 2.5rem clamp(1rem, 4vw, 2rem) 4rem;
        }

        /* === Header === */
        .adm-header {
            text-align: center;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.6s ease;
        }

        .adm-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 18px;
            background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(139,92,246,0.06));
            border: 1px solid rgba(6,182,212,0.15);
            border-radius: 50px;
            font-size: 0.78rem;
            color: var(--primary-light);
            margin-bottom: 18px;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .adm-header-badge i { color: var(--amber); font-size: 0.7rem; }

        .adm-header h1 {
            font-size: clamp(1.6rem, 3.5vw, 2.4rem);
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #fff 30%, var(--primary-light) 80%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.02em;
        }

        .adm-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 520px;
            margin: 0 auto;
        }

        /* === Progress Steps === */
        .adm-progress {
            display: flex;
            justify-content: center;
            gap: 0;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.6s ease 0.1s both;
        }

        .adm-step {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .adm-step + .adm-step::before {
            content: '';
            width: 60px;
            height: 2px;
            background: var(--border);
            margin: 0 8px;
            border-radius: 2px;
            transition: background 0.5s ease;
        }

        .adm-step + .adm-step.active::before,
        .adm-step + .adm-step.done::before {
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .step-num {
            width: 40px; height: 40px;
            border-radius: 14px;
            background: rgba(255,255,255,0.04);
            border: 2px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--text-dim);
            transition: all 0.4s ease;
            position: relative;
        }

        .adm-step.active .step-num {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 0 24px rgba(6,182,212,0.35);
        }

        .adm-step.done .step-num {
            background: rgba(52,211,153,0.15);
            border-color: var(--green);
            color: var(--green);
        }

        .step-label {
            font-size: 0.82rem;
            color: var(--text-dim);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .adm-step.active .step-label { color: var(--text); font-weight: 600; }
        .adm-step.done .step-label { color: var(--green); }

        /* === Card === */
        .adm-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            animation: fadeInUp 0.6s ease 0.2s both;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }

        /* === Form Step Panel === */
        .form-step { display: none; }
        .form-step.active { display: block; animation: fadeIn 0.4s ease; }

        .step-header {
            padding: 28px 32px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .step-header-icon {
            width: 50px; height: 50px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .step-header-icon.student { background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(6,182,212,0.05)); color: var(--primary-light); }
        .step-header-icon.parent { background: linear-gradient(135deg, rgba(139,92,246,0.15), rgba(139,92,246,0.05)); color: var(--accent-light); }
        .step-header-icon.extra { background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(52,211,153,0.05)); color: var(--green); }

        .step-header-text h3 { font-size: 1.15rem; font-weight: 700; margin-bottom: 3px; }
        .step-header-text p { font-size: 0.82rem; color: var(--text-muted); margin: 0; }

        .step-body { padding: 28px 32px 32px; }

        /* === Form Controls === */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 6px;
        }

        .form-row.full { grid-template-columns: 1fr; }
        .form-row.thirds { grid-template-columns: 1fr 1fr 1fr; }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        .form-group label .req { color: var(--rose); margin-right: 2px; }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255,255,255,0.04);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: 0.92rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            background: rgba(255,255,255,0.06);
            box-shadow: 0 0 15px rgba(45,212,191,0.2);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder { color: var(--text-dim); }

        .form-group select option { background: #1e293b; color: var(--text); }

        .form-group textarea { resize: vertical; min-height: 80px; }

        .form-group .error-msg {
            color: var(--rose);
            font-size: 0.8rem;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-group .is-invalid { border-color: var(--rose) !important; }

        /* === Buttons === */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 32px 28px;
            border-top: 1px solid var(--border);
        }

        .btn-form {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 14px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-next {
            background: linear-gradient(135deg, var(--primary), #14b8a6);
            color: #003731;
            box-shadow: 0 4px 20px rgba(45,212,191,0.3);
            font-weight: 700;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(6,182,212,0.45);
        }

        .btn-prev {
            background: rgba(255,255,255,0.04);
            color: var(--text-muted);
            border: 1.5px solid var(--border);
        }

        .btn-prev:hover {
            color: var(--text);
            border-color: rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.08);
        }

        .btn-submit-final {
            background: linear-gradient(135deg, var(--green), #10b981);
            color: #fff;
            box-shadow: 0 4px 20px rgba(52,211,153,0.3);
            font-size: 1rem;
            padding: 13px 36px;
        }

        .btn-submit-final:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 36px rgba(52,211,153,0.45);
        }

        /* === Success Alert === */
        .adm-alert {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 24px;
            border-radius: 16px;
            margin-bottom: 24px;
            animation: fadeInUp 0.5s ease;
        }

        .adm-alert.success {
            background: linear-gradient(135deg, rgba(52,211,153,0.1), rgba(52,211,153,0.04));
            border: 1px solid rgba(52,211,153,0.2);
        }

        .adm-alert.success .alert-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: rgba(52,211,153,0.15);
            color: var(--green);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .adm-alert.success .alert-text { color: #a7f3d0; font-size: 0.92rem; font-weight: 500; }

        /* === Footer === */
        .adm-footer {
            text-align: center;
            padding: 24px;
            color: var(--text-dim);
            font-size: 0.8rem;
        }

        .adm-footer a { color: var(--primary-light); text-decoration: none; }

        /* === Animations === */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* === Responsive === */
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .form-row.thirds { grid-template-columns: 1fr; }
            .step-header { padding: 20px 20px 16px; }
            .step-body { padding: 20px; }
            .form-actions { padding: 16px 20px 24px; flex-wrap: wrap; gap: 12px; }
            .adm-step .step-label { display: none; }
            .adm-step + .adm-step::before { width: 30px; }
            .adm-nav .logo span { display: none; }
        }

        @media (max-width: 480px) {
            .adm-wrapper { padding: 1.5rem 0.75rem 3rem; }
            .form-actions { flex-direction: column-reverse; }
            .btn-form { width: 100%; justify-content: center; }
        }

        /* File Upload Styles */
        .file-upload-zone {
            border: 2px dashed rgba(148,163,184,0.2);
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(3,7,18,0.3);
            position: relative;
        }
        .file-upload-zone:hover {
            border-color: var(--primary);
            background: rgba(6,182,212,0.04);
        }
        .file-upload-zone.has-file {
            border-color: var(--green);
            background: rgba(52,211,153,0.04);
        }
        .file-upload-zone input[type=file] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer;
        }
        .file-upload-zone .upload-icon {
            font-size: 2rem; color: var(--text-dim); margin-bottom: 8px;
        }
        .file-upload-zone .upload-text {
            font-size: 0.85rem; color: var(--text-muted);
        }
        .file-upload-zone .upload-hint {
            font-size: 0.75rem; color: var(--text-dim); margin-top: 4px;
        }
        .file-preview {
            margin-top: 10px; display: none;
        }
        .file-preview img {
            max-width: 120px; max-height: 120px; border-radius: 10px;
            border: 2px solid var(--green); object-fit: cover;
        }
        .file-preview .file-name {
            font-size: 0.8rem; color: var(--green); margin-top: 5px;
        }
        .bank-info-box {
            background: linear-gradient(135deg, rgba(6,182,212,0.08), rgba(139,92,246,0.04));
            border: 1px solid rgba(6,182,212,0.15);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .bank-info-box h4 {
            color: var(--primary-light); font-size: 1rem; margin-bottom: 12px;
        }
        .bank-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04);
            font-size: 0.88rem;
        }
        .bank-row:last-child { border-bottom: none; }
        .bank-row .label { color: var(--text-muted); }
        .bank-row .value { color: var(--text); font-weight: 600; direction: ltr; }
        .bank-row .copy-btn {
            background: rgba(6,182,212,0.15); border: none; color: var(--primary-light);
            padding: 4px 10px; border-radius: 8px; cursor: pointer; font-size: 0.75rem;
            margin-right: 8px; transition: all 0.2s;
        }
        .bank-row .copy-btn:hover { background: rgba(6,182,212,0.3); }
        .step-header-icon.docs { background: linear-gradient(135deg, rgba(251,191,36,0.15), rgba(251,191,36,0.05)); color: var(--amber); }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="adm-nav">
    <a href="{{ url('/') }}" class="logo">
        <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <span>{{ config('app.name', 'نظام إدارة المدرسة') }}</span>
    </a>
    <a href="{{ url('/') }}" class="btn-back">
        <i class="fas fa-arrow-right"></i> العودة للرئيسية
    </a>
</nav>

<div class="adm-wrapper">

    <!-- Header -->
    <div class="adm-header">
        <div class="adm-header-badge"><i class="fas fa-star"></i> التسجيل متاح الآن للعام الدراسي الجديد</div>
        <h1><i class="fas fa-file-signature" style="margin-left: 10px; font-size: 0.8em; opacity: 0.6;"></i>طلب القبول والتسجيل</h1>
        <p>قم بتعبئة النموذج أدناه بدقة لتقديم طلب القبول في مدرستنا. سيتم مراجعة طلبك والرد عليك في أقرب وقت.</p>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="adm-alert success">
            <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
            <div class="alert-text">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="adm-alert" style="background: linear-gradient(135deg, rgba(244,63,94,0.1), rgba(244,63,94,0.04)); border: 1px solid rgba(244,63,94,0.2);">
            <div class="alert-icon" style="background: rgba(244,63,94,0.15); color: var(--rose);"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="alert-text" style="color: #fecdd3; font-size: 0.92rem; font-weight: 500;">
                <strong style="display:block; margin-bottom: 5px;">{{ __('يوجد بعض الأخطاء في النموذج:') }}</strong>
                <ul style="padding-right: 20px; margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Progress Steps -->
    <div class="adm-progress">
        <div class="adm-step active" data-step="1">
            <div class="step-num">1</div>
            <div class="step-label">بيانات الطالب</div>
        </div>
        <div class="adm-step" data-step="2">
            <div class="step-num">2</div>
            <div class="step-label">بيانات ولي الأمر</div>
        </div>
        <div class="adm-step" data-step="3">
            <div class="step-num">3</div>
            <div class="step-label">معلومات إضافية</div>
        </div>
        <div class="adm-step" data-step="4">
            <div class="step-num">4</div>
            <div class="step-label">المستندات والدفع</div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="adm-card">
        <form action="{{ route('front.admission.store') }}" method="POST" id="admissionForm" enctype="multipart/form-data" novalidate>
            @csrf

            <!-- Step 1: Student Info -->
            <div class="form-step active" id="step1">
                <div class="step-header">
                    <div class="step-header-icon student"><i class="fas fa-child"></i></div>
                    <div class="step-header-text">
                        <h3>بيانات الطالب</h3>
                        <p>أدخل المعلومات الأساسية للطالب المراد تسجيله</p>
                    </div>
                </div>
                <div class="step-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label><span class="req">*</span> الاسم الأول</label>
                            <input type="text" name="student_first_name" value="{{ old('student_first_name') }}" placeholder="أدخل الاسم الأول" class="@error('student_first_name') is-invalid @enderror" required>
                            @error('student_first_name')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label><span class="req">*</span> اللقب (اسم العائلة)</label>
                            <input type="text" name="student_last_name" value="{{ old('student_last_name') }}" placeholder="أدخل اللقب" class="@error('student_last_name') is-invalid @enderror" required>
                            @error('student_last_name')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-row thirds">
                        <div class="form-group">
                            <label><span class="req">*</span> المرحلة الدراسية</label>
                            <select name="grade_level" class="@error('grade_level') is-invalid @enderror" required>
                                <option value="">-- اختر الصف --</option>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ old('grade_level') == $i ? 'selected' : '' }}>الصف {{ $i }}</option>
                                @endfor
                            </select>
                            @error('grade_level')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label><span class="req">*</span> تاريخ الميلاد</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="@error('date_of_birth') is-invalid @enderror" required>
                            @error('date_of_birth')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label><span class="req">*</span> الجنس</label>
                            <select name="gender" class="@error('gender') is-invalid @enderror" required>
                                <option value="">-- اختر --</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                            </select>
                            @error('gender')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="{{ url('/') }}" class="btn-form btn-prev"><i class="fas fa-times"></i> إلغاء</a>
                    <button type="button" class="btn-form btn-next" onclick="goToStep(2)">التالي <i class="fas fa-arrow-left"></i></button>
                </div>
            </div>

            <!-- Step 2: Parent Info -->
            <div class="form-step" id="step2">
                <div class="step-header">
                    <div class="step-header-icon parent"><i class="fas fa-user-tie"></i></div>
                    <div class="step-header-text">
                        <h3>بيانات ولي الأمر</h3>
                        <p>أدخل معلومات التواصل الخاصة بولي أمر الطالب</p>
                    </div>
                </div>
                <div class="step-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label><span class="req">*</span> اسم ولي الأمر الأول</label>
                            <input type="text" name="parent_first_name" value="{{ old('parent_first_name') }}" placeholder="الاسم الأول لولي الأمر" class="@error('parent_first_name') is-invalid @enderror" required>
                            @error('parent_first_name')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label><span class="req">*</span> لقب ولي الأمر</label>
                            <input type="text" name="parent_last_name" value="{{ old('parent_last_name') }}" placeholder="اللقب" class="@error('parent_last_name') is-invalid @enderror" required>
                            @error('parent_last_name')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><span class="req">*</span> رقم الهاتف</label>
                            <input type="tel" name="parent_phone" value="{{ old('parent_phone') }}" placeholder="مثال: 777123456" class="@error('parent_phone') is-invalid @enderror" required>
                            @error('parent_phone')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label><span class="req">*</span> البريد الإلكتروني</label>
                            <input type="email" name="parent_email" value="{{ old('parent_email') }}" placeholder="example@email.com" dir="ltr" class="@error('parent_email') is-invalid @enderror" required>
                            @error('parent_email')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-row full">
                        <div class="form-group">
                            <label><span class="req">*</span> العنوان السكني</label>
                            <textarea name="address" rows="2" placeholder="المدينة، الحي، الشارع..." class="@error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                            @error('address')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-form btn-prev" onclick="goToStep(1)"><i class="fas fa-arrow-right"></i> السابق</button>
                    <button type="button" class="btn-form btn-next" onclick="goToStep(3)">التالي <i class="fas fa-arrow-left"></i></button>
                </div>
            </div>

            <!-- Step 3: Additional Info -->
            <div class="form-step" id="step3">
                <div class="step-header">
                    <div class="step-header-icon extra"><i class="fas fa-info-circle"></i></div>
                    <div class="step-header-text">
                        <h3>معلومات إضافية</h3>
                        <p>معلومات اختيارية تساعدنا في تقديم أفضل خدمة لطالبكم</p>
                    </div>
                </div>
                <div class="step-body">
                    <div class="form-row full">
                        <div class="form-group">
                            <label>المدرسة السابقة <span style="color: var(--text-dim); font-weight: 400;">(إن وجدت)</span></label>
                            <input type="text" name="previous_school" value="{{ old('previous_school') }}" placeholder="اسم المدرسة السابقة" class="@error('previous_school') is-invalid @enderror">
                            @error('previous_school')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-row full">
                        <div class="form-group">
                            <label>الحالة الصحية / الحساسية <span style="color: var(--text-dim); font-weight: 400;">(اختياري)</span></label>
                            <textarea name="medical_history" rows="3" placeholder="اذكر أي حالات صحية أو حساسية يجب أن نكون على علم بها..." class="@error('medical_history') is-invalid @enderror">{{ old('medical_history') }}</textarea>
                            @error('medical_history')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-form btn-prev" onclick="goToStep(2)"><i class="fas fa-arrow-right"></i> السابق</button>
                    <button type="button" class="btn-form btn-next" onclick="goToStep(4)">التالي <i class="fas fa-arrow-left"></i></button>
                </div>
            </div>

            <!-- Step 4: Documents & Payment -->
            <div class="form-step" id="step4">
                <div class="step-header">
                    <div class="step-header-icon docs"><i class="fas fa-folder-open"></i></div>
                    <div class="step-header-text">
                        <h3>المستندات ودفع الرسوم</h3>
                        <p>ارفق صورة الطالب وشهادة الميلاد وأرسل إيصال دفع رسوم التسجيل</p>
                    </div>
                </div>
                <div class="step-body">
                    <div class="form-row">
                        <!-- Student Photo -->
                        <div class="form-group">
                            <label><i class="fas fa-camera" style="margin-left:5px; color:var(--primary-light);"></i> صورة الطالب</label>
                            <div class="file-upload-zone" id="photoZone">
                                <input type="file" name="student_photo" accept="image/jpeg,image/png" onchange="previewFile(this, 'photoPreview', 'photoZone')">
                                <div class="upload-icon"><i class="fas fa-user-circle"></i></div>
                                <div class="upload-text">اضغط لرفع صورة الطالب</div>
                                <div class="upload-hint">JPG أو PNG — حد أقصى 2MB</div>
                                <div class="file-preview" id="photoPreview"><img src="" alt="preview"><div class="file-name"></div></div>
                            </div>
                            @error('student_photo')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <!-- Birth Certificate -->
                        <div class="form-group">
                            <label><i class="fas fa-file-medical" style="margin-left:5px; color:var(--green);"></i> شهادة الميلاد</label>
                            <div class="file-upload-zone" id="certZone">
                                <input type="file" name="birth_certificate" accept="image/jpeg,image/png,application/pdf" onchange="previewFile(this, 'certPreview', 'certZone')">
                                <div class="upload-icon"><i class="fas fa-file-image"></i></div>
                                <div class="upload-text">اضغط لرفع شهادة الميلاد</div>
                                <div class="upload-hint">JPG أو PNG أو PDF — حد أقصى 3MB</div>
                                <div class="file-preview" id="certPreview"><img src="" alt="preview"><div class="file-name"></div></div>
                            </div>
                            @error('birth_certificate')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Payment Section -->
                    <div style="margin-top: 10px;">
                        <h4 style="color: var(--amber); margin-bottom: 14px;"><i class="fas fa-money-bill-wave" style="margin-left: 8px;"></i> دفع رسوم التسجيل</h4>
                        <div class="bank-info-box">
                            <h4><i class="fas fa-university" style="margin-left: 8px;"></i> بيانات التحويل — {{ $bankName ?? 'بنك الكريمي' }}</h4>
                            <div class="bank-row">
                                <span class="label">اسم البنك</span>
                                <span class="value">{{ $bankName ?? 'بنك الكريمي الإسلامي' }}</span>
                            </div>
                            <div class="bank-row">
                                <span class="label">رقم الحساب</span>
                                <span>
                                    <button type="button" class="copy-btn" onclick="copyText('{{ $bankAccount ?? '' }}')"><i class="fas fa-copy"></i> نسخ</button>
                                    <span class="value">{{ $bankAccount ?? '—' }}</span>
                                </span>
                            </div>
                            <div class="bank-row">
                                <span class="label">اسم صاحب الحساب</span>
                                <span class="value">{{ $bankAccountName ?? '—' }}</span>
                            </div>
                            @if($bankPhone ?? false)
                            <div class="bank-row">
                                <span class="label">للتواصل</span>
                                <span class="value">{{ $bankPhone }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-receipt" style="margin-left:5px; color:var(--amber);"></i> إيصال التحويل</label>
                                <div class="file-upload-zone" id="receiptZone">
                                    <input type="file" name="payment_receipt" accept="image/jpeg,image/png" onchange="previewFile(this, 'receiptPreview', 'receiptZone')">
                                    <div class="upload-icon"><i class="fas fa-receipt"></i></div>
                                    <div class="upload-text">ارفق صورة إيصال التحويل</div>
                                    <div class="upload-hint">JPG أو PNG — حد أقصى 3MB</div>
                                    <div class="file-preview" id="receiptPreview"><img src="" alt="preview"><div class="file-name"></div></div>
                                </div>
                                @error('payment_receipt')<div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label>رقم العملية / المرجع <span style="color: var(--text-dim); font-weight: 400;">(اختياري)</span></label>
                                <input type="text" name="payment_reference" value="{{ old('payment_reference') }}" placeholder="رقم عملية التحويل" dir="ltr">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-form btn-prev" onclick="goToStep(3)"><i class="fas fa-arrow-right"></i> السابق</button>
                    <button type="submit" class="btn-form btn-submit-final"><i class="fas fa-paper-plane"></i> تقديم الطلب</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <div class="adm-footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'نظام إدارة المدرسة') }} — جميع الحقوق محفوظة</p>
        <p style="margin-top: 6px;">طور بواسطة <a href="https://www.facebook.com/share/1EaczVNMj8/" target="_blank" style="font-weight: 700; color: var(--primary-light);">محمد أمين الجراش</a> <a href="https://www.facebook.com/share/1EaczVNMj8/" target="_blank" style="color: #1877f2; margin-inline-start: 6px;"><i class="fab fa-facebook"></i></a> <a href="tel:+967736023588" style="color: var(--text-dim); margin-inline-start: 4px;"><i class="fas fa-phone" style="font-size: 0.7rem;"></i></a></p>
    </div>
</div>

<script>
var currentStep = 1;

function validateCurrentStep(stepNum) {
    var stepEl = document.getElementById('step' + stepNum);
    if (!stepEl) return true;
    var requiredFields = stepEl.querySelectorAll('[required]');
    var valid = true;
    requiredFields.forEach(function(field) {
        // Remove old error highlights
        field.classList.remove('is-invalid');
        if (!field.value || field.value.trim() === '') {
            field.classList.add('is-invalid');
            valid = false;
        }
        // For select fields, also check value is not empty
        if (field.tagName === 'SELECT' && field.value === '') {
            field.classList.add('is-invalid');
            valid = false;
        }
        // For email fields, check basic validity
        if (field.type === 'email' && field.value && !field.value.includes('@')) {
            field.classList.add('is-invalid');
            valid = false;
        }
    });
    return valid;
}

function goToStep(step) {
    // Validate current step when going forward
    if (step > currentStep) {
        if (!validateCurrentStep(currentStep)) {
            // Shake effect for feedback
            var currentStepEl = document.getElementById('step' + currentStep);
            currentStepEl.style.animation = 'none';
            currentStepEl.offsetHeight; // trigger reflow
            currentStepEl.style.animation = 'shake 0.4s ease';
            return;
        }
    }

    currentStep = step;

    // Hide all steps
    document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.adm-step').forEach(el => {
        el.classList.remove('active');
        el.classList.remove('done');
    });

    // Show target step
    document.getElementById('step' + step).classList.add('active');

    // Update progress
    document.querySelectorAll('.adm-step').forEach(el => {
        const s = parseInt(el.getAttribute('data-step'));
        if (s < step) el.classList.add('done');
        if (s === step) el.classList.add('active');
    });

    // Scroll to top of card
    document.querySelector('.adm-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Handle form submission - validate all steps
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('admissionForm');
    form.addEventListener('submit', function(e) {
        // Validate all steps
        for (var i = 1; i <= 4; i++) {
            if (!validateCurrentStep(i)) {
                e.preventDefault();
                goToStep(i);
                return false;
            }
        }
        // If all valid, allow submission
        return true;
    });
});

// If there are validation errors, go to the step that has them
document.addEventListener('DOMContentLoaded', function() {
    const errors = document.querySelectorAll('.is-invalid');
    if (errors.length > 0) {
        const firstError = errors[0];
        const step = firstError.closest('.form-step');
        if (step) {
            const stepNum = parseInt(step.id.replace('step', ''));
            goToStep(stepNum);
        }
    }
});

// File preview
function previewFile(input, previewId, zoneId) {
    var preview = document.getElementById(previewId);
    var zone = document.getElementById(zoneId);
    if (input.files && input.files[0]) {
        var file = input.files[0];
        zone.classList.add('has-file');
        preview.style.display = 'block';
        preview.querySelector('.file-name').textContent = file.name;
        if (file.type.startsWith('image/')) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.querySelector('img').src = e.target.result;
                preview.querySelector('img').style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.querySelector('img').style.display = 'none';
        }
    }
}

function copyText(text) {
    navigator.clipboard.writeText(text).then(function() {
        var btn = event.target.closest('.copy-btn');
        btn.innerHTML = '<i class="fas fa-check"></i> تم';
        setTimeout(function() { btn.innerHTML = '<i class="fas fa-copy"></i> نسخ'; }, 1500);
    });
}
</script>
</body>
</html>
