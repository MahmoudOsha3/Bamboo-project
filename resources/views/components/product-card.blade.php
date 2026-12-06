@props(['p'])

<article
    class="product"
    data-product-card
    data-product-id="{{ $p['id'] }}"
    data-category="{{ $p['category'] }}"
    data-search="{{ $p['name'].' '.$p['description'].' '.$p['category_name'] }}"
    data-price="{{ $p['price'] }}"
    data-rating="{{ $p['rating'] }}"
    data-discount="{{ $p['off'] ? '1' : '0' }}"
>
    <div class="product-media">
        @if ($p['off'])
            <span class="badge">{{ __('site.off', ['percent' => $p['off']]) }}</span>
        @endif
        <a class="product-link" href="{{ route('products.show', $p['id']) }}" aria-label="{{ $p['name'] }}">
            <img src="{{ asset('assets/img/'.$p['img']) }}" alt="{{ $p['name'] }}" loading="lazy">
        </a>
        <button class="add-cart" type="button" data-id="{{ $p['id'] }}">{{ __('site.add_to_cart') }}</button>
    </div>

    <div class="product-info">
        <span class="stars" style="--r: {{ $p['rating'] }}" role="img" aria-label="{{ $p['rating'] }} / 5">★★★★★</span>
        <h3 class="product-name"><a href="{{ route('products.show', $p['id']) }}">{{ $p['name'] }}</a></h3>
        <p class="price {{ $p['old_price'] ? 'is-sale' : '' }}">
            <bdi dir="ltr">{{ number_format($p['price'], 2) }}$</bdi>
            @if ($p['old_price'])<del><bdi dir="ltr">{{ number_format($p['old_price'], 2) }}$</bdi></del>@endif
        </p>
    </div>
</article>
