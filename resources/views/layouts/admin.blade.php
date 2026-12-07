@php($locale = app()->getLocale())
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ __('site.brand') }}</title>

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
<body class="admin-workspace-page">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-sidebar-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-sidebar-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M25.5 5.5C15 5.5 7 9.5 7 19c0 3.8 2.4 6.5 6 6.5 8.2 0 12.5-9 12.5-20Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M6 27c4-7 9.5-11.5 16-15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>{{ __('site.brand') }}</span>
            </a>

            <p class="admin-sidebar-label">{{ __('site.admin_nav_label') }}</p>
            <nav class="admin-nav" aria-label="{{ __('site.admin_nav_label') }}">
                <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.5"/>
                        <rect x="13.5" y="3.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.5"/>
                        <rect x="3.5" y="13.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.5"/>
                        <rect x="13.5" y="13.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    {{ __('site.admin_dashboard') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.categories') ? 'is-active' : '' }}" href="{{ route('admin.categories') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 5.5h16M4 12h16M4 18.5h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="7" cy="5.5" r="1.5" fill="currentColor"/>
                        <circle cx="7" cy="12" r="1.5" fill="currentColor"/>
                        <circle cx="7" cy="18.5" r="1.5" fill="currentColor"/>
                    </svg>
                    {{ __('site.admin_categories') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.products') ? 'is-active' : '' }}" href="{{ route('admin.products') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m4 8 8-4 8 4-8 4-8-4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="m4 12 8 4 8-4M4 16l8 4 8-4" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                    {{ __('site.admin_products') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.orders') ? 'is-active' : '' }}" href="{{ route('admin.orders') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7.5h16v13H4zM8 7.5V5a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                    {{ __('site.admin_orders') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.shipping') ? 'is-active' : '' }}" href="{{ route('admin.shipping') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <circle cx="7.5" cy="18" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="17.5" cy="18" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    {{ __('site.admin_shipping') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.payments') ? 'is-active' : '' }}" href="{{ route('admin.payments') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 10h18M7 15h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    {{ __('site.admin_payments') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.roles') ? 'is-active' : '' }}" href="{{ route('admin.roles') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 20v-1.5a6 6 0 0 1 12 0V20M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3 4.5V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    {{ __('site.admin_roles') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.settings') ? 'is-active' : '' }}" href="{{ route('admin.settings') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="m19.4 15 .1.1a1.8 1.8 0 1 1-2.5 2.5l-.1-.1a1.8 1.8 0 0 0-3 .9v.2a1.8 1.8 0 1 1-3.6 0v-.2a1.8 1.8 0 0 0-3-.9l-.1.1a1.8 1.8 0 1 1-2.5-2.5l.1-.1a1.8 1.8 0 0 0-.9-3H3.7a1.8 1.8 0 1 1 0-3.6h.2a1.8 1.8 0 0 0 .9-3l-.1-.1a1.8 1.8 0 1 1 2.5-2.5l.1.1a1.8 1.8 0 0 0 3-.9v-.2a1.8 1.8 0 1 1 3.6 0v.2a1.8 1.8 0 0 0 3 .9l.1-.1a1.8 1.8 0 1 1 2.5 2.5l-.1.1a1.8 1.8 0 0 0 .9 3h.2a1.8 1.8 0 1 1 0 3.6h-.2a1.8 1.8 0 0 0-.9 3Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                    </svg>
                    {{ __('site.admin_settings') }}
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.admins') ? 'is-active' : '' }}" href="{{ route('admin.admins') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 20v-1.5a6 6 0 0 1 12 0V20M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3 4.5V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M19 3v4m-2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    {{ __('site.admin_admins') }}
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <a class="admin-store-link" href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 10V20h16V10M3 4h18l1 5a2.5 2.5 0 0 1-5 0 2.5 2.5 0 0 1-5 0 2.5 2.5 0 0 1-5 0 2.5 2.5 0 0 1-5 0l1-5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                    {{ __('site.admin_view_store') }}
                </a>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-identity">
                    <span class="admin-user-avatar" aria-hidden="true">م</span>
                    <span>
                        <strong>{{ __('site.admin_user_name') }}</strong>
                        <small>{{ __('site.admin_user_role') }}</small>
                    </span>
                </div>
                <div class="admin-topbar-actions">
                    <div class="admin-preferences" data-admin-preferences>
                        <button class="admin-preferences-toggle" type="button" data-admin-preferences-toggle aria-label="{{ __('site.admin_display_options') }}" aria-expanded="false" aria-controls="admin-preferences-menu">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 7h9m4 0h3M4 17h3m4 0h9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <circle cx="15" cy="7" r="2" fill="var(--bg)" stroke="currentColor" stroke-width="1.6"/>
                                <circle cx="9" cy="17" r="2" fill="var(--bg)" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                        </button>
                        <div class="admin-preferences-menu" id="admin-preferences-menu" data-admin-preferences-menu hidden>
                            <button class="admin-preferences-item" type="button" data-admin-theme-toggle aria-label="{{ __('site.dark_mode') }}">
                                <svg class="admin-theme-icon-light" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                                <svg class="admin-theme-icon-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 8.5 8.5 0 1 0 20.5 15.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                </svg>
                                <span data-admin-theme-label>{{ __('site.dark_mode') }}</span>
                            </button>
                            <a class="admin-preferences-item" href="{{ route('locale.switch', $locale === 'ar' ? 'en' : 'ar') }}">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                                <span>{{ __('site.language') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('assets/js/admin.js') }}"></script>
    @stack('scripts')
    <script>
        (function () {
            var toggle = document.querySelector('[data-admin-theme-toggle]');
            var root = document.documentElement;
            var preferences = document.querySelector('[data-admin-preferences]');
            var preferencesToggle = document.querySelector('[data-admin-preferences-toggle]');
            var preferencesMenu = document.querySelector('[data-admin-preferences-menu]');

            function updateThemeLabel() {
                var dark = root.getAttribute('data-theme') === 'dark';
                var label = dark ? @json(__('site.light_mode')) : @json(__('site.dark_mode'));
                toggle.setAttribute('aria-label', label);
                toggle.querySelector('[data-admin-theme-label]').textContent = label;
            }

            updateThemeLabel();
            preferencesToggle.addEventListener('click', function () {
                var isOpen = preferencesToggle.getAttribute('aria-expanded') === 'true';
                preferencesToggle.setAttribute('aria-expanded', String(!isOpen));
                preferencesMenu.hidden = isOpen;
            });

            document.addEventListener('click', function (event) {
                if (!preferences.contains(event.target)) {
                    preferencesToggle.setAttribute('aria-expanded', 'false');
                    preferencesMenu.hidden = true;
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !preferencesMenu.hidden) {
                    preferencesMenu.hidden = true;
                    preferencesToggle.setAttribute('aria-expanded', 'false');
                    preferencesToggle.focus();
                }
            });

            toggle.addEventListener('click', function () {
                var theme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', theme);
                updateThemeLabel();

                try {
                    localStorage.setItem('theme', theme);
                } catch (error) {
                    console.error('Unable to save the selected theme.', error);
                }
            });
        })();
    </script>
</body>
</html>
