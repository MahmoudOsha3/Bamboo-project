@extends('layouts.admin')

@section('title', __('site.admin_categories'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_catalog_label') }}</p>
            <h1>{{ __('site.admin_categories_title') }}</h1>
            <p>{{ __('site.admin_categories_description') }}</p>
        </div>
        <button class="admin-primary-button" type="button" data-category-create>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            {{ __('site.admin_categories_add') }}
        </button>
    </header>

    <section class="admin-category-summary">
        <span class="admin-summary-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M4 5.5h16M4 12h16M4 18.5h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="7" cy="5.5" r="1.5" fill="currentColor"/>
                <circle cx="7" cy="12" r="1.5" fill="currentColor"/>
                <circle cx="7" cy="18.5" r="1.5" fill="currentColor"/>
            </svg>
        </span>
        <span>
            <strong data-category-count data-template="{{ __('site.admin_categories_count', ['count' => ':count']) }}">{{ __('site.admin_categories_count', ['count' => count($categories)]) }}</strong>
            <small>{{ __('site.admin_categories_data_note') }}</small>
        </span>
    </section>

    <section class="admin-section-card admin-category-card" data-admin-list data-page-size="2">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_categories_list_title') }}</h2>
                <p>{{ __('site.admin_categories_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_categories_search_placeholder') }}" aria-label="{{ __('site.admin_categories_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_categories_name') }}</th>
                        <th>{{ __('site.admin_categories_slug') }}</th>
                        <th>{{ __('site.admin_categories_products') }}</th>
                        <th>{{ __('site.admin_categories_status') }}</th>
                        <th>{{ __('site.admin_categories_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr data-admin-row data-category-row data-name="{{ $category['name'] }}" data-slug="{{ $category['slug'] }}">
                            <td>
                                <span class="admin-category-name">
                                    <span class="admin-category-mark" aria-hidden="true">{{ mb_substr($category['name'], 0, 1) }}</span>
                                    <strong>{{ $category['name'] }}</strong>
                                </span>
                            </td>
                            <td><code>{{ $category['slug'] }}</code></td>
                            <td>{{ trans_choice('site.admin_product_count', $category['products']) }}</td>
                            <td><span class="admin-status">{{ __('site.admin_categories_active') }}</span></td>
                            <td>
                                <div class="admin-table-actions">
                                    <button class="admin-table-action" type="button" data-category-edit aria-label="{{ __('site.admin_categories_edit') }}: {{ $category['name'] }}">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="m14 5 5 5M4 20l4.3-1 10.4-10.4a2.1 2.1 0 0 0-3-3L5.3 16 4 20Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        {{ __('site.admin_categories_edit') }}
                                    </button>
                                    <button class="admin-table-action is-danger" type="button" data-category-delete aria-label="{{ __('site.admin_delete_category') }}: {{ $category['name'] }}">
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
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_categories_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_categories_actions_note') }}</p>
    </section>

    <dialog class="admin-modal" data-category-modal aria-labelledby="admin-category-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_categories') }}</p>
                <h2 id="admin-category-modal-title" data-category-modal-title>{{ __('site.admin_categories_add') }}</h2>
            </div>
            <button class="admin-modal-close" type="button" data-category-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <p class="admin-modal-description">{{ __('site.admin_categories_modal_description') }}</p>
        <form method="dialog" data-category-form>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_categories_name') }}</span>
                <input type="text" name="name" required maxlength="80" autocomplete="off" data-category-name>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_categories_slug') }}</span>
                <input type="text" name="slug" required maxlength="80" pattern="[a-z0-9]+(-[a-z0-9]+)*" autocomplete="off" dir="ltr" data-category-slug>
                <small>{{ __('site.admin_categories_slug_hint') }}</small>
            </label>
            <p class="admin-modal-preview-note">{{ __('site.admin_categories_modal_preview_note') }}</p>
            <div class="admin-modal-actions">
                <button class="admin-modal-cancel" type="button" data-category-close>{{ __('site.admin_cancel') }}</button>
                <button class="admin-primary-button" type="submit" data-category-save>{{ __('site.admin_save') }}</button>
            </div>
        </form>
    </dialog>
    @include('admin.partials.delete-modal', [
        'title' => __('site.admin_delete_category_title'),
        'prompt' => __('site.admin_delete_category_prompt', ['name' => ':name']),
    ])
    <p class="admin-toast" data-admin-toast role="status" aria-live="polite" hidden></p>
@endsection

@push('scripts')
    <script>
        (function () {
            var tableBody = document.querySelector('.admin-table tbody');
            var rows = Array.from(tableBody.querySelectorAll('[data-category-row]'));
            var modal = document.querySelector('[data-category-modal]');
            var deleteModal = document.querySelector('[data-delete-modal]');
            var form = document.querySelector('[data-category-form]');
            var nameInput = document.querySelector('[data-category-name]');
            var slugInput = document.querySelector('[data-category-slug]');
            var modalTitle = document.querySelector('[data-category-modal-title]');
            var countLabel = document.querySelector('[data-category-count]');
            var deletePrompt = document.querySelector('[data-delete-prompt]');
            var toast = document.querySelector('[data-admin-toast]');
            var activeRow = null;
            var rowToDelete = null;
            var toastTimer;

            function updateCategoryCount() {
                countLabel.textContent = countLabel.dataset.template.replace(':count', rows.length);
            }

            function openModal(row) {
                activeRow = row;
                form.reset();
                slugInput.setCustomValidity('');

                if (row) {
                    nameInput.value = row.dataset.name;
                    slugInput.value = row.dataset.slug;
                    modalTitle.textContent = @json(__('site.admin_categories_edit'));
                } else {
                    modalTitle.textContent = @json(__('site.admin_categories_add'));
                }

                modal.showModal();
                nameInput.focus();
            }

            function makeCell(content, tagName) {
                var cell = document.createElement('td');
                var value = document.createElement(tagName || 'span');
                value.textContent = content;
                cell.appendChild(value);
                return cell;
            }

            function makeRow(name, slug) {
                var row = document.createElement('tr');
                var nameCell = document.createElement('td');
                var nameWrap = document.createElement('span');
                var mark = document.createElement('span');
                var label = document.createElement('strong');
                var statusCell = document.createElement('td');
                var status = document.createElement('span');
                var actionCell = document.createElement('td');
                var actions = document.createElement('div');
                var action = document.createElement('button');
                var deleteAction = document.createElement('button');

                row.setAttribute('data-admin-row', '');
                row.setAttribute('data-category-row', '');
                row.dataset.name = name;
                row.dataset.slug = slug;
                nameWrap.className = 'admin-category-name';
                mark.className = 'admin-category-mark';
                mark.setAttribute('aria-hidden', 'true');
                mark.textContent = Array.from(name)[0];
                label.textContent = name;
                nameWrap.append(mark, label);
                nameCell.appendChild(nameWrap);
                status.className = 'admin-status';
                status.textContent = @json(__('site.admin_categories_active'));
                statusCell.appendChild(status);
                action.type = 'button';
                action.className = 'admin-table-action';
                action.setAttribute('data-category-edit', '');
                action.setAttribute('aria-label', @json(__('site.admin_categories_edit')) + ': ' + name);
                action.textContent = @json(__('site.admin_categories_edit'));
                deleteAction.type = 'button';
                deleteAction.className = 'admin-table-action is-danger';
                deleteAction.setAttribute('data-category-delete', '');
                deleteAction.setAttribute('aria-label', @json(__('site.admin_delete_category')) + ': ' + name);
                deleteAction.textContent = @json(__('site.admin_delete'));
                actions.className = 'admin-table-actions';
                actions.append(action, deleteAction);
                actionCell.appendChild(actions);
                row.append(nameCell, makeCell(slug, 'code'), makeCell(@json(trans_choice('site.admin_product_count', 0))), statusCell, actionCell);

                return row;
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

            document.querySelector('[data-category-create]').addEventListener('click', function () {
                openModal(null);
            });

            tableBody.addEventListener('click', function (event) {
                var editButton = event.target.closest('[data-category-edit]');
                var deleteButton = event.target.closest('[data-category-delete]');

                if (editButton) {
                    openModal(editButton.closest('[data-category-row]'));
                } else if (deleteButton) {
                    rowToDelete = deleteButton.closest('[data-category-row]');
                    deletePrompt.textContent = deletePrompt.dataset.template.replace(':name', rowToDelete.dataset.name);
                    deleteModal.showModal();
                }
            });

            document.querySelectorAll('[data-category-close]').forEach(function (button) {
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
                updateCategoryCount();
                document.dispatchEvent(new Event('admin-table-change'));
                deleteModal.close();
                showToast(@json(__('site.admin_category_preview_deleted')));
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                slugInput.setCustomValidity('');

                var name = nameInput.value.trim();
                var slug = slugInput.value.trim();
                var duplicate = rows.some(function (row) {
                    return row !== activeRow && row.dataset.slug === slug;
                });

                if (duplicate) {
                    slugInput.setCustomValidity(@json(__('site.admin_categories_slug_duplicate')));
                    slugInput.reportValidity();
                    return;
                }

                if (!form.reportValidity()) return;

                if (activeRow) {
                    activeRow.dataset.name = name;
                    activeRow.dataset.slug = slug;
                    activeRow.querySelector('.admin-category-mark').textContent = Array.from(name)[0];
                    activeRow.querySelector('.admin-category-name strong').textContent = name;
                    activeRow.querySelector('code').textContent = slug;
                    activeRow.querySelector('[data-category-edit]').setAttribute('aria-label', @json(__('site.admin_categories_edit')) + ': ' + name);
                    activeRow.querySelector('[data-category-delete]').setAttribute('aria-label', @json(__('site.admin_delete_category')) + ': ' + name);
                } else {
                    var newRow = makeRow(name, slug);
                    tableBody.appendChild(newRow);
                    rows.push(newRow);
                    updateCategoryCount();
                }

                document.dispatchEvent(new Event('admin-table-change'));
                modal.close();
                showToast(activeRow ? @json(__('site.admin_category_preview_updated')) : @json(__('site.admin_category_preview_created')));
            });
        })();
    </script>
@endpush
