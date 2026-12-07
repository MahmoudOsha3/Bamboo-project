@extends('layouts.admin')

@section('title', __('site.admin_settings'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_nav_label') }}</p>
            <h1>{{ __('site.admin_settings_title') }}</h1>
            <p>{{ __('site.admin_settings_description') }}</p>
        </div>
        <span class="admin-preview-badge">{{ __('site.admin_preview_badge') }}</span>
    </header>

    <form class="admin-settings-layout" data-site-settings>
        <div class="admin-settings-sections">
            <section class="admin-settings-card">
                <div class="admin-settings-card-heading">
                    <span class="admin-settings-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M4 20h16M6 16.5l9.8-9.8a2.1 2.1 0 0 1 3 3L9 19.5l-4 1 1-4Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2>{{ __('site.admin_settings_identity') }}</h2>
                        <p>{{ __('site.admin_settings_identity_description') }}</p>
                    </div>
                </div>
                <div class="admin-settings-fields">
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_brand_ar') }}</span>
                        <input type="text" name="brand_ar" required maxlength="80" value="{{ $settings['brand_ar'] }}" data-site-setting="brand_ar">
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_brand_en') }}</span>
                        <input type="text" name="brand_en" required maxlength="80" value="{{ $settings['brand_en'] }}" dir="ltr" data-site-setting="brand_en">
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_tagline_ar') }}</span>
                        <input type="text" name="tagline_ar" maxlength="140" value="{{ $settings['hero_sub_ar'] }}" data-site-setting="hero_sub_ar">
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_tagline_en') }}</span>
                        <input type="text" name="tagline_en" maxlength="140" value="{{ $settings['hero_sub_en'] }}" dir="ltr" data-site-setting="hero_sub_en">
                    </label>
                </div>
            </section>

            <section class="admin-settings-card">
                <div class="admin-settings-card-heading">
                    <span class="admin-settings-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                            <circle cx="8.5" cy="10" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                            <path d="m4 17 5-4 3 2 3-3 5 5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2>{{ __('site.admin_settings_logo') }} &amp; {{ __('site.admin_settings_cover') }}</h2>
                        <p>{{ __('site.admin_settings_logo_description') }}</p>
                    </div>
                </div>
                <div class="admin-settings-media-grid">
                    <div class="admin-settings-media-field">
                        <label for="site-logo-file">{{ __('site.admin_settings_logo_file') }}</label>
                        <div class="admin-settings-logo-preview" data-logo-field-preview>
                            <img src="" alt="" data-preview-logo hidden>
                            <span data-preview-logo-fallback>{{ mb_substr($settings['brand_en'], 0, 1) }}</span>
                        </div>
                        <input class="admin-settings-file" id="site-logo-file" type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" data-site-logo>
                        <small>{{ __('site.admin_settings_logo_recommendation') }}</small>
                        <button class="admin-settings-reset" type="button" data-reset-logo hidden>{{ __('site.admin_settings_reset_logo') }}</button>
                    </div>
                    <div class="admin-settings-media-field">
                        <label for="site-cover-file">{{ __('site.admin_settings_cover_file') }}</label>
                        <div class="admin-settings-cover-thumbnail">
                            <img src="{{ $settings['cover_url'] }}" alt="" data-cover-thumbnail>
                        </div>
                        <input class="admin-settings-file" id="site-cover-file" type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-site-cover>
                        <small>{{ __('site.admin_settings_cover_recommendation') }}</small>
                        <button class="admin-settings-reset" type="button" data-reset-cover>{{ __('site.admin_settings_reset_cover') }}</button>
                    </div>
                </div>
            </section>

            <section class="admin-settings-card">
                <div class="admin-settings-card-heading">
                    <span class="admin-settings-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M4 5h16M4 12h16M4 19h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="8" cy="5" r="1.5" fill="currentColor"/>
                            <circle cx="15" cy="12" r="1.5" fill="currentColor"/>
                            <circle cx="10" cy="19" r="1.5" fill="currentColor"/>
                        </svg>
                    </span>
                    <div>
                        <h2>{{ __('site.admin_settings_hero_content') }}</h2>
                        <p>{{ __('site.admin_settings_hero_content_description') }}</p>
                    </div>
                </div>
                <div class="admin-settings-fields">
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_hero_label_ar') }}</span>
                        <input type="text" name="hero_label_ar" maxlength="120" value="{{ $settings['hero_label_ar'] }}" data-site-setting="hero_label_ar">
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_hero_label_en') }}</span>
                        <input type="text" name="hero_label_en" maxlength="120" value="{{ $settings['hero_label_en'] }}" dir="ltr" data-site-setting="hero_label_en">
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_hero_title_ar') }}</span>
                        <textarea name="hero_title_ar" required maxlength="160" rows="2" data-site-setting="hero_title_ar">{{ $settings['hero_title_ar'] }}</textarea>
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_hero_title_en') }}</span>
                        <textarea name="hero_title_en" required maxlength="160" rows="2" dir="ltr" data-site-setting="hero_title_en">{{ $settings['hero_title_en'] }}</textarea>
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_hero_sub_ar') }}</span>
                        <textarea name="hero_sub_ar" maxlength="160" rows="2" data-site-setting="hero_sub_ar">{{ $settings['hero_sub_ar'] }}</textarea>
                    </label>
                    <label class="admin-settings-field">
                        <span>{{ __('site.admin_settings_hero_sub_en') }}</span>
                        <textarea name="hero_sub_en" maxlength="160" rows="2" dir="ltr" data-site-setting="hero_sub_en">{{ $settings['hero_sub_en'] }}</textarea>
                    </label>
                </div>
            </section>

            <p class="admin-settings-save-note">{{ __('site.admin_settings_preview_note') }}</p>
            <button class="admin-primary-button admin-settings-save" type="submit">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 4h12l3 3v13H4V4h1Zm3 0v6h8V4M8 20v-7h8v7" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
                {{ __('site.admin_settings_save') }}
            </button>
        </div>

        <aside class="admin-settings-preview-column">
            <div class="admin-settings-preview-heading">
                <div>
                    <h2>{{ __('site.admin_settings_preview') }}</h2>
                    <p>{{ __('site.admin_settings_preview_description') }}</p>
                </div>
                <div class="admin-settings-locale-toggle" role="group" aria-label="{{ __('site.admin_settings_preview') }}">
                    <button type="button" data-preview-locale="ar" aria-pressed="{{ app()->getLocale() === 'ar' ? 'true' : 'false' }}">{{ __('site.admin_settings_preview_ar') }}</button>
                    <button type="button" data-preview-locale="en" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">{{ __('site.admin_settings_preview_en') }}</button>
                </div>
            </div>
            <div class="admin-site-preview" data-site-preview dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                <header class="admin-site-preview-header">
                    <span class="admin-site-preview-logo">
                        <img src="" alt="" data-preview-logo-header hidden>
                        <span data-preview-logo-fallback-header>{{ mb_substr($settings['brand_en'], 0, 1) }}</span>
                    </span>
                    <strong data-preview-brand>{{ app()->getLocale() === 'ar' ? $settings['brand_ar'] : $settings['brand_en'] }}</strong>
                    <span class="admin-site-preview-menu" aria-hidden="true"><i></i><i></i><i></i></span>
                </header>
                <section class="admin-site-preview-cover">
                    <img src="{{ $settings['cover_url'] }}" alt="" data-preview-cover>
                    <span class="admin-site-preview-shade"></span>
                    <div class="admin-site-preview-copy">
                        <small data-preview-hero-label>{{ app()->getLocale() === 'ar' ? $settings['hero_label_ar'] : $settings['hero_label_en'] }}</small>
                        <h3 data-preview-hero-title>{{ app()->getLocale() === 'ar' ? $settings['hero_title_ar'] : $settings['hero_title_en'] }}</h3>
                        <p data-preview-hero-sub>{{ app()->getLocale() === 'ar' ? $settings['hero_sub_ar'] : $settings['hero_sub_en'] }}</p>
                        <span>{{ __('site.view_all') }}</span>
                    </div>
                </section>
                <div class="admin-site-preview-caption">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </aside>
    </form>

    <p class="admin-toast" data-admin-toast role="status" aria-live="polite" hidden></p>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.querySelector('[data-site-settings]');
            var fields = Array.from(form.querySelectorAll('[data-site-setting]'));
            var preview = document.querySelector('[data-site-preview]');
            var brandPreview = document.querySelector('[data-preview-brand]');
            var heroLabelPreview = document.querySelector('[data-preview-hero-label]');
            var heroTitlePreview = document.querySelector('[data-preview-hero-title]');
            var heroSubPreview = document.querySelector('[data-preview-hero-sub]');
            var logoInput = document.querySelector('[data-site-logo]');
            var coverInput = document.querySelector('[data-site-cover]');
            var logoImages = Array.from(document.querySelectorAll('[data-preview-logo], [data-preview-logo-header]'));
            var logoFallbacks = Array.from(document.querySelectorAll('[data-preview-logo-fallback], [data-preview-logo-fallback-header]'));
            var coverImages = [document.querySelector('[data-cover-thumbnail]'), document.querySelector('[data-preview-cover]')];
            var resetLogo = document.querySelector('[data-reset-logo]');
            var resetCover = document.querySelector('[data-reset-cover]');
            var toast = document.querySelector('[data-admin-toast]');
            var defaultCover = @json($settings['cover_url']);
            var fileTypeError = @json(__('site.admin_settings_file_type_error'));
            var fileSizeError = @json(__('site.admin_settings_file_size_error'));
            var saveMessage = @json(__('site.admin_settings_preview_saved'));
            var previewLocale = @json(app()->getLocale());
            var logoObjectUrl = null;
            var coverObjectUrl = null;
            var toastTimer;

            function fieldValue(key) {
                var input = form.querySelector('[data-site-setting="' + key + '"]');
                return input ? input.value.trim() : '';
            }

            function updateTextPreview() {
                var suffix = previewLocale === 'ar' ? 'ar' : 'en';
                brandPreview.textContent = fieldValue('brand_' + suffix);
                heroLabelPreview.textContent = fieldValue('hero_label_' + suffix);
                heroTitlePreview.textContent = fieldValue('hero_title_' + suffix);
                heroSubPreview.textContent = fieldValue('hero_sub_' + suffix) || fieldValue('hero_title_' + suffix);
                preview.dir = previewLocale === 'ar' ? 'rtl' : 'ltr';
                logoFallbacks.forEach(function (fallback) {
                    fallback.textContent = Array.from(fieldValue('brand_' + suffix))[0] || '';
                });
            }

            function setLogoPreview(source) {
                logoImages.forEach(function (image) {
                    image.src = source || '';
                    image.hidden = !source;
                });
                logoFallbacks.forEach(function (fallback) {
                    fallback.hidden = Boolean(source);
                });
                resetLogo.hidden = !source;
            }

            function setCoverPreview(source) {
                coverImages.forEach(function (image) {
                    image.src = source;
                });
                resetCover.hidden = source === defaultCover;
            }

            function validateFile(input, file, allowedTypes, maxBytes) {
                input.setCustomValidity('');
                if (!file) return false;

                if (!allowedTypes.includes(file.type)) {
                    input.setCustomValidity(fileTypeError);
                } else if (file.size > maxBytes) {
                    input.setCustomValidity(fileSizeError);
                }

                if (input.validationMessage) {
                    input.reportValidity();
                    input.setCustomValidity('');
                    input.value = '';
                    return false;
                }

                return true;
            }

            function showToast(message) {
                toast.textContent = message;
                toast.hidden = false;
                toast.classList.add('is-visible');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(function () {
                    toast.classList.remove('is-visible');
                    toast.hidden = true;
                }, 3600);
            }

            fields.forEach(function (field) {
                field.addEventListener('input', updateTextPreview);
            });

            document.querySelectorAll('[data-preview-locale]').forEach(function (button) {
                button.addEventListener('click', function () {
                    previewLocale = button.dataset.previewLocale;
                    document.querySelectorAll('[data-preview-locale]').forEach(function (localeButton) {
                        localeButton.setAttribute('aria-pressed', localeButton === button ? 'true' : 'false');
                    });
                    updateTextPreview();
                });
            });

            logoInput.addEventListener('change', function () {
                var file = logoInput.files[0];
                if (!validateFile(logoInput, file, ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'], 2 * 1024 * 1024)) return;

                if (logoObjectUrl) URL.revokeObjectURL(logoObjectUrl);
                logoObjectUrl = URL.createObjectURL(file);
                setLogoPreview(logoObjectUrl);
            });

            coverInput.addEventListener('change', function () {
                var file = coverInput.files[0];
                if (!validateFile(coverInput, file, ['image/jpeg', 'image/png', 'image/webp'], 5 * 1024 * 1024)) return;

                if (coverObjectUrl) URL.revokeObjectURL(coverObjectUrl);
                coverObjectUrl = URL.createObjectURL(file);
                setCoverPreview(coverObjectUrl);
            });

            resetLogo.addEventListener('click', function () {
                logoInput.value = '';
                if (logoObjectUrl) URL.revokeObjectURL(logoObjectUrl);
                logoObjectUrl = null;
                setLogoPreview('');
            });

            resetCover.addEventListener('click', function () {
                coverInput.value = '';
                if (coverObjectUrl) URL.revokeObjectURL(coverObjectUrl);
                coverObjectUrl = null;
                setCoverPreview(defaultCover);
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!form.reportValidity()) return;
                showToast(saveMessage);
            });

            updateTextPreview();
        })();
    </script>
@endpush
