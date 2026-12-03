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
                        <a href="{{ $key === 'home' ? route('home') : '#' }}" class="{{ $key === 'home' ? 'is-active' : '' }}">
                            <span>{{ __("site.nav.$key") }}</span>
                            @if ($hasSub)<svg class="i i-xs"><use href="#i-chev-down"/></svg>@endif
                        </a>
                        @if ($hasSub)
                            <ul class="sub-menu">
                                @foreach (__("site.sub.$key") as $item)
                                    <li><a href="#">{{ $item }}</a></li>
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
            <a class="cart-link" href="#" aria-label="{{ __('site.cart') }}">
                <svg class="i"><use href="#i-bag"/></svg>
                <span dir="ltr">(<span class="cart-count">{{ $cartCount ?? 0 }}</span>)</span>
            </a>
        </div>
    </div>
</header>
