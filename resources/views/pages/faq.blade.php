@extends('layouts.app')

@section('title', __('site.faq_title').' — '.__('site.brand'))

@section('content')
<section class="info-page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ __('site.breadcrumbs') }}">
            <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ __('site.nav.pages') }}</span>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ __('site.faq_title') }}</span>
        </nav>
        <p class="eyebrow">{{ __('site.faq_label') }}</p>
        <h1 class="h-xl">{{ __('site.faq_title') }}</h1>
        <p class="lead">{{ __('site.faq_intro') }}</p>
    </div>
</section>

<section class="block faq-content">
    <div class="container faq-list">
        @foreach ($faqs as $faq)
            <details class="faq-item" {{ $loop->first ? 'open' : '' }}>
                <summary>
                    <span class="faq-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span>{{ $faq['question'] }}</span>
                </summary>
                <p>{{ $faq['answer'] }}</p>
            </details>
        @endforeach
    </div>
</section>
@endsection
