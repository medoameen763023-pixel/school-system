{{-- صفحة إنشاء رسالة جديدة - مع دعم قنوات الإرسال المتعددة --}}
{{-- (داخلي + واتساب + SMS) --}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-edit"></i> {{ __('Compose Message') }}
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h3 style="margin: 0;"><i class="fas fa-paper-plane"></i> {{ __('New Message') }}</h3>
        {{-- زر الإرسال الجماعي (يظهر فقط للمدير) --}}
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('messages.bulk') }}" class="btn btn-outline-primary btn-sm" style="border-radius: 20px;">
            <i class="fas fa-users"></i> {{ __('إرسال جماعي') }}
        </a>
        @endif
    </div>
    <div class="card-body">
        <form action="{{ route('messages.store') }}" method="POST" id="messageForm">
            @csrf

            {{-- ═══ تبويبات نوع الإرسال ═══ --}}
            <div class="send-type-tabs" style="display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap;">
                {{-- تبويب: رسالة داخلية --}}
                <label class="send-tab active" id="tab-internal" onclick="switchTab('internal')" style="cursor: pointer; padding: 10px 20px; border-radius: 12px; border: 2px solid #6366f1; background: #eef2ff; color: #4338ca; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope"></i> {{ __('رسالة داخلية') }}
                </label>
                {{-- تبويب: واتساب (يظهر فقط إذا كانت الخدمة مفعّلة) --}}
                @if($whatsappEnabled ?? false)
                <label class="send-tab" id="tab-whatsapp" onclick="switchTab('whatsapp')" style="cursor: pointer; padding: 10px 20px; border-radius: 12px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fab fa-whatsapp"></i> {{ __('واتساب') }}
                </label>
                @endif
                {{-- تبويب: SMS (يظهر فقط إذا كانت الخدمة مفعّلة) --}}
                @if($smsEnabled ?? false)
                <label class="send-tab" id="tab-sms" onclick="switchTab('sms')" style="cursor: pointer; padding: 10px 20px; border-radius: 12px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-sms"></i> {{ __('رسالة نصية SMS') }}
                </label>
                @endif
            </div>

            {{-- حقول مخفية لتحديد القنوات المفعّلة --}}
            <input type="hidden" name="send_whatsapp" id="input_send_whatsapp" value="0">
            <input type="hidden" name="send_sms" id="input_send_sms" value="0">

            {{-- ═══ حقل المستلم الداخلي ═══ --}}
            <div class="form-group" style="margin-bottom: 15px;" id="receiver-group">
                <label><i class="fas fa-user"></i> {{ __('To') }} *</label>
                <select name="receiver_id" class="form-control" id="receiver_id">
                    <option value="">{{ __('Select Recipient') }}</option>
                    @foreach($recipients as $user)
                        <option value="{{ $user->id }}" data-phone="{{ $user->phone ?? '' }}">
                            {{ $user->{'full_name_'.app()->getLocale()} ?? $user->name }} ({{ __($user->role) }})
                            @if($user->phone) — {{ $user->phone }} @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ═══ حقل رقم الهاتف الخارجي (يظهر عند اختيار واتساب أو SMS) ═══ --}}
            <div class="form-group" style="margin-bottom: 15px; display: none;" id="phone-group">
                <label><i class="fas fa-phone-alt"></i> {{ __('رقم الهاتف') }}</label>
                <input type="text" name="external_phone" id="external_phone" class="form-control" 
                       placeholder="{{ __('أدخل رقم الهاتف (مثال: 777123456)') }}" dir="ltr"
                       style="font-size: 1.1rem; letter-spacing: 1px;">
                <small class="text-muted">{{ __('يمكنك إدخال رقم خارجي أو سيتم استخدام رقم المستلم المختار') }}</small>
            </div>

            {{-- ═══ حقل الموضوع ═══ --}}
            <div class="form-group" style="margin-bottom: 15px;">
                <label><i class="fas fa-heading"></i> {{ __('Subject') }} *</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required maxlength="255">
            </div>

            {{-- ═══ حقل نص الرسالة ═══ --}}
            <div class="form-group" style="margin-bottom: 15px;">
                <label><i class="fas fa-align-right"></i> {{ __('Message') }} *</label>
                <textarea name="message" class="form-control" rows="6" required style="resize: vertical;">{{ old('message') }}</textarea>
            </div>

            {{-- ═══ خيارات القنوات الإضافية (عند اختيار مستلم داخلي) ═══ --}}
            <div id="channel-options" style="display: none; margin-bottom: 15px; padding: 15px; background: #f0fdf4; border-radius: 12px; border: 1px solid #bbf7d0;">
                <label style="font-weight: 600; margin-bottom: 10px; display: block;">
                    <i class="fas fa-share-alt"></i> {{ __('إرسال نسخة أيضاً عبر:') }}
                </label>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    @if($whatsappEnabled ?? false)
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="also_whatsapp" onchange="updateChannels()">
                        <i class="fab fa-whatsapp" style="color: #25d366; font-size: 1.2rem;"></i>
                        {{ __('واتساب') }}
                    </label>
                    @endif
                    @if($smsEnabled ?? false)
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="also_sms" onchange="updateChannels()">
                        <i class="fas fa-sms" style="color: #3b82f6; font-size: 1.2rem;"></i>
                        {{ __('SMS') }}
                    </label>
                    @endif
                </div>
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

            {{-- ═══ أزرار الإرسال ═══ --}}
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary" style="border-radius: 20px; padding: 10px 30px;">
                    <i class="fas fa-paper-plane"></i> {{ __('Send') }}
                </button>
                <a href="{{ route('messages.index') }}" class="btn btn-secondary" style="border-radius: 20px; padding: 10px 30px;">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ═══ أنماط CSS للتبويبات ═══ --}}
<style>
    /* تأثير التمرير على التبويبات */
    .send-tab:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }
    /* التبويب النشط */
    .send-tab.active {
        border-color: #6366f1 !important;
        background: #eef2ff !important;
        color: #4338ca !important;
    }
    /* الحركة الانتقالية للحقول */
    #phone-group, #channel-options {
        animation: slideDown 0.3s ease;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

{{-- ═══ سكريبت التبويبات وإدارة القنوات ═══ --}}
<script>
    // الوضع الحالي: internal, whatsapp, sms
    let currentMode = 'internal';

    /**
     * تبديل التبويب النشط وإظهار/إخفاء الحقول المناسبة
     */
    function switchTab(mode) {
        currentMode = mode;

        // إزالة الكلاس النشط من جميع التبويبات
        document.querySelectorAll('.send-tab').forEach(tab => {
            tab.classList.remove('active');
            tab.style.borderColor = '#e2e8f0';
            tab.style.background = '#f8fafc';
            tab.style.color = '#64748b';
        });

        // تفعيل التبويب المختار
        const activeTab = document.getElementById('tab-' + mode);
        if (activeTab) {
            activeTab.classList.add('active');
            activeTab.style.borderColor = '#6366f1';
            activeTab.style.background = '#eef2ff';
            activeTab.style.color = '#4338ca';
        }

        const receiverGroup = document.getElementById('receiver-group');
        const phoneGroup = document.getElementById('phone-group');
        const channelOptions = document.getElementById('channel-options');
        const receiverSelect = document.getElementById('receiver_id');

        if (mode === 'internal') {
            // وضع الرسالة الداخلية: إظهار المستلم، إخفاء الهاتف
            receiverGroup.style.display = 'block';
            phoneGroup.style.display = 'none';
            channelOptions.style.display = (receiverSelect.value) ? 'block' : 'none';
            document.getElementById('input_send_whatsapp').value = '0';
            document.getElementById('input_send_sms').value = '0';
        } else if (mode === 'whatsapp') {
            // وضع الواتساب: إظهار حقل الهاتف وإمكانية اختيار مستلم داخلي
            receiverGroup.style.display = 'block';
            phoneGroup.style.display = 'block';
            channelOptions.style.display = 'none';
            document.getElementById('input_send_whatsapp').value = '1';
            document.getElementById('input_send_sms').value = '0';
            // جعل حقل المستلم الداخلي اختيارياً
            receiverSelect.removeAttribute('required');
        } else if (mode === 'sms') {
            // وضع SMS: إظهار حقل الهاتف
            receiverGroup.style.display = 'block';
            phoneGroup.style.display = 'block';
            channelOptions.style.display = 'none';
            document.getElementById('input_send_whatsapp').value = '0';
            document.getElementById('input_send_sms').value = '1';
            receiverSelect.removeAttribute('required');
        }
    }

    /**
     * تحديث القنوات الإضافية عند اختيار checkboxes
     */
    function updateChannels() {
        const alsoWhatsapp = document.getElementById('also_whatsapp');
        const alsoSms = document.getElementById('also_sms');
        
        if (alsoWhatsapp) {
            document.getElementById('input_send_whatsapp').value = alsoWhatsapp.checked ? '1' : '0';
        }
        if (alsoSms) {
            document.getElementById('input_send_sms').value = alsoSms.checked ? '1' : '0';
        }
    }

    /**
     * عند تغيير المستلم الداخلي: ملء رقم الهاتف تلقائياً من بياناته
     */
    document.getElementById('receiver_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const phone = selected ? selected.getAttribute('data-phone') : '';
        const phoneInput = document.getElementById('external_phone');
        const channelOptions = document.getElementById('channel-options');
        
        // ملء رقم الهاتف تلقائياً إن وُجد
        if (phone && phoneInput && !phoneInput.value) {
            phoneInput.value = phone;
        }
        
        // إظهار خيارات القنوات الإضافية عند اختيار مستلم (في الوضع الداخلي)
        if (currentMode === 'internal' && this.value && channelOptions) {
            channelOptions.style.display = 'block';
        }
    });
</script>
@endsection
