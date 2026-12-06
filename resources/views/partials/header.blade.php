<header class="site-header">
    <div class="container header-inner">
        <div class="header-left">
            <button class="icon-btn" id="openMenu" type="button" aria-label="{{ __('site.menu') }}" aria-controls="drawer">
                <svg class="i i-lg"><use href="#i-menu"/></svg>
            </button>
            <a class="logo" href="{{ route('home') }}">{{ __('site.brand') }}</a>
        </div>

        <nav class="main-nav" aria-label="Main">
            <ul>
                @foreach ($navKeys as $key => $hasSub)
                    <li class="{{ $hasSub ? 'has-sub' : '' }}">
                        <a href="{{ $key === 'home' ? route('home') : ($key === 'shop' ? route('shop.index') : ($key === 'contact' ? route('pages.contact') : '#')) }}" class="{{ ($key === 'home' && request()->routeIs('home')) || ($key === 'shop' && (request()->routeIs('shop.*') || request()->routeIs('products.*'))) || ($key === 'pages' && (request()->routeIs('pages.faq') || request()->routeIs('pages.terms'))) || ($key === 'contact' && request()->routeIs('pages.contact')) ? 'is-active' : '' }}">
                            <span>{{ __("site.nav.$key") }}</span>
                            @if ($hasSub)<svg class="i i-xs"><use href="#i-chev-down"/></svg>@endif
                        </a>
                        @if ($hasSub)
                            <ul class="sub-menu">
                                @foreach (__("site.sub.$key") as $item)
                                    <li><a href="{{ $key === 'shop' ? route('shop.index', ['category' => ['all', 'bamboo', 'decor', 'dinnerware'][$loop->index]]) : ($key === 'pages' && $loop->index === 0 ? route('pages.faq') : ($key === 'pages' && $loop->index === 2 ? route('pages.terms') : '#')) }}">{{ $item }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="header-right">
            <div class="header-tools">
                <button class="icon-btn" type="button" data-theme-toggle aria-label="{{ __('site.dark_mode') }}">
                    <svg class="i i-sun"><use href="#i-sun"/></svg>
                    <svg class="i i-moon"><use href="#i-moon"/></svg>
                </button>
                <a class="lang-link" href="{{ route('locale.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ __('site.language') }}</a>
            </div>
            <a class="account-link" href="#">
                <svg class="i"><use href="#i-user"/></svg>
                <span>{{ __('site.my_account') }}</span>
            </a>
            <button class="cart-link" type="button" data-cart-open aria-label="{{ __('site.cart') }}" aria-controls="cartDrawer" aria-expanded="false">
                <svg class="i"><use href="#i-bag"/></svg>
                <span dir="ltr">(<span class="cart-count">{{ $cartData['count'] ?? 0 }}</span>)</span>
            </button>
        </div>
    </div>
</header>
