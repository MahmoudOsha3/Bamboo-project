@extends('layouts.app')

@section('title', __('site.contact_title').' — '.__('site.brand'))

@section('content')
<section class="info-page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ __('site.breadcrumbs') }}">
            <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ __('site.contact_title') }}</span>
        </nav>
        <p class="eyebrow">{{ __('site.contact_label') }}</p>
        <h1 class="h-xl">{{ __('site.contact_title') }}</h1>
        <p class="lead">{{ __('site.contact_intro') }}</p>
    </div>
</section>

<section class="block contact-content">
    <div class="container contact-layout">
        <article class="contact-primary">
            <p class="eyebrow">{{ __('site.contact_whatsapp_label') }}</p>
            <h2>{{ __('site.contact_whatsapp_title') }}</h2>
            <p>{{ __('site.contact_whatsapp_text') }}</p>
            <a class="btn-solid" href="https://wa.me/201201955377" target="_blank" rel="noopener noreferrer">
                {{ __('site.contact_whatsapp_action') }}
                <svg class="i i-flip"><use href="#i-arrow"/></svg>
            </a>
            <bdi class="contact-number" dir="ltr">+20 120 195 5377</bdi>
        </article>

        <div class="contact-secondary">
            <article class="contact-card">
                <span class="faq-number">01</span>
                <h2>{{ __('site.contact_faq_title') }}</h2>
                <p>{{ __('site.contact_faq_text') }}</p>
                <a class="link-circle" href="{{ route('pages.faq') }}">
                    {{ __('site.faq_title') }}
                    <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span>
                </a>
            </article>

            <article class="contact-card">
                <span class="faq-number">02</span>
                <h2>{{ __('site.contact_shop_title') }}</h2>
                <p>{{ __('site.contact_shop_text') }}</p>
                <a class="link-circle" href="{{ route('shop.index') }}">
                    {{ __('site.shop_all') }}
                    <span><svg class="i i-flip"><use href="#i-arrow"/></svg></span>
                </a>
            </article>
        </div>
    </div>
</section>
@endsection
