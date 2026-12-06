@extends('layouts.app')

@section('title', $product['name'].' — '.__('site.brand'))

@section('content')
<section class="product-detail block">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ __('site.breadcrumbs') }}">
            <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('shop.index') }}">{{ __('site.nav.shop') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $product['name'] }}</span>
        </nav>

        <div class="product-detail-layout">
            <div class="product-gallery-column">
                <div
                    class="product-detail-image product-gallery"
                    data-gallery-images='@json(array_map(fn ($image) => asset("assets/img/".$image), $gallery))'
                    data-gallery-index="0"
                >
                    @if ($product['off'])
                        <span class="badge">{{ __('site.off', ['percent' => $product['off']]) }}</span>
                    @endif
                    <img
                        class="product-gallery-main"
                        id="productGalleryMain"
                        src="{{ asset('assets/img/'.$gallery[0]) }}"
                        alt="{{ $product['name'] }}"
                    >
                    <button class="product-gallery-control product-gallery-prev" type="button" data-gallery-step="-1" aria-label="{{ __('site.previous_image') }}">
                        <svg class="i i-flip"><use href="#i-chev-left"/></svg>
                    </button>
                    <button class="product-gallery-control product-gallery-next" type="button" data-gallery-step="1" aria-label="{{ __('site.next_image') }}">
                        <svg class="i i-flip"><use href="#i-chev-right"/></svg>
                    </button>
                    <span class="product-gallery-counter" id="productGalleryCounter" aria-live="polite" dir="ltr">1 / {{ count($gallery) }}</span>
                    <span class="product-image-note">{{ __('site.handcrafted') }}</span>
                </div>
            </div>

            <div class="product-detail-info">
                <p class="eyebrow">{{ __('site.product_detail_label') }}</p>
                <h1 class="product-detail-title">{{ $product['name'] }}</h1>

                <div class="product-detail-rating">
                    <span class="stars" style="--r: {{ $product['rating'] }}" role="img" aria-label="{{ $product['rating'] }} / 5">★★★★★</span>
                    <span>{{ number_format($product['rating'], 1) }} / 5</span>
                </div>

                <p class="price product-detail-price {{ $product['old_price'] ? 'is-sale' : '' }}">
                    <bdi dir="ltr">{{ number_format($product['price'], 2) }}$</bdi>
                    @if ($product['old_price'])
                        <del><bdi dir="ltr">{{ number_format($product['old_price'], 2) }}$</bdi></del>
                    @endif
                </p>

                <p class="product-detail-description">{{ $product['description'] }}</p>

                <dl class="product-specs">
                    <div><dt>{{ __('site.material') }}</dt><dd>{{ $product['material'] }}</dd></div>
                    <div><dt>{{ __('site.dimensions') }}</dt><dd>{{ $product['dimensions'] }}</dd></div>
                    <div><dt>{{ __('site.care') }}</dt><dd>{{ $product['care'] }}</dd></div>
                </dl>

                <button class="btn-solid product-detail-cart add-cart" type="button" data-id="{{ $product['id'] }}">
                    {{ __('site.add_to_cart') }}
                    <svg class="i i-flip"><use href="#i-arrow"/></svg>
                </button>
                <p class="product-detail-note">{{ __('site.product_shipping_note') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="block related-products">
    <div class="container">
        <div class="section-head">
            <h2 class="h-lg">{{ __('site.related_products') }}</h2>
        </div>
        <div class="product-grid">
            @foreach ($relatedProducts as $p)
                <x-product-card :p="$p"/>
            @endforeach
        </div>
    </div>
</section>
@endsection
