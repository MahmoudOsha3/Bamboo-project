@extends('layouts.app')

@section('title', __('site.shop_title').' — '.__('site.brand'))

@section('content')
<section class="shop-hero">
    <div class="container shop-hero-layout">
        <div class="shop-hero-copy">
            <nav class="breadcrumbs" aria-label="{{ __('site.breadcrumbs') }}">
                <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ __('site.nav.shop') }}</span>
            </nav>
            <p class="eyebrow">{{ __('site.shop_label') }}</p>
            <h1 class="shop-title">{{ __('site.shop_title') }}</h1>
            <p class="shop-intro">{{ __('site.shop_intro') }}</p>
        </div>
        <div class="shop-hero-art">
            <img src="{{ asset('assets/img/hero.jpg') }}" alt="" fetchpriority="high">
            <span>{{ __('site.handcrafted') }}</span>
        </div>
    </div>
</section>

<section class="shop-catalog block" data-shop>
    <div class="container">
        <div class="shop-controls">
            <label class="shop-field shop-search">
                <span>{{ __('site.search_products') }}</span>
                <input type="search" data-shop-search placeholder="{{ __('site.search_placeholder') }}" autocomplete="off">
            </label>

            <label class="shop-field">
                <span>{{ __('site.filter_category') }}</span>
                <select data-shop-category>
                    @foreach (__('site.shop_categories') as $category => $label)
                        <option value="{{ $category }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="shop-field">
                <span>{{ __('site.sort_products') }}</span>
                <select data-shop-sort>
                    <option value="featured">{{ __('site.sort_featured') }}</option>
                    <option value="price-asc">{{ __('site.sort_price_low') }}</option>
                    <option value="price-desc">{{ __('site.sort_price_high') }}</option>
                    <option value="rating">{{ __('site.sort_rating') }}</option>
                </select>
            </label>
        </div>

        <div class="shop-filter-row">
            <label class="shop-price-filter">
                <span>{{ __('site.price_limit') }}</span>
                <input type="range" min="0" max="{{ $priceLimit }}" value="{{ $priceLimit }}" step="1" data-shop-price>
                <output data-shop-price-output>{{ number_format($priceLimit, 2) }}$</output>
            </label>
            <label class="shop-sale-filter">
                <input type="checkbox" data-shop-sale>
                <span>{{ __('site.discounted_only') }}</span>
            </label>
            <p class="shop-count" data-shop-count data-count-template="{{ __('site.products_count', ['count' => ':count', 'total' => ':total']) }}" aria-live="polite">
                {{ __('site.products_count', ['count' => count($products), 'total' => count($products)]) }}
            </p>
        </div>

        <div class="product-grid shop-grid" data-shop-grid>
            @foreach ($products as $p)
                <x-product-card :p="$p"/>
            @endforeach
        </div>

        <p class="shop-empty" data-shop-empty hidden>{{ __('site.no_products_found') }}</p>
    </div>
</section>
@endsection
