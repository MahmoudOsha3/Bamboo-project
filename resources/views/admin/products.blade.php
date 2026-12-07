@extends('layouts.admin')

@section('title', __('site.admin_products'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_catalog_label') }}</p>
            <h1>{{ __('site.admin_products_title') }}</h1>
            <p>{{ __('site.admin_products_description') }}</p>
        </div>
        <button class="admin-primary-button" type="button" data-product-create>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            {{ __('site.admin_products_add') }}
        </button>
    </header>

    <section class="admin-category-summary">
        <span class="admin-summary-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="m4 8 8-4 8 4-8 4-8-4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="m4 12 8 4 8-4M4 16l8 4 8-4" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
        </span>
        <span>
            <strong data-product-count data-template="{{ __('site.admin_products_count', ['count' => ':count']) }}">{{ __('site.admin_products_count', ['count' => count($products)]) }}</strong>
            <small>{{ __('site.admin_products_data_note') }}</small>
        </span>
    </section>

    <section class="admin-section-card admin-category-card" data-admin-list data-page-size="4">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_products_list_title') }}</h2>
                <p>{{ __('site.admin_products_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_products_search_placeholder') }}" aria-label="{{ __('site.admin_products_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table admin-products-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_products_name') }}</th>
                        <th>{{ __('site.admin_products_category') }}</th>
                        <th>{{ __('site.admin_products_price') }}</th>
                        <th>{{ __('site.admin_products_status') }}</th>
                        <th>{{ __('site.admin_categories_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr data-admin-row data-product-row data-name="{{ $product['name'] }}" data-name-ar="{{ $product['name_ar'] }}" data-name-en="{{ $product['name_en'] }}" data-search="{{ $product['name_ar'].' '.$product['name_en'] }}" data-category="{{ $product['category'] }}" data-price="{{ $product['price'] }}" data-image="{{ $product['img'] }}">
                            <td>
                                <span class="admin-product-name">
                                    <img src="{{ asset('assets/img/'.$product['img']) }}" alt="" loading="lazy">
                                    <strong>{{ $product['name'] }}</strong>
                                </span>
                            </td>
                            <td><span class="admin-product-category">{{ $product['category_name'] }}</span></td>
                            <td><strong class="admin-product-price">{{ number_format($product['price'], 2) }} {{ __('site.admin_currency') }}</strong></td>
                            <td><span class="admin-status">{{ __('site.admin_products_active') }}</span></td>
                            <td>
                                <div class="admin-table-actions">
                                    <button class="admin-table-action" type="button" data-product-edit aria-label="{{ __('site.admin_categories_edit') }}: {{ $product['name'] }}">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="m14 5 5 5M4 20l4.3-1 10.4-10.4a2.1 2.1 0 0 0-3-3L5.3 16 4 20Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        {{ __('site.admin_categories_edit') }}
                                    </button>
                                    <button class="admin-table-action is-danger" type="button" data-product-delete aria-label="{{ __('site.admin_delete_product') }}: {{ $product['name'] }}">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        {{ __('site.admin_delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_products_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_products_actions_note') }}</p>
    </section>

    <dialog class="admin-modal" data-product-modal aria-labelledby="admin-product-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_products') }}</p>
                <h2 id="admin-product-modal-title" data-product-modal-title>{{ __('site.admin_products_add') }}</h2>
            </div>
            <button class="admin-modal-close" type="button" data-product-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <p class="admin-modal-description">{{ __('site.admin_products_modal_description') }}</p>
        <form method="dialog" data-product-form>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_products_name_ar') }}</span>
                <input type="text" name="name_ar" required maxlength="120" autocomplete="off" dir="rtl" data-product-name-ar>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_products_name_en') }}</span>
                <input type="text" name="name_en" required maxlength="120" autocomplete="off" dir="ltr" data-product-name-en>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_products_category') }}</span>
                <select name="category" required data-product-category>
                    @foreach ($categoryOptions as $category)
                        <option value="{{ $category['slug'] }}">{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_products_price') }}</span>
                <input type="number" name="price" required min="0" step="0.01" inputmode="decimal" data-product-price>
            </label>
            <p class="admin-modal-preview-note">{{ __('site.admin_products_modal_preview_note') }}</p>
            <div class="admin-modal-actions">
                <button class="admin-modal-cancel" type="button" data-product-close>{{ __('site.admin_cancel') }}</button>
                <button class="admin-primary-button" type="submit">{{ __('site.admin_save') }}</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-modal', [
        'title' => __('site.admin_delete_product_title'),
        'prompt' => __('site.admin_delete_product_prompt', ['name' => ':name']),
    ])
    <p class="admin-toast" data-admin-toast role="status" aria-live="polite" hidden></p>
@endsection

@push('scripts')
    <script>
        (function () {
            var tableBody = document.querySelector('.admin-products-table tbody');
            var rows = Array.from(tableBody.querySelectorAll('[data-product-row]'));
            var modal = document.querySelector('[data-product-modal]');
            var deleteModal = document.querySelector('[data-delete-modal]');
            var form = document.querySelector('[data-product-form]');
            var nameArInput = document.querySelector('[data-product-name-ar]');
            var nameEnInput = document.querySelector('[data-product-name-en]');
            var categoryInput = document.querySelector('[data-product-category]');
            var priceInput = document.querySelector('[data-product-price]');
            var modalTitle = document.querySelector('[data-product-modal-title]');
            var countLabel = document.querySelector('[data-product-count]');
            var deletePrompt = document.querySelector('[data-delete-prompt]');
            var toast = document.querySelector('[data-admin-toast]');
            var activeRow = null;
            var rowToDelete = null;
            var toastTimer;
            var locale = @json(app()->getLocale());

            function displayName(nameAr, nameEn) {
                return locale === 'ar' ? nameAr : nameEn;
            }

            function updateProductCount() {
                countLabel.textContent = countLabel.dataset.template.replace(':count', rows.length);
            }

            function showToast(message) {
                toast.textContent = message;
                toast.hidden = false;
                toast.classList.add('is-visible');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(function () {
                    toast.classList.remove('is-visible');
                    toast.hidden = true;
                }, 3200);
            }

            function openModal(row) {
                activeRow = row;
                form.reset();

                if (row) {
                    nameArInput.value = row.dataset.nameAr;
                    nameEnInput.value = row.dataset.nameEn;
                    categoryInput.value = row.dataset.category;
                    priceInput.value = row.dataset.price;
                    modalTitle.textContent = @json(__('site.admin_products_edit'));
                } else {
                    modalTitle.textContent = @json(__('site.admin_products_add'));
                }

                modal.showModal();
                nameArInput.focus();
            }

            function makeProductRow(nameAr, nameEn, category, price) {
                var row = document.createElement('tr');
                var nameCell = document.createElement('td');
                var productName = document.createElement('span');
                var placeholder = document.createElement('span');
                var label = document.createElement('strong');
                var categoryCell = document.createElement('td');
                var categoryLabel = document.createElement('span');
                var priceCell = document.createElement('td');
                var priceLabel = document.createElement('strong');
                var statusCell = document.createElement('td');
                var status = document.createElement('span');
                var actionsCell = document.createElement('td');
                var actions = document.createElement('div');
                var edit = document.createElement('button');
                var remove = document.createElement('button');
                var categoryName = categoryInput.options[categoryInput.selectedIndex].text;
                var name = displayName(nameAr, nameEn);

                row.setAttribute('data-admin-row', '');
                row.setAttribute('data-product-row', '');
                row.dataset.name = name;
                row.dataset.nameAr = nameAr;
                row.dataset.nameEn = nameEn;
                row.dataset.search = nameAr + ' ' + nameEn;
                row.dataset.category = category;
                row.dataset.price = price;
                productName.className = 'admin-product-name';
                placeholder.className = 'admin-product-placeholder';
                placeholder.textContent = Array.from(name)[0];
                label.textContent = name;
                productName.append(placeholder, label);
                nameCell.appendChild(productName);
                categoryLabel.className = 'admin-product-category';
                categoryLabel.textContent = categoryName;
                categoryCell.appendChild(categoryLabel);
                priceLabel.className = 'admin-product-price';
                priceLabel.textContent = Number(price).toFixed(2) + ' ' + @json(__('site.admin_currency'));
                priceCell.appendChild(priceLabel);
                status.className = 'admin-status';
                status.textContent = @json(__('site.admin_products_active'));
                statusCell.appendChild(status);
                actions.className = 'admin-table-actions';
                edit.type = remove.type = 'button';
                edit.className = remove.className = 'admin-table-action';
                remove.classList.add('is-danger');
                edit.setAttribute('data-product-edit', '');
                remove.setAttribute('data-product-delete', '');
                edit.setAttribute('aria-label', @json(__('site.admin_categories_edit')) + ': ' + name);
                remove.setAttribute('aria-label', @json(__('site.admin_delete_product')) + ': ' + name);
                edit.textContent = @json(__('site.admin_categories_edit'));
                remove.textContent = @json(__('site.admin_delete'));
                actions.append(edit, remove);
                actionsCell.appendChild(actions);
                row.append(nameCell, categoryCell, priceCell, statusCell, actionsCell);

                return row;
            }

            document.querySelector('[data-product-create]').addEventListener('click', function () {
                openModal(null);
            });

            tableBody.addEventListener('click', function (event) {
                var editButton = event.target.closest('[data-product-edit]');
                var deleteButton = event.target.closest('[data-product-delete]');

                if (editButton) {
                    openModal(editButton.closest('[data-product-row]'));
                } else if (deleteButton) {
                    rowToDelete = deleteButton.closest('[data-product-row]');
                    deletePrompt.textContent = deletePrompt.dataset.template.replace(':name', rowToDelete.dataset.name);
                    deleteModal.showModal();
                }
            });

            document.querySelectorAll('[data-product-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    modal.close();
                });
            });

            document.querySelector('[data-delete-cancel]').addEventListener('click', function () {
                deleteModal.close();
            });

            document.querySelector('[data-delete-confirm]').addEventListener('click', function () {
                if (!rowToDelete) return;

                rowToDelete.remove();
                rows = rows.filter(function (row) {
                    return row !== rowToDelete;
                });
                rowToDelete = null;
                updateProductCount();
                document.dispatchEvent(new Event('admin-table-change'));
                deleteModal.close();
                showToast(@json(__('site.admin_product_preview_deleted')));
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                if (!form.reportValidity()) return;

                var nameAr = nameArInput.value.trim();
                var nameEn = nameEnInput.value.trim();
                var name = displayName(nameAr, nameEn);
                var category = categoryInput.value;
                var price = Number(priceInput.value).toFixed(2);

                if (activeRow) {
                    activeRow.dataset.name = name;
                    activeRow.dataset.nameAr = nameAr;
                    activeRow.dataset.nameEn = nameEn;
                    activeRow.dataset.search = nameAr + ' ' + nameEn;
                    activeRow.dataset.category = category;
                    activeRow.dataset.price = price;
                    activeRow.querySelector('.admin-product-name strong').textContent = name;
                    activeRow.querySelector('.admin-product-category').textContent = categoryInput.options[categoryInput.selectedIndex].text;
                    activeRow.querySelector('.admin-product-price').textContent = price + ' ' + @json(__('site.admin_currency'));
                    activeRow.querySelector('[data-product-edit]').setAttribute('aria-label', @json(__('site.admin_categories_edit')) + ': ' + name);
                    activeRow.querySelector('[data-product-delete]').setAttribute('aria-label', @json(__('site.admin_delete_product')) + ': ' + name);
                } else {
                    tableBody.appendChild(makeProductRow(nameAr, nameEn, category, price));
                    rows = Array.from(tableBody.querySelectorAll('[data-product-row]'));
                    updateProductCount();
                }

                document.dispatchEvent(new Event('admin-table-change'));
                modal.close();
                showToast(activeRow ? @json(__('site.admin_product_preview_updated')) : @json(__('site.admin_product_preview_created')));
            });
        })();
    </script>
@endpush
