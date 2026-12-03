@props(['p'])

<article class="product">
    <div class="product-media">
        @if ($p['off'])
            <span class="badge">{{ __('site.off', ['percent' => $p['off']]) }}</span>
        @endif
        <a class="product-link" href="#" aria-label="{{ $p['name'] }}">
            <img src="{{ asset('assets/img/'.$p['img']) }}" alt="{{ $p['name'] }}" loading="lazy">
        </a>
        <button class="add-cart" type="button" data-id="{{ $p['id'] }}">{{ __('site.add_to_cart') }}</button>
    </div>

    <div class="product-info">
        <span class="stars" style="--r: {{ $p['rating'] }}" role="img" aria-label="{{ $p['rating'] }} / 5">★★★★★</span>
        <h3 class="product-name"><a href="#">{{ $p['name'] }}</a></h3>
        <p class="price {{ $p['old_price'] ? 'is-sale' : '' }}">
            <bdi dir="ltr">{{ number_format($p['price'], 2) }}$</bdi>
            @if ($p['old_price'])<del><bdi dir="ltr">{{ number_format($p['old_price'], 2) }}$</bdi></del>@endif
        </p>
    </div>
</article>
