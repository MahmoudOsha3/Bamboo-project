@extends('layouts.admin')

@section('title', __('site.admin_shipping'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_shipping') }}</p>
            <h1>{{ __('site.admin_shipping_title') }}</h1>
            <p>{{ __('site.admin_shipping_description') }}</p>
        </div>
        <button class="admin-primary-button" type="button" data-shipping-create>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            {{ __('site.admin_shipping_add_governorate') }}
        </button>
    </header>

    <section class="admin-category-summary">
        <span class="admin-summary-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                <circle cx="7.5" cy="18" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                <circle cx="17.5" cy="18" r="1.5" stroke="currentColor" stroke-width="1.5"/>
            </svg>
        </span>
        <span>
            <strong data-shipping-count data-template="{{ __('site.admin_shipping_governorates_count', ['count' => ':count']) }}">{{ __('site.admin_shipping_governorates_count', ['count' => count($governorates)]) }}</strong>
            <small>{{ __('site.admin_shipping_data_note') }}</small>
        </span>
    </section>

    <section class="admin-section-card admin-category-card" data-admin-list data-page-size="10">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_shipping_list_title') }}</h2>
                <p>{{ __('site.admin_shipping_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_shipping_search_placeholder') }}" aria-label="{{ __('site.admin_shipping_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_shipping_governorate') }}</th>
                        <th>{{ __('site.admin_shipping_fee') }}</th>
                        <th>{{ __('site.admin_shipping_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($governorates as $governorate)
                        <tr data-admin-row data-shipping-row data-name-ar="{{ $governorate['name_ar'] }}" data-name-en="{{ $governorate['name_en'] }}" data-fee="{{ $governorate['fee'] }}" data-search="{{ $governorate['name_ar'].' '.$governorate['name_en'] }}">
                            <td>
                                <span class="admin-shipping-governorate">
                                    <span class="admin-category-mark" aria-hidden="true">{{ mb_substr(app()->getLocale() === 'ar' ? $governorate['name_ar'] : $governorate['name_en'], 0, 1) }}</span>
                                    <span class="admin-shipping-name">
                                        <strong data-shipping-name-primary>{{ app()->getLocale() === 'ar' ? $governorate['name_ar'] : $governorate['name_en'] }}</strong>
                                        <small data-shipping-name-secondary>{{ app()->getLocale() === 'ar' ? $governorate['name_en'] : $governorate['name_ar'] }}</small>
                                    </span>
                                </span>
                            </td>
                            <td><strong class="admin-shipping-price" data-shipping-fee>{{ number_format($governorate['fee'], 2) }} {{ __('site.admin_shipping_currency') }}</strong></td>
                            <td>
                                <div class="admin-table-actions">
                                    <button class="admin-table-action" type="button" data-shipping-edit aria-label="{{ __('site.admin_categories_edit') }}: {{ app()->getLocale() === 'ar' ? $governorate['name_ar'] : $governorate['name_en'] }}">
                                        {{ __('site.admin_categories_edit') }}
                                    </button>
                                    <button class="admin-table-action is-danger" type="button" data-shipping-delete aria-label="{{ __('site.admin_delete') }}: {{ app()->getLocale() === 'ar' ? $governorate['name_ar'] : $governorate['name_en'] }}">
                                        {{ __('site.admin_delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_shipping_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_shipping_actions_note') }}</p>
    </section>

    <dialog class="admin-modal" data-shipping-modal aria-labelledby="admin-shipping-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_shipping') }}</p>
                <h2 id="admin-shipping-modal-title" data-shipping-modal-title>{{ __('site.admin_shipping_add_governorate') }}</h2>
            </div>
            <button class="admin-modal-close" type="button" data-shipping-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <p class="admin-modal-description">{{ __('site.admin_shipping_modal_description') }}</p>
        <form method="dialog" data-shipping-form>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_shipping_name_ar') }}</span>
                <input type="text" name="name_ar" required maxlength="100" autocomplete="off" data-shipping-name-ar>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_shipping_name_en') }}</span>
                <input type="text" name="name_en" required maxlength="100" autocomplete="off" data-shipping-name-en dir="ltr">
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_shipping_fee_input') }}</span>
                <input type="number" name="fee" required min="0" step="0.01" inputmode="decimal" data-shipping-fee-input>
            </label>
            <p class="admin-modal-preview-note">{{ __('site.admin_shipping_modal_preview_note') }}</p>
            <div class="admin-modal-actions">
                <button class="admin-modal-cancel" type="button" data-shipping-close>{{ __('site.admin_cancel') }}</button>
                <button class="admin-primary-button" type="submit" data-shipping-save>{{ __('site.admin_save') }}</button>
            </div>
        </form>
    </dialog>
    @include('admin.partials.delete-modal', [
        'title' => __('site.admin_shipping_delete_title'),
        'prompt' => __('site.admin_shipping_delete_prompt', ['name' => ':name']),
    ])
    <p class="admin-toast" data-admin-toast role="status" aria-live="polite" hidden></p>
@endsection

@push('scripts')
    <script>
        (function () {
            var tableBody = document.querySelector('.admin-table tbody');
            var rows = Array.from(tableBody.querySelectorAll('[data-shipping-row]'));
            var modal = document.querySelector('[data-shipping-modal]');
            var deleteModal = document.querySelector('[data-delete-modal]');
            var form = document.querySelector('[data-shipping-form]');
            var nameArInput = document.querySelector('[data-shipping-name-ar]');
            var nameEnInput = document.querySelector('[data-shipping-name-en]');
            var feeInput = document.querySelector('[data-shipping-fee-input]');
            var modalTitle = document.querySelector('[data-shipping-modal-title]');
            var countLabel = document.querySelector('[data-shipping-count]');
            var deletePrompt = document.querySelector('[data-delete-prompt]');
            var toast = document.querySelector('[data-admin-toast]');
            var locale = @json(app()->getLocale());
            var currency = @json(__('site.admin_shipping_currency'));
            var activeRow = null;
            var rowToDelete = null;
            var toastTimer;

            function displayName(nameAr, nameEn) {
                return locale === 'ar' ? nameAr : nameEn;
            }

            function formatFee(fee) {
                return Number(fee).toFixed(2) + ' ' + currency;
            }

            function updateGovernorateCount() {
                countLabel.textContent = countLabel.dataset.template.replace(':count', rows.length);
            }

            function openModal(row) {
                activeRow = row;
                form.reset();

                if (row) {
                    nameArInput.value = row.dataset.nameAr;
                    nameEnInput.value = row.dataset.nameEn;
                    feeInput.value = row.dataset.fee;
                    modalTitle.textContent = @json(__('site.admin_shipping_edit_governorate'));
                } else {
                    modalTitle.textContent = @json(__('site.admin_shipping_add_governorate'));
                }

                modal.showModal();
                nameArInput.focus();
            }

            function makeRow(nameAr, nameEn, fee) {
                var row = document.createElement('tr');
                var nameCell = document.createElement('td');
                var governorate = document.createElement('span');
                var mark = document.createElement('span');
                var name = document.createElement('span');
                var primaryName = document.createElement('strong');
                var secondaryName = document.createElement('small');
                var feeCell = document.createElement('td');
                var feeLabel = document.createElement('strong');
                var actionCell = document.createElement('td');
                var actions = document.createElement('div');
                var editAction = document.createElement('button');
                var deleteAction = document.createElement('button');

                row.setAttribute('data-admin-row', '');
                row.setAttribute('data-shipping-row', '');
                row.dataset.nameAr = nameAr;
                row.dataset.nameEn = nameEn;
                row.dataset.fee = fee;
                row.dataset.search = nameAr + ' ' + nameEn;
                governorate.className = 'admin-shipping-governorate';
                mark.className = 'admin-category-mark';
                mark.setAttribute('aria-hidden', 'true');
                mark.textContent = Array.from(displayName(nameAr, nameEn))[0];
                name.className = 'admin-shipping-name';
                primaryName.className = 'admin-shipping-name-primary';
                primaryName.setAttribute('data-shipping-name-primary', '');
                primaryName.textContent = displayName(nameAr, nameEn);
                secondaryName.className = 'admin-shipping-name-secondary';
                secondaryName.setAttribute('data-shipping-name-secondary', '');
                secondaryName.textContent = displayName(nameEn, nameAr);
                name.append(primaryName, secondaryName);
                governorate.append(mark, name);
                nameCell.appendChild(governorate);
                feeLabel.className = 'admin-shipping-price';
                feeLabel.setAttribute('data-shipping-fee', '');
                feeLabel.textContent = formatFee(fee);
                feeCell.appendChild(feeLabel);
                editAction.type = 'button';
                editAction.className = 'admin-table-action';
                editAction.setAttribute('data-shipping-edit', '');
                editAction.setAttribute('aria-label', @json(__('site.admin_categories_edit')) + ': ' + displayName(nameAr, nameEn));
                editAction.textContent = @json(__('site.admin_categories_edit'));
                deleteAction.type = 'button';
                deleteAction.className = 'admin-table-action is-danger';
                deleteAction.setAttribute('data-shipping-delete', '');
                deleteAction.setAttribute('aria-label', @json(__('site.admin_delete')) + ': ' + displayName(nameAr, nameEn));
                deleteAction.textContent = @json(__('site.admin_delete'));
                actions.className = 'admin-table-actions';
                actions.append(editAction, deleteAction);
                actionCell.appendChild(actions);
                row.append(nameCell, feeCell, actionCell);

                return row;
            }

            function updateRow(row, nameAr, nameEn, fee) {
                row.dataset.nameAr = nameAr;
                row.dataset.nameEn = nameEn;
                row.dataset.fee = fee;
                row.dataset.search = nameAr + ' ' + nameEn;
                row.querySelector('.admin-category-mark').textContent = Array.from(displayName(nameAr, nameEn))[0];
                row.querySelector('[data-shipping-name-primary]').textContent = displayName(nameAr, nameEn);
                row.querySelector('[data-shipping-name-secondary]').textContent = displayName(nameEn, nameAr);
                row.querySelector('[data-shipping-fee]').textContent = formatFee(fee);
                row.querySelector('[data-shipping-edit]').setAttribute('aria-label', @json(__('site.admin_categories_edit')) + ': ' + displayName(nameAr, nameEn));
                row.querySelector('[data-shipping-delete]').setAttribute('aria-label', @json(__('site.admin_delete')) + ': ' + displayName(nameAr, nameEn));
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

            document.querySelector('[data-shipping-create]').addEventListener('click', function () {
                openModal(null);
            });

            tableBody.addEventListener('click', function (event) {
                var editButton = event.target.closest('[data-shipping-edit]');
                var deleteButton = event.target.closest('[data-shipping-delete]');

                if (editButton) {
                    openModal(editButton.closest('[data-shipping-row]'));
                } else if (deleteButton) {
                    rowToDelete = deleteButton.closest('[data-shipping-row]');
                    deletePrompt.textContent = deletePrompt.dataset.template.replace(':name', displayName(rowToDelete.dataset.nameAr, rowToDelete.dataset.nameEn));
                    deleteModal.showModal();
                }
            });

            document.querySelectorAll('[data-shipping-close]').forEach(function (button) {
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
                updateGovernorateCount();
                document.dispatchEvent(new Event('admin-table-change'));
                deleteModal.close();
                showToast(@json(__('site.admin_shipping_preview_deleted')));
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                nameArInput.setCustomValidity('');
                nameEnInput.setCustomValidity('');

                if (!form.reportValidity()) return;

                var nameAr = nameArInput.value.trim();
                var nameEn = nameEnInput.value.trim();
                var fee = Number(feeInput.value);

                if (!nameAr || !nameEn) {
                    var requiredMessage = @json(__('site.admin_shipping_name_required'));
                    nameArInput.setCustomValidity(nameAr ? '' : requiredMessage);
                    nameEnInput.setCustomValidity(nameEn ? '' : requiredMessage);
                    (nameAr ? nameEnInput : nameArInput).reportValidity();
                    return;
                }

                var duplicate = rows.some(function (row) {
                    return row !== activeRow && (
                        row.dataset.nameAr.trim().toLocaleLowerCase() === nameAr.toLocaleLowerCase() ||
                        row.dataset.nameEn.trim().toLocaleLowerCase() === nameEn.toLocaleLowerCase()
                    );
                });

                if (duplicate) {
                    nameArInput.setCustomValidity(@json(__('site.admin_shipping_duplicate_governorate')));
                    nameEnInput.setCustomValidity(@json(__('site.admin_shipping_duplicate_governorate')));
                    nameArInput.reportValidity();
                    return;
                }

                if (activeRow) {
                    updateRow(activeRow, nameAr, nameEn, fee);
                } else {
                    var newRow = makeRow(nameAr, nameEn, fee);
                    tableBody.appendChild(newRow);
                    rows.push(newRow);
                    updateGovernorateCount();
                }

                document.dispatchEvent(new Event('admin-table-change'));
                modal.close();
                showToast(activeRow ? @json(__('site.admin_shipping_preview_updated')) : @json(__('site.admin_shipping_preview_created')));
            });
        })();
    </script>
@endpush
