@php($locale = app()->getLocale())
{{-- key => هل له قائمة فرعية؟ --}}
@php($navKeys = ['home' => true, 'shop' => true, 'about' => false, 'blog' => true, 'pages' => true, 'contact' => false])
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

    <main>@yield('content')</main>

    @include('partials.footer')

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script>
        window.CARAFITY = {
            locale: @json($locale),
            routes: {
                newsletter: @json(route('newsletter.subscribe')),
                cart: @json(route('cart.add')),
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
