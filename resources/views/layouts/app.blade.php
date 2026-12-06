@php($locale = app()->getLocale())
{{-- key => هل له قائمة فرعية؟ --}}
@php($navKeys = ['home' => true, 'shop' => true, 'pages' => true, 'contact' => false])
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('site.brand'))</title>

    {{-- يمنع وميض الثيم: يتنفذ قبل رسم الصفحة --}}
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) { document.documentElement.setAttribute('data-theme', 'light'); }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.icons')
    @include('partials.topbar')
    @include('partials.header')
    @include('partials.mobile-menu')
    @include('partials.cart-drawer')

    <main>@yield('content')</main>

    @include('partials.footer')

    <a
        class="whatsapp-float"
        href="https://wa.me/201201955377"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="{{ __('site.whatsapp_contact') }}"
    >
        <svg viewBox="0 0 32 32" aria-hidden="true" focusable="false">
            <path d="M16 3.5a12 12 0 0 0-10.3 18.2L4 28l6.5-1.7A12 12 0 1 0 16 3.5Z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="m11 9 2 4.3-1.7 1.7a12 12 0 0 0 5.7 5.7l1.7-1.7L23 21v2.2c0 .8-.7 1.5-1.5 1.5A15.5 15.5 0 0 1 6 9.2c0-.8.7-1.5 1.5-1.5H11v1.3Z" fill="currentColor"/>
        </svg>
    </a>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script>
        window.CARAFITY = {
            locale: @json($locale),
            routes: {
                newsletter: @json(route('newsletter.subscribe')),
                cart: @json(route('cart.add')),
                cartUpdate: @json(route('cart.update')),
            },
            i18n: {
                lightMode: @json(__('site.light_mode')),
                darkMode: @json(__('site.dark_mode')),
                nlError: @json(__('site.nl_error')),
            },
        };
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
