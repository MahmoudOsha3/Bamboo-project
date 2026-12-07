@php($locale = app()->getLocale())
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3e8">
    <title>{{ __('site.admin_login_title') }} — {{ __('site.brand') }}</title>

    <script>
        (function () {
            try {
                var theme = localStorage.getItem('theme');
                if (!theme) theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', theme);
            } catch (error) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-login-page">
    <main class="admin-login">
        <section class="admin-login-art" aria-label="{{ __('site.admin_login_art_label') }}">
            <a class="admin-login-brand" href="{{ route('home') }}" aria-label="{{ __('site.brand') }}">
                <span class="admin-login-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M25.5 5.5C15 5.5 7 9.5 7 19c0 3.8 2.4 6.5 6 6.5 8.2 0 12.5-9 12.5-20Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M6 27c4-7 9.5-11.5 16-15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>{{ __('site.brand') }}</span>
            </a>

            <div class="admin-login-art-copy">
                <span class="admin-login-kicker">{{ __('site.admin_login_art_kicker') }}</span>
                <h1>{{ __('site.admin_login_art_title') }}</h1>
                <p>{{ __('site.admin_login_art_text') }}</p>
            </div>

            <span class="admin-login-art-caption">{{ __('site.admin_login_art_caption') }}</span>
        </section>

        <section class="admin-login-panel">
            <div class="admin-login-panel-top">
                <a class="admin-login-mobile-brand" href="{{ route('home') }}">{{ __('site.brand') }}</a>
                <a class="admin-login-language" href="{{ route('locale.switch', $locale === 'ar' ? 'en' : 'ar') }}">
                    {{ __('site.language') }}
                </a>
            </div>

            <div class="admin-login-content">
                <p class="admin-login-eyebrow">{{ __('site.admin_login_eyebrow') }}</p>
                <h2>{{ __('site.admin_login_title') }}</h2>
                <p class="admin-login-description">{{ __('site.admin_login_description') }}</p>

                <div class="admin-login-fields">
                    <label class="admin-login-field">
                        <span>{{ __('site.admin_login_email') }}</span>
                        <span class="admin-login-input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="m5 7 7 5.5L19 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input type="email" name="email" placeholder="{{ __('site.admin_login_email_placeholder') }}" autocomplete="email" dir="ltr">
                        </span>
                    </label>

                    <label class="admin-login-field">
                        <span>{{ __('site.admin_login_password') }}</span>
                        <span class="admin-login-input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4.5" y="10" width="15" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <input type="password" name="password" placeholder="{{ __('site.admin_login_password_placeholder') }}" autocomplete="current-password">
                        </span>
                    </label>
                </div>

                <button class="admin-login-submit" type="button" disabled>
                    {{ __('site.admin_login_submit') }}
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <p class="admin-login-notice">{{ __('site.admin_login_coming_soon') }}</p>
                <a class="admin-login-back" href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M19 12H5m6 6-6-6 6-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ __('site.admin_login_back_to_store') }}
                </a>
            </div>

            <p class="admin-login-footer">{{ __('site.admin_login_footer', ['brand' => __('site.brand')]) }}</p>
        </section>
    </main>
</body>
</html>
