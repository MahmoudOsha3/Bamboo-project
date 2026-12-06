@extends('layouts.app')

@section('title', __('site.brand').' — '.__('site.hero_title'))

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero" id="hero">
    <div class="hero-slides">
        @foreach (range(1, 3) as $i)
            <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}" style="background-image:url('{{ asset('assets/img/hero.jpg') }}')">
                <div class="container hero-content">
                    <p class="eyebrow">{{ __('site.hero_label') }}</p>
                    <h1 class="hero-title">{{ __('site.hero_title') }}</h1>
                    <p class="hero-sub">{{ __('site.hero_sub') }}</p>
                    <a class="btn" href="{{ route('shop.index') }}">{{ __('site.view_all') }} <svg class="i i-flip"><use href="#i-arrow"/></svg></a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="hero-dots" role="tablist">
        @foreach (range(1, 3) as $i)
            <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" data-slide="{{ $loop->index }}" aria-label="Slide {{ $i }}"></button>
        @endforeach
    </div>
</section>

{{-- ============ BRANDS ============ --}}
<section class="brands">
    <div class="container">
        <div class="brands-track">
            @foreach ($data['brands'] as $n)
                <div class="brand"><img src="{{ asset("assets/img/brand-$n.png") }}" alt="" loading="lazy"></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ WHAT WE DO ============ --}}
<section class="what soft">
    <img class="leaf" src="{{ asset('assets/img/leaf.png') }}" alt="" loading="lazy">
    <div class="container">
        <header class="section-center">
            <p class="eyebrow">{{ __('site.what_label') }}</p>
            <h2 class="h-xl">{{ __('site.what_title') }}</h2>
            <p class="lead">{{ __('site.what_text') }}</p>
        </header>

        <div class="features">
            @foreach ($data['features'] as $f)
                <div class="feature">
                    <img src="{{ asset('assets/img/'.$f['icon']) }}" alt="" loading="lazy">
                    <h3>{{ $f['title'] }}</h3>
                    <p>{{ $f['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="center"><a class="btn btn-wide" href="{{ route('shop.index', ['category' => 'bamboo']) }}">{{ __('site.see_all_bamboo') }} <svg class="i i-flip"><use href="#i-arrow"/></svg></a></div>
    </div>
</section>

{{-- ============ BESTSELLERS ============ --}}
<section class="block products-block">
    <div class="container">
        <div class="section-head">
            <h2 class="h-lg">{{ __('site.bestsellers') }}</h2>
            <a class="link-circle only-desktop" href="{{ route('shop.index') }}">{{ __('site.shop_all') }} <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span></a>
        </div>
        <div class="product-grid">
            @foreach ($data['bestsellers'] as $p)
                <x-product-card :p="$p"/>
            @endforeach
        </div>
        <div class="center only-mobile"><a class="link-circle" href="{{ route('shop.index') }}">{{ __('site.shop_all') }} <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span></a></div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="block testimonials">
    <div class="container container-wide">
        <header class="section-center">
            <p class="eyebrow">{{ __('site.test_label') }}</p>
            <h2 class="h-xl">{{ __('site.test_title') }}</h2>
        </header>

        <div class="testi-grid">
            @foreach ($data['testimonials'] as $t)
                <article class="testi">
                    <img src="{{ asset('assets/img/'.$t['img']) }}" alt="" loading="lazy">
                    <div class="testi-body">
                        <span class="stars stars-gold" aria-hidden="true">★★★★★</span>
                        <h3>{{ $t['title'] }}</h3>
                        <blockquote>“{{ $t['text'] }}”</blockquote>
                        <footer>
                            <strong>{{ $t['author'] }}</strong>
                            <span class="verified"><svg class="i i-sm"><use href="#i-check"/></svg> {{ __('site.verified') }}</span>
                        </footer>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ POPULAR ============ --}}
<section class="block products-block popular">
    <div class="container">
        <div class="section-head">
            <h2 class="h-lg">{{ __('site.popular') }}</h2>
            <a class="link-circle only-desktop" href="{{ route('shop.index') }}">{{ __('site.shop_all') }} <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span></a>
        </div>
        <div class="product-grid">
            @foreach ($data['popular'] as $p)
                <x-product-card :p="$p"/>
            @endforeach
        </div>
        <div class="center only-mobile"><a class="link-circle" href="{{ route('shop.index') }}">{{ __('site.shop_all') }} <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span></a></div>
    </div>
</section>

{{-- ============ PROCESS ============ --}}
<section class="block process">
    <div class="container">
        <header class="section-center">
            <p class="eyebrow">{{ __('site.why_label') }}</p>
            <h2 class="h-xl">{{ __('site.process_title') }}</h2>
        </header>
        <div class="process-grid">
            @foreach ($data['process'] as $s)
                <div class="step">
                    <img src="{{ asset('assets/img/'.$s['img']) }}" alt="{{ $s['title'] }}" loading="lazy">
                    <h3>{{ $s['title'] }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ NEWSLETTER ============ --}}
<section class="newsletter">
    <div class="nl-image" style="background-image:url('{{ asset('assets/img/newsletter.jpg') }}')"></div>
    <div class="nl-panel">
        <div class="nl-inner">
            <p class="eyebrow eyebrow-light">{{ __('site.nl_label') }}</p>
            <h2 class="nl-title">{{ __('site.nl_title') }}</h2>

            <form class="nl-form" id="newsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST" novalidate>
                @csrf
                <input type="email" name="email" placeholder="{{ __('site.nl_placeholder') }}" autocomplete="email" required aria-label="{{ __('site.nl_placeholder') }}">
                <button type="submit" class="btn-solid">{{ __('site.nl_button') }} <svg class="i i-flip"><use href="#i-arrow"/></svg></button>
            </form>
            <p class="nl-msg" id="nlMsg" aria-live="polite"></p>
            <p class="nl-note">{{ __('site.nl_note') }}</p>
        </div>
    </div>
</section>

{{-- ============ JOURNAL ============ --}}
<section class="block journal">
    <div class="container">
        <header class="section-center">
            <p class="eyebrow">{{ __('site.why_label') }}</p>
            <h2 class="h-xl">{{ __('site.journal_title') }}</h2>
        </header>

        <div class="posts">
            @foreach ($data['posts'] as $post)
                <article class="post">
                    <a class="post-img" href="#"><img src="{{ asset('assets/img/'.$post['img']) }}" alt="{{ $post['title'] }}" loading="lazy"></a>
                    <div class="post-meta">
                        <span>{{ $post['cat'] }}</span><span>{{ __('site.date') }}</span><span>{{ __('site.post_by') }} <b>{{ __('site.admin') }}</b></span>
                    </div>
                    <h3 class="post-title"><a href="#">{{ $post['title'] }}</a></h3>
                    <p class="post-excerpt">{{ __('site.excerpt') }}</p>
                    <a class="link-circle small" href="#">{{ __('site.read_more') }} <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span></a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FOLLOW US ============ --}}
<section class="follow">
    <div class="container container-wide">
        <header class="section-center tight">
            <h2 class="h-lg">{{ __('site.follow_title') }}</h2>
            <a class="handle" href="#" dir="ltr">@@carafity_handmade_shop</a>
        </header>
        <div class="insta-grid">
            @foreach ($data['instagram'] as $n)
                <a href="#"><img src="{{ asset("assets/img/insta-$n.jpg") }}" alt="" loading="lazy"></a>
            @endforeach
        </div>
    </div>
</section>

@endsection
