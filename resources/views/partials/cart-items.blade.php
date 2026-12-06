@forelse ($items as $item)
    <article class="cart-item">
        <a class="cart-item-image" href="{{ route('products.show', $item['id']) }}">
            <img src="{{ asset('assets/img/'.$item['img']) }}" alt="{{ $item['name'] }}" loading="lazy">
        </a>
        <div class="cart-item-info">
            <a class="cart-item-name" href="{{ route('products.show', $item['id']) }}">{{ $item['name'] }}</a>
            <strong><bdi dir="ltr">{{ number_format($item['line_total'], 2) }}$</bdi></strong>
            <div class="cart-item-actions">
                <button
                    class="cart-quantity-action"
                    type="button"
                    data-cart-action="decrease"
                    data-id="{{ $item['id'] }}"
                    aria-label="{{ __('site.decrease_quantity', ['name' => $item['name']]) }}"
                >−</button>
                <span class="cart-quantity-value" aria-label="{{ __('site.quantity') }}" dir="ltr">{{ $item['quantity'] }}</span>
                <button
                    class="cart-quantity-action"
                    type="button"
                    data-cart-action="increase"
                    data-id="{{ $item['id'] }}"
                    aria-label="{{ __('site.increase_quantity', ['name' => $item['name']]) }}"
                >+</button>
                <button
                    class="cart-remove-action"
                    type="button"
                    data-cart-action="remove"
                    data-id="{{ $item['id'] }}"
                    aria-label="{{ __('site.remove_product', ['name' => $item['name']]) }}"
                >
                    <svg class="i"><use href="#i-trash"/></svg>
                </button>
            </div>
        </div>
    </article>
@empty
    <div class="cart-empty">
        <p>{{ __('site.cart_empty') }}</p>
        <a class="link-circle" href="{{ route('shop.index') }}">{{ __('site.shop_all') }}</a>
    </div>
@endforelse
