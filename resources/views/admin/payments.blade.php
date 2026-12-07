@extends('layouts.admin')

@section('title', __('site.admin_payments'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_sales_label') }}</p>
            <h1>{{ __('site.admin_payments_title') }}</h1>
            <p>{{ __('site.admin_payments_description') }}</p>
        </div>
        <span class="admin-preview-badge">{{ __('site.admin_preview_badge') }}</span>
    </header>

    <section class="admin-stats-grid admin-orders-stats" aria-label="{{ __('site.admin_payments_summary') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M3 10h18M7 15h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_payments_total') }}</span>
            <strong>{{ count($payments) }}</strong>
            <small>{{ __('site.admin_payments_preview_count_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 12.5 9 17l11-11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_payments_paid') }}</span>
            <strong>{{ $paidCount }}</strong>
            <small>{{ __('site.admin_payments_paid_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 7h18M6 12h5m-5 4h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_payments_paid_total') }}</span>
            <strong>{{ number_format($paidTotal, 2) }} {{ __('site.admin_currency') }}</strong>
            <small>{{ __('site.admin_payments_paid_total_note', ['count' => $paidCount]) }}</small>
        </article>
    </section>

    <section class="admin-section-card admin-orders-card" data-admin-list data-page-size="4">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_payments_list_title') }}</h2>
                <p>{{ __('site.admin_payments_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_payments_search_placeholder') }}" aria-label="{{ __('site.admin_payments_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table admin-orders-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_payments_reference') }}</th>
                        <th>{{ __('site.admin_order_customer') }}</th>
                        <th>{{ __('site.admin_order_number') }}</th>
                        <th>{{ __('site.admin_payments_method') }}</th>
                        <th>{{ __('site.admin_payments_amount') }}</th>
                        <th>{{ __('site.admin_payments_status') }}</th>
                        <th>{{ __('site.admin_categories_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr data-admin-row data-payment-row data-search="{{ $payment['reference'].' '.$payment['number'].' '.$payment['customer'].' '.$payment['email'] }}" data-payment="{{ json_encode($payment, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}">
                            <td><strong class="admin-order-number">{{ $payment['reference'] }}</strong></td>
                            <td>
                                <span class="admin-order-customer">
                                    <strong>{{ $payment['customer'] }}</strong>
                                    <small>{{ $payment['email'] }}</small>
                                </span>
                            </td>
                            <td><strong class="admin-order-number">{{ $payment['number'] }}</strong></td>
                            <td>{{ __('site.admin_payments_method_details.'.$payment['method']) }}</td>
                            <td><strong class="admin-product-price">{{ number_format($payment['amount'], 2) }} {{ __('site.admin_currency') }}</strong></td>
                            <td><span class="admin-order-status is-{{ $payment['status'] }}">{{ __('site.admin_payments_statuses.'.$payment['status']) }}</span></td>
                            <td>
                                <button class="admin-order-details-button" type="button" data-payment-details>
                                    {{ __('site.admin_payments_view_details') }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_payments_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_payments_preview_note') }}</p>
    </section>

    <dialog class="admin-modal admin-order-modal" data-payment-modal aria-labelledby="admin-payment-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_payments_details_title') }}</p>
                <h2 id="admin-payment-modal-title" data-payment-title></h2>
            </div>
            <button class="admin-modal-close" type="button" data-payment-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div class="admin-order-meta">
            <div>
                <small>{{ __('site.admin_order_customer') }}</small>
                <strong data-payment-customer></strong>
                <span data-payment-email></span>
            </div>
            <div>
                <small>{{ __('site.admin_order_number') }}</small>
                <strong data-payment-order></strong>
            </div>
            <div>
                <small>{{ __('site.admin_order_date') }}</small>
                <strong data-payment-date dir="ltr"></strong>
            </div>
            <div>
                <small>{{ __('site.admin_payments_method') }}</small>
                <strong data-payment-method></strong>
                <span data-payment-method-detail></span>
            </div>
            <div>
                <small>{{ __('site.admin_payments_status') }}</small>
                <span class="admin-order-status" data-payment-status></span>
            </div>
            <div>
                <small>{{ __('site.admin_payments_reference') }}</small>
                <strong data-payment-reference dir="ltr"></strong>
            </div>
        </div>

        <h3 class="admin-order-items-heading">{{ __('site.admin_order_items') }}</h3>
        <div class="admin-order-items" data-payment-items></div>
        <div class="admin-order-total">
            <span>{{ __('site.admin_payments_amount') }}</span>
            <strong data-payment-amount></strong>
        </div>
        <p class="admin-modal-preview-note">{{ __('site.admin_payments_details_preview_note') }}</p>
        <div class="admin-modal-actions">
            <button class="admin-primary-button" type="button" data-payment-close>{{ __('site.close') }}</button>
        </div>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function () {
            var modal = document.querySelector('[data-payment-modal]');
            var title = document.querySelector('[data-payment-title]');
            var customer = document.querySelector('[data-payment-customer]');
            var email = document.querySelector('[data-payment-email]');
            var orderNumber = document.querySelector('[data-payment-order]');
            var date = document.querySelector('[data-payment-date]');
            var method = document.querySelector('[data-payment-method]');
            var methodDetail = document.querySelector('[data-payment-method-detail]');
            var status = document.querySelector('[data-payment-status]');
            var reference = document.querySelector('[data-payment-reference]');
            var itemsContainer = document.querySelector('[data-payment-items]');
            var amount = document.querySelector('[data-payment-amount]');
            var locale = @json(app()->getLocale());
            var currency = @json(__('site.admin_currency'));
            var methodLabels = @json(__('site.admin_payments_method_details'));
            var statusLabels = @json(__('site.admin_payments_statuses'));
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

            document.querySelectorAll('[data-payment-details]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var payment = JSON.parse(button.closest('[data-payment-row]').dataset.payment);

                    title.textContent = payment.reference;
                    customer.textContent = payment.customer;
                    email.textContent = payment.email;
                    orderNumber.textContent = payment.number;
                    date.textContent = formatDate(payment.date);
                    method.textContent = methodLabels[payment.method];
                    methodDetail.textContent = payment.method_detail || '';
                    methodDetail.hidden = !payment.method_detail;
                    status.className = 'admin-order-status is-' + payment.status;
                    status.textContent = statusLabels[payment.status];
                    reference.textContent = payment.reference;
                    amount.textContent = formatMoney(payment.amount);
                    itemsContainer.replaceChildren.apply(itemsContainer, payment.items.map(renderItem));
                    modal.showModal();
                });
            });

            document.querySelectorAll('[data-payment-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    modal.close();
                });
            });
        })();
    </script>
@endpush
