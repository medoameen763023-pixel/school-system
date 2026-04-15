{{-- صفحة الإرسال الجماعي (Bulk Send) --}}
{{-- متاحة للمدير فقط لإرسال رسائل لكل أولياء أمور صف/شعبة أو فئة كاملة --}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-users"></i> {{ __('إرسال جماعي') }}
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0;"><i class="fas fa-bullhorn"></i> {{ __('إرسال رسالة جماعية') }}</h3>
        <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-sm" style="border-radius: 20px;">
            <i class="fas fa-arrow-right"></i> {{ __('العودة للرسائل') }}
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('messages.bulk.send') }}" method="POST" id="bulkForm">
            @csrf

            {{-- ═══ اختيار نوع الاستهداف ═══ --}}
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="font-weight: 600; font-size: 1.05rem;">
                    <i class="fas fa-crosshairs"></i> {{ __('الفئة المستهدفة') }} *
                </label>
                <select name="target_type" id="target_type" class="form-control" required onchange="toggleTargetFields()">
                    <option value="">{{ __('اختر نوع الاستهداف') }}</option>
                    <option value="class">{{ __('أولياء أمور صف دراسي') }}</option>
                    <option value="section">{{ __('أولياء أمور شعبة محددة') }}</option>
                    <option value="role">{{ __('فئة كاملة (معلمين / طلاب / أولياء أمور)') }}</option>
                </select>
            </div>

            {{-- ═══ حقول اختيار الصف والشعبة ═══ --}}
            <div id="class-fields" style="display: none; margin-bottom: 15px;">
                <div class="form-group" style="margin-bottom: 10px;">
                    <label><i class="fas fa-school"></i> {{ __('الصف الدراسي') }}</label>
                    <select name="class_id" id="class_id" class="form-control" onchange="loadSections()">
                        <option value="">{{ __('اختر الصف') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" data-sections="{{ $class->sections->toJson() }}">
                                {{ $class->name_ar ?? $class->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="section-fields" style="display: none; margin-bottom: 15px;">
                <div class="form-group">
                    <label><i class="fas fa-layer-group"></i> {{ __('الشعبة') }}</label>
                    <select name="section_id" id="section_id" class="form-control">
                        <option value="">{{ __('جميع شُعب الصف') }}</option>
                    </select>
                </div>
            </div>

            {{-- ═══ حقل اختيار الفئة ═══ --}}
            <div id="role-fields" style="display: none; margin-bottom: 15px;">
                <div class="form-group">
                    <label><i class="fas fa-user-tag"></i> {{ __('الفئة') }}</label>
                    <select name="target_role" class="form-control">
                        <option value="parent">{{ __('أولياء الأمور') }}</option>
                        <option value="teacher">{{ __('المعلمين') }}</option>
                        <option value="student">{{ __('الطلاب') }}</option>
                        <option value="all">{{ __('الجميع') }}</option>
                    </select>
                </div>
            </div>

            {{-- ═══ قنوات الإرسال ═══ --}}
            <div style="margin-bottom: 20px; padding: 15px; background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-radius: 12px; border: 1px solid #bbf7d0;">
                <label style="font-weight: 600; margin-bottom: 12px; display: block; font-size: 1.05rem;">
                    <i class="fas fa-share-alt"></i> {{ __('قنوات الإرسال') }} *
                </label>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    {{-- رسالة داخلية --}}
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 8px 16px; background: white; border-radius: 10px; border: 1px solid #d1d5db;">
                        <input type="checkbox" name="send_internal" value="1" checked>
                        <i class="fas fa-envelope" style="color: #6366f1;"></i>
                        {{ __('رسالة داخلية') }}
                    </label>
                    {{-- واتساب --}}
                    @if($whatsappEnabled ?? false)
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 8px 16px; background: white; border-radius: 10px; border: 1px solid #d1d5db;">
                        <input type="checkbox" name="send_whatsapp" value="1">
                        <i class="fab fa-whatsapp" style="color: #25d366; font-size: 1.2rem;"></i>
                        {{ __('واتساب') }}
                    </label>
                    @endif
                    {{-- رسائل قصيرة --}}
                    @if($smsEnabled ?? false)
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 8px 16px; background: white; border-radius: 10px; border: 1px solid #d1d5db;">
                        <input type="checkbox" name="send_sms" value="1">
                        <i class="fas fa-sms" style="color: #3b82f6; font-size: 1.2rem;"></i>
                        {{ __('رسالة نصية SMS') }}
                    </label>
                    @endif
                </div>
            </div>

            {{-- ═══ الموضوع ═══ --}}
            <div class="form-group" style="margin-bottom: 15px;">
                <label><i class="fas fa-heading"></i> {{ __('Subject') }} *</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required maxlength="255">
            </div>

            {{-- ═══ نص الرسالة ═══ --}}
            <div class="form-group" style="margin-bottom: 15px;">
                <label><i class="fas fa-align-right"></i> {{ __('Message') }} *</label>
                <textarea name="message" class="form-control" rows="6" required style="resize: vertical;">{{ old('message') }}</textarea>
            </div>

            {{-- ═══ تنبيه ═══ --}}
            <div style="background: #fefce8; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 16px; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-exclamation-triangle" style="color: #f59e0b; font-size: 1.2rem;"></i>
                <span style="color: #92400e; font-size: 0.9rem;">
                    {{ __('سيتم إرسال الرسالة لجميع المستخدمين في الفئة المحددة. تأكد من صحة المحتوى قبل الإرسال.') }}
                </span>
            </div>

            {{-- ═══ عرض الأخطاء ═══ --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin:0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ═══ أزرار ═══ --}}
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary" style="border-radius: 20px; padding: 10px 30px;">
                    <i class="fas fa-paper-plane"></i> {{ __('إرسال للجميع') }}
                </button>
                <a href="{{ route('messages.index') }}" class="btn btn-secondary" style="border-radius: 20px; padding: 10px 30px;">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ═══ سكريبت التحكم بالحقول الديناميكية ═══ --}}
<script>
    /**
     * إظهار/إخفاء حقول الاستهداف بناءً على نوع الاستهداف المختار
     */
    function toggleTargetFields() {
        const targetType = document.getElementById('target_type').value;
        const classFields = document.getElementById('class-fields');
        const sectionFields = document.getElementById('section-fields');
        const roleFields = document.getElementById('role-fields');

        // إخفاء الكل أولاً
        classFields.style.display = 'none';
        sectionFields.style.display = 'none';
        roleFields.style.display = 'none';

        if (targetType === 'class') {
            // أولياء أمور صف: إظهار حقل الصف فقط
            classFields.style.display = 'block';
        } else if (targetType === 'section') {
            // أولياء أمور شعبة: إظهار حقلي الصف والشعبة
            classFields.style.display = 'block';
            sectionFields.style.display = 'block';
        } else if (targetType === 'role') {
            // فئة كاملة: إظهار حقل اختيار الفئة
            roleFields.style.display = 'block';
        }
    }

    /**
     * تحميل شعب الصف المختار ديناميكياً من بيانات data-sections
     */
    function loadSections() {
        const classSelect = document.getElementById('class_id');
        const sectionSelect = document.getElementById('section_id');
        const selected = classSelect.options[classSelect.selectedIndex];

        // مسح الشعب الحالية
        sectionSelect.innerHTML = '<option value="">' + '{{ __("جميع شُعب الصف") }}' + '</option>';

        if (!selected || !selected.getAttribute('data-sections')) return;

        try {
            // تحليل بيانات JSON للشعب وإنشاء خيارات القائمة
            const sections = JSON.parse(selected.getAttribute('data-sections'));
            sections.forEach(function(section) {
                const opt = document.createElement('option');
                opt.value = section.id;
                opt.textContent = section.section_name || section.name || ('شعبة ' + section.id);
                sectionSelect.appendChild(opt);
            });
        } catch (e) {
            console.error('خطأ في تحليل بيانات الشعب:', e);
        }
    }
</script>
@endsection
