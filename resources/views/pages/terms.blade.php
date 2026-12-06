@extends('layouts.app')

@section('title', __('site.terms_title').' — '.__('site.brand'))

@section('content')
<section class="info-page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ __('site.breadcrumbs') }}">
            <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ __('site.nav.pages') }}</span>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ __('site.terms_title') }}</span>
        </nav>
        <p class="eyebrow">{{ __('site.terms_label') }}</p>
        <h1 class="h-xl">{{ __('site.terms_title') }}</h1>
        <p class="lead">{{ __('site.terms_intro') }}</p>
    </div>
</section>

<section class="block terms-content">
    <div class="container">
        <p class="terms-notice">{{ __('site.terms_notice') }}</p>
        <div class="terms-list">
            @foreach ($terms as $section)
                <article class="terms-item">
                    <span class="faq-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <h2>{{ $section['title'] }}</h2>
                        <p>{{ $section['body'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
