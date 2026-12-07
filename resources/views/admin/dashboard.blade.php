@extends('layouts.admin')

@section('title', __('site.admin_dashboard'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_overview_label') }}</p>
            <h1>{{ __('site.admin_dashboard_title') }}</h1>
            <p>{{ __('site.admin_dashboard_description') }}</p>
        </div>
        <span class="admin-preview-badge">{{ __('site.admin_preview_badge') }}</span>
    </header>

    <section class="admin-stats-grid" aria-label="{{ __('site.admin_stats_label') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m4 8 8-4 8 4-8 4-8-4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="m4 12 8 4 8-4M4 16l8 4 8-4" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_stat_products') }}</span>
            <strong>{{ $productCount }}</strong>
            <small>{{ __('site.admin_stat_products_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 5.5h16M4 12h16M4 18.5h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="7" cy="5.5" r="1.5" fill="currentColor"/>
                    <circle cx="7" cy="12" r="1.5" fill="currentColor"/>
                    <circle cx="7" cy="18.5" r="1.5" fill="currentColor"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_stat_categories') }}</span>
            <strong>{{ $categoryCount }}</strong>
            <small>{{ __('site.admin_stat_categories_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7.5h16v13H4zM8 7.5V5a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_stat_orders') }}</span>
            <strong>{{ $orderCount }}</strong>
            <small>{{ __('site.admin_stat_orders_note') }}</small>
        </article>
    </section>

    <section class="admin-section-card">
        <div class="admin-section-heading">
            <div>
                <h2>{{ __('site.admin_quick_links_title') }}</h2>
                <p>{{ __('site.admin_quick_links_description') }}</p>
            </div>
        </div>
        <div class="admin-quick-links">
            <a class="admin-quick-link" href="{{ route('admin.categories') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 5.5h16M4 12h16M4 18.5h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="7" cy="5.5" r="1.5" fill="currentColor"/>
                        <circle cx="7" cy="12" r="1.5" fill="currentColor"/>
                        <circle cx="7" cy="18.5" r="1.5" fill="currentColor"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_categories') }}</strong>
                    <small>{{ __('site.admin_quick_categories_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.products') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m4 8 8-4 8 4-8 4-8-4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="m4 12 8 4 8-4M4 16l8 4 8-4" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_products') }}</strong>
                    <small>{{ __('site.admin_quick_products_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.orders') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7.5h16v13H4zM8 7.5V5a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_orders') }}</strong>
                    <small>{{ __('site.admin_quick_orders_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.shipping') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <circle cx="7.5" cy="18" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="17.5" cy="18" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_shipping') }}</strong>
                    <small>{{ __('site.admin_quick_shipping_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.payments') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 10h18M7 15h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_payments') }}</strong>
                    <small>{{ __('site.admin_quick_payments_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.roles') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 20v-1.5a6 6 0 0 1 12 0V20M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3 4.5V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_roles') }}</strong>
                    <small>{{ __('site.admin_quick_roles_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.settings') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="m19.4 15 .1.1a1.8 1.8 0 1 1-2.5 2.5l-.1-.1a1.8 1.8 0 0 0-3 .9v.2a1.8 1.8 0 1 1-3.6 0v-.2a1.8 1.8 0 0 0-3-.9l-.1.1a1.8 1.8 0 1 1-2.5-2.5l.1-.1a1.8 1.8 0 0 0-.9-3H3.7a1.8 1.8 0 1 1 0-3.6h.2a1.8 1.8 0 0 0 .9-3l-.1-.1a1.8 1.8 0 1 1 2.5-2.5l.1.1a1.8 1.8 0 0 0 3-.9v-.2a1.8 1.8 0 1 1 3.6 0v.2a1.8 1.8 0 0 0 3 .9l.1-.1a1.8 1.8 0 1 1 2.5 2.5l-.1.1a1.8 1.8 0 0 0 .9 3h.2a1.8 1.8 0 1 1 0 3.6h-.2a1.8 1.8 0 0 0-.9 3Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_settings') }}</strong>
                    <small>{{ __('site.admin_quick_settings_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a class="admin-quick-link" href="{{ route('admin.admins') }}">
                <span class="admin-quick-link-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 20v-1.5a6 6 0 0 1 12 0V20M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3 4.5V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M19 3v4m-2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <strong>{{ __('site.admin_admins') }}</strong>
                    <small>{{ __('site.admin_quick_admins_note') }}</small>
                </span>
                <svg class="admin-quick-link-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </section>
@endsection
