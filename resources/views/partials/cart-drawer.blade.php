<div class="cart-overlay" id="cartOverlay" data-cart-close></div>

<aside class="cart-sidebar" id="cartDrawer" aria-hidden="true" aria-labelledby="cartDrawerTitle">
    <header class="cart-sidebar-header">
        <div>
            <h2 id="cartDrawerTitle">{{ __('site.cart_title') }}</h2>
            <p><span class="cart-count">{{ $cartData['count'] ?? 0 }}</span> {{ __('site.cart_items_count') }}</p>
        </div>
        <button class="icon-btn" type="button" data-cart-close aria-label="{{ __('site.close') }}">
            <svg class="i i-lg"><use href="#i-close"/></svg>
        </button>
    </header>

    <div class="cart-sidebar-items" id="cartItems">
        @include('partials.cart-items', ['items' => $cartData['items'] ?? []])
    </div>

    <footer class="cart-sidebar-footer">
        <div class="cart-subtotal">
            <span>{{ __('site.subtotal') }}</span>
            <strong><bdi id="cartSubtotal" dir="ltr">{{ number_format($cartData['subtotal'] ?? 0, 2) }}$</bdi></strong>
        </div>
        <button class="btn cart-continue" type="button" data-cart-close>{{ __('site.continue_shopping') }}</button>
        <p class="cart-checkout-note">{{ __('site.cart_checkout_note') }}</p>
    </footer>
</aside>
