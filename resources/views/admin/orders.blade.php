@extends('layouts.admin')

@section('title', __('site.admin_orders'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_sales_label') }}</p>
            <h1>{{ __('site.admin_orders_title') }}</h1>
            <p>{{ __('site.admin_orders_description') }}</p>
        </div>
        <span class="admin-preview-badge">{{ __('site.admin_preview_badge') }}</span>
    </header>

    <section class="admin-stats-grid admin-orders-stats" aria-label="{{ __('site.admin_orders_summary') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 7.5h16v13H4zM8 7.5V5a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_orders_total') }}</span>
            <strong>{{ count($orders) }}</strong>
            <small>{{ __('site.admin_orders_preview_count_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_orders_pending') }}</span>
            <strong>{{ $pendingCount }}</strong>
            <small>{{ __('site.admin_orders_pending_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 12.5 9 17l11-11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_orders_completed_total') }}</span>
            <strong>{{ number_format($completedTotal, 2) }} {{ __('site.admin_currency') }}</strong>
            <small>{{ __('site.admin_orders_completed_note', ['count' => $completedCount]) }}</small>
        </article>
    </section>

    <section class="admin-section-card admin-orders-card" data-admin-list data-page-size="4">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_orders_list_title') }}</h2>
                <p>{{ __('site.admin_orders_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_orders_search_placeholder') }}" aria-label="{{ __('site.admin_orders_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table admin-orders-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_order_number') }}</th>
                        <th>{{ __('site.admin_order_customer') }}</th>
                        <th>{{ __('site.admin_order_date') }}</th>
                        <th>{{ __('site.admin_order_items') }}</th>
                        <th>{{ __('site.admin_order_total') }}</th>
                        <th>{{ __('site.admin_order_status') }}</th>
                        <th>{{ __('site.admin_categories_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr data-admin-row data-order-row data-search="{{ $order['number'].' '.$order['customer'].' '.$order['email'] }}" data-order="{{ json_encode($order, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}">
                            <td><strong class="admin-order-number">{{ $order['number'] }}</strong></td>
                            <td>
                                <span class="admin-order-customer">
                                    <strong>{{ $order['customer'] }}</strong>
                                    <small>{{ $order['email'] }}</small>
                                </span>
                            </td>
                            <td dir="ltr">{{ date('d/m/Y', strtotime($order['date'])) }}</td>
                            <td>{{ trans_choice('site.admin_order_item_count', $order['item_count']) }}</td>
                            <td><strong class="admin-product-price">{{ number_format($order['total'], 2) }} {{ __('site.admin_currency') }}</strong></td>
                            <td><span class="admin-order-status is-{{ $order['status'] }}">{{ __('site.admin_order_statuses.'.$order['status']) }}</span></td>
                            <td>
                                <button class="admin-order-details-button" type="button" data-order-details>
                                    {{ __('site.admin_order_view_details') }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_orders_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_orders_preview_note') }}</p>
    </section>

    <dialog class="admin-modal admin-order-modal" data-order-modal aria-labelledby="admin-order-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_order_details_label') }}</p>
                <h2 id="admin-order-modal-title" data-order-title></h2>
            </div>
            <button class="admin-modal-close" type="button" data-order-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div class="admin-order-meta">
            <div>
                <small>{{ __('site.admin_order_customer') }}</small>
                <strong data-order-customer></strong>
                <span data-order-email></span>
            </div>
            <div>
                <small>{{ __('site.admin_order_date') }}</small>
                <strong data-order-date dir="ltr"></strong>
            </div>
            <div>
                <small>{{ __('site.admin_order_status') }}</small>
                <span class="admin-order-status" data-order-status></span>
            </div>
        </div>

        <h3 class="admin-order-items-heading">{{ __('site.admin_order_items') }}</h3>
        <div class="admin-order-items" data-order-items></div>

        <div class="admin-order-total">
            <span>{{ __('site.admin_order_total') }}</span>
            <strong data-order-total></strong>
        </div>
        <p class="admin-modal-preview-note">{{ __('site.admin_orders_details_preview_note') }}</p>
        <div class="admin-modal-actions">
            <button class="admin-primary-button" type="button" data-order-close>{{ __('site.close') }}</button>
        </div>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function () {
            var modal = document.querySelector('[data-order-modal]');
            var title = document.querySelector('[data-order-title]');
            var customer = document.querySelector('[data-order-customer]');
            var email = document.querySelector('[data-order-email]');
            var date = document.querySelector('[data-order-date]');
            var status = document.querySelector('[data-order-status]');
            var itemsContainer = document.querySelector('[data-order-items]');
            var total = document.querySelector('[data-order-total]');
            var locale = @json(app()->getLocale());
            var currency = @json(__('site.admin_currency'));
            var statusLabels = @json(__('site.admin_order_statuses'));
            var imageBaseUrl = @json(asset('assets/img'));

            function formatMoney(value) {
                return Number(value).toFixed(2) + ' ' + currency;
            }

            function formatDate(value) {
                return new Intl.DateTimeFormat(locale === 'ar' ? 'ar-EG' : 'en-US', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                }).format(new Date(value + 'T00:00:00'));
            }

            function renderItem(item) {
                var row = document.createElement('div');
                var product = document.createElement('span');
                var image = document.createElement('img');
                var name = document.createElement('strong');
                var quantity = document.createElement('span');
                var unitPrice = document.createElement('span');
                var lineTotal = document.createElement('strong');

                row.className = 'admin-order-item';
                product.className = 'admin-order-item-product';
                image.src = imageBaseUrl + '/' + encodeURIComponent(item.image);
                image.alt = '';
                name.textContent = item.name;
                product.append(image, name);
                quantity.textContent = item.quantity + ' ×';
                unitPrice.textContent = formatMoney(item.unit_price);
                lineTotal.textContent = formatMoney(item.line_total);
                row.append(product, quantity, unitPrice, lineTotal);

                return row;
            }

            document.querySelectorAll('[data-order-details]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var order = JSON.parse(button.closest('[data-order-row]').dataset.order);

                    title.textContent = order.number;
                    customer.textContent = order.customer;
                    email.textContent = order.email;
                    date.textContent = formatDate(order.date);
                    status.className = 'admin-order-status is-' + order.status;
                    status.textContent = statusLabels[order.status];
                    total.textContent = formatMoney(order.total);
                    itemsContainer.replaceChildren.apply(itemsContainer, order.items.map(renderItem));
                    modal.showModal();
                });
            });

            document.querySelectorAll('[data-order-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    modal.close();
                });
            });
        })();
    </script>
@endpush
