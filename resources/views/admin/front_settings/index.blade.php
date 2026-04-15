@extends('layouts.app')

@section('header')
    <i class="fas fa-globe"></i> {{ __('Website CMS') }}
@endsection

@section('content')
<!--
    واجهة إعدادات الصفحة الرئيسية (Front Settings)
    تسمح للأدمن بتخصيص محتوى الصفحة الرئيسية للموقع (Landing Page)،
    بما في ذلك نصوص وصور الواجهة (Hero)، قسم "من نحن"، معلومات التواصل،
    روابط وسائل التواصل الاجتماعي، وقائمة مميزات المدرسة.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Front Page Settings') }}</span>
            <a href="/" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-external-link-alt"></i> {{ __('Preview') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.front_settings.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Hero Section --}}
                <div style="margin-bottom: 28px;">
                    <h5 style="border-bottom: 2px solid var(--primary-color, #6366f1); padding-bottom: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-image" style="color: var(--primary-color, #6366f1);"></i> {{ __('Hero Section') }}
                    </h5>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label">{{ __('Hero Title') }}</label>
                            <input type="text" class="form-control" name="settings[hero_title]" value="{{ $settings['hero_title']?->value ?? '' }}" placeholder="مرحباً بكم في مدرستنا">
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('Hero Subtitle') }}</label>
                            <input type="text" class="form-control" name="settings[hero_subtitle]" value="{{ $settings['hero_subtitle']?->value ?? '' }}" placeholder="منصة إدارة مدرسية ذكية">
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 8px;">
                        <label class="form-label">{{ __('Hero Image') }}</label>
                        <input type="file" class="form-control" name="hero_image" accept="image/*" onchange="previewImage(this, 'heroPreview')">
                        @if(isset($settings['hero_image']) && $settings['hero_image']->value)
                            <div style="margin-top: 10px;">
                                <img id="heroPreview" src="{{ asset($settings['hero_image']->value) }}" alt="Hero" style="max-width: 200px; max-height: 120px; border-radius: 10px; border: 2px solid var(--border-color, #e2e8f0); object-fit: cover;">
                            </div>
                        @else
                            <div style="margin-top: 10px;">
                                <img id="heroPreview" src="" alt="" style="max-width: 200px; max-height: 120px; border-radius: 10px; border: 2px solid var(--border-color, #e2e8f0); object-fit: cover; display: none;">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- About Section --}}
                <div style="margin-bottom: 28px;">
                    <h5 style="border-bottom: 2px solid var(--accent, #06b6d4); padding-bottom: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-info-circle" style="color: var(--accent, #06b6d4);"></i> {{ __('About Section') }}
                    </h5>
                    <div class="form-group">
                        <label class="form-label">{{ __('About Title') }}</label>
                        <input type="text" class="form-control" name="settings[about_title]" value="{{ $settings['about_title']?->value ?? '' }}" placeholder="عن النظام">
                    </div>
                    <div class="form-group" style="margin-top: 8px;">
                        <label class="form-label">{{ __('About Text') }}</label>
                        <textarea class="form-control" name="settings[about_text]" rows="3" placeholder="نص تعريفي عن المدرسة أو النظام...">{{ $settings['about_text']?->value ?? '' }}</textarea>
                    </div>
                </div>

                {{-- Contact Information --}}
                <div style="margin-bottom: 28px;">
                    <h5 style="border-bottom: 2px solid var(--success-color, #10b981); padding-bottom: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-headset" style="color: var(--success-color, #10b981);"></i> {{ __('Contact Information') }}
                    </h5>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-phone"></i> {{ __('Phone') }}</label>
                            <input type="text" class="form-control" name="settings[contact_phone]" value="{{ $settings['contact_phone']?->value ?? '' }}" placeholder="+967XXXXXXXXX" dir="ltr">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-envelope"></i> {{ __('Email') }}</label>
                            <input type="email" class="form-control" name="settings[contact_email]" value="{{ $settings['contact_email']?->value ?? '' }}" placeholder="info@school.com" dir="ltr">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> {{ __('Address') }}</label>
                            <input type="text" class="form-control" name="settings[contact_address]" value="{{ $settings['contact_address']?->value ?? '' }}" placeholder="المدينة، الحي">
                        </div>
                    </div>
                </div>

                {{-- Social Media --}}
                <div style="margin-bottom: 28px;">
                    <h5 style="border-bottom: 2px solid var(--warning-color, #f59e0b); padding-bottom: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-share-alt" style="color: var(--warning-color, #f59e0b);"></i> {{ __('Social Media') }}
                    </h5>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-facebook" style="color: #1877f2;"></i> Facebook</label>
                            <input type="url" class="form-control" name="settings[social_facebook]" value="{{ $settings['social_facebook']?->value ?? '' }}" placeholder="https://facebook.com/..." dir="ltr">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-twitter" style="color: #1da1f2;"></i> Twitter</label>
                            <input type="url" class="form-control" name="settings[social_twitter]" value="{{ $settings['social_twitter']?->value ?? '' }}" placeholder="https://twitter.com/..." dir="ltr">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-instagram" style="color: #e4405f;"></i> Instagram</label>
                            <input type="url" class="form-control" name="settings[social_instagram]" value="{{ $settings['social_instagram']?->value ?? '' }}" placeholder="https://instagram.com/..." dir="ltr">
                        </div>
                    </div>
                </div>

                {{-- Features Section (Dynamic) --}}
                <div style="margin-bottom: 28px;">
                    <h5 style="border-bottom: 2px solid #a78bfa; padding-bottom: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-star" style="color: #a78bfa;"></i> {{ __('Features') }} ({{ __('Landing Page') }})
                        <button type="button" class="btn btn-primary btn-sm" style="margin-right: auto;" onclick="addFeature()">
                            <i class="fas fa-plus"></i> {{ __('Add Feature') }}
                        </button>
                    </h5>
                    <div id="features-container">
                        @if(count($features) > 0)
                            @foreach($features as $i => $feature)
                            <div class="feature-row" style="display: grid; grid-template-columns: auto 1fr 1fr 2fr auto; gap: 10px; align-items: start; margin-bottom: 12px; padding: 14px; background: rgba(99,102,241,0.04); border-radius: 12px; border: 1px solid rgba(99,102,241,0.1);">
                                <div style="padding-top: 8px; color: var(--primary-color, #6366f1); font-weight: 700;">{{ $i + 1 }}</div>
                                <div class="form-group" style="margin: 0;">
                                    <input type="text" class="form-control" name="features[{{ $i }}][icon]" value="{{ $feature['icon'] ?? '' }}" placeholder="fas fa-star">
                                    <small class="text-muted">{{ __('Icon') }} (FontAwesome)</small>
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <input type="text" class="form-control" name="features[{{ $i }}][title]" value="{{ $feature['title'] ?? '' }}" placeholder="{{ __('Feature Name') }}">
                                    <small class="text-muted">{{ __('Title') }}</small>
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <input type="text" class="form-control" name="features[{{ $i }}][description]" value="{{ $feature['description'] ?? '' }}" placeholder="{{ __('Description') }}">
                                    <small class="text-muted">{{ __('Description') }}</small>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.feature-row').remove(); reindexFeatures();" style="margin-top: 4px;" title="{{ __('Delete') }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            @endforeach
                        @endif
                    </div>
                    <p class="text-muted" style="font-size: 0.82rem; margin-top: 8px;">
                        <i class="fas fa-info-circle"></i> {{ __('If no features are added, default features will be shown on the landing page.') }}
                    </p>
                </div>

                <div style="display: flex; gap: 10px; padding-top: 16px; border-top: 1px solid var(--border-color, #e2e8f0);">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save Settings') }}</button>
                    <a href="/" target="_blank" class="btn btn-info"><i class="fas fa-eye"></i> {{ __('Preview Site') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let featureIndex = {{ count($features) }};

function addFeature() {
    const container = document.getElementById('features-container');
    const html = `
    <div class="feature-row" style="display: grid; grid-template-columns: auto 1fr 1fr 2fr auto; gap: 10px; align-items: start; margin-bottom: 12px; padding: 14px; background: rgba(99,102,241,0.04); border-radius: 12px; border: 1px solid rgba(99,102,241,0.1);">
        <div style="padding-top: 8px; color: var(--primary-color, #6366f1); font-weight: 700;">${featureIndex + 1}</div>
        <div class="form-group" style="margin: 0;">
            <input type="text" class="form-control" name="features[${featureIndex}][icon]" placeholder="fas fa-star">
            <small class="text-muted">{{ __('Icon') }} (FontAwesome)</small>
        </div>
        <div class="form-group" style="margin: 0;">
            <input type="text" class="form-control" name="features[${featureIndex}][title]" placeholder="{{ __('Feature Name') }}">
            <small class="text-muted">{{ __('Title') }}</small>
        </div>
        <div class="form-group" style="margin: 0;">
            <input type="text" class="form-control" name="features[${featureIndex}][description]" placeholder="{{ __('Description') }}">
            <small class="text-muted">{{ __('Description') }}</small>
        </div>
        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.feature-row').remove(); reindexFeatures();" style="margin-top: 4px;" title="{{ __('Delete') }}">
            <i class="fas fa-trash"></i>
        </button>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    featureIndex++;
}

function reindexFeatures() {
    const rows = document.querySelectorAll('#features-container .feature-row');
    rows.forEach((row, i) => {
        row.querySelector('div:first-child').textContent = i + 1;
        const inputs = row.querySelectorAll('input');
        inputs[0].name = `features[${i}][icon]`;
        inputs[1].name = `features[${i}][title]`;
        inputs[2].name = `features[${i}][description]`;
    });
    featureIndex = rows.length;
}

function previewImage(input, targetId) {
    const preview = document.getElementById(targetId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

