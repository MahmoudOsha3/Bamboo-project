<div class="drawer-overlay" id="drawerOverlay"></div>

<aside class="drawer" id="drawer" aria-hidden="true" aria-label="{{ __('site.menu') }}">
    <div class="drawer-head">
        <a class="logo" href="{{ route('home') }}">{{ __('site.brand') }}</a>
        <button class="icon-btn" id="closeMenu" type="button" aria-label="{{ __('site.close') }}">
            <svg class="i i-lg"><use href="#i-close"/></svg>
        </button>
    </div>

    <ul class="drawer-nav">
        @foreach ($navKeys as $key => $hasSub)
            <li class="{{ $hasSub ? 'has-sub' : '' }}">
                <a href="{{ $key === 'home' ? route('home') : ($key === 'shop' ? route('shop.index') : ($key === 'contact' ? route('pages.contact') : '#')) }}" class="{{ $hasSub ? 'js-acc' : '' }}">
                    <span>{{ __("site.nav.$key") }}</span>
                    @if ($hasSub)<svg class="i i-xs"><use href="#i-chev-down"/></svg>@endif
                </a>
                @if ($hasSub)
                    <ul class="drawer-sub">
                        @foreach (__("site.sub.$key") as $item)
                            <li><a href="{{ $key === 'shop' ? route('shop.index', ['category' => ['all', 'bamboo', 'decor', 'dinnerware'][$loop->index]]) : ($key === 'pages' && $loop->index === 0 ? route('pages.faq') : ($key === 'pages' && $loop->index === 2 ? route('pages.terms') : '#')) }}">{{ $item }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="drawer-links">
        <a href="#"><svg class="i"><use href="#i-user"/></svg> {{ __('site.my_account') }}</a>
        <button class="drawer-cart-link" type="button" data-cart-open aria-controls="cartDrawer" aria-expanded="false">
            <svg class="i"><use href="#i-bag"/></svg>
            {{ __('site.cart') }} <span dir="ltr">(<span class="cart-count">{{ $cartData['count'] ?? 0 }}</span>)</span>
        </button>
    </div>

    <div class="drawer-tools">
        <button class="btn btn-sm" type="button" data-theme-toggle>
            <svg class="i i-sun"><use href="#i-sun"/></svg>
            <svg class="i i-moon"><use href="#i-moon"/></svg>
            <span class="t-dark">{{ __('site.dark_mode') }}</span><span class="t-light">{{ __('site.light_mode') }}</span>
        </button>
        <a class="btn btn-sm" href="{{ route('locale.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ __('site.language') }}</a>
    </div>
</aside>
