@extends('layouts.admin')

@section('title', __('site.admin_admins'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_nav_label') }}</p>
            <h1>{{ __('site.admin_admins_title') }}</h1>
            <p>{{ __('site.admin_admins_description') }}</p>
        </div>
        <button class="admin-primary-button" type="button" data-admin-create>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            {{ __('site.admin_admins_add') }}
        </button>
    </header>

    <section class="admin-stats-grid admin-admins-stats" aria-label="{{ __('site.admin_admins_summary') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M3 20v-1.5a6 6 0 0 1 12 0V20M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3 4.5V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_admins_total') }}</span>
            <strong data-admin-count data-template="{{ __('site.admin_roles_members_count', ['count' => ':count']) }}">{{ __('site.admin_roles_members_count', ['count' => count($admins)]) }}</strong>
            <small>{{ __('site.admin_admins_sample_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 12.5 9 17l11-11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_admins_active') }}</span>
            <strong data-active-count data-template="{{ __('site.admin_roles_members_count', ['count' => ':count']) }}">{{ __('site.admin_roles_members_count', ['count' => $activeCount]) }}</strong>
            <small>{{ __('site.admin_admins_sample_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_admins_roles') }}</span>
            <strong>{{ $roleCount }}</strong>
            <small>{{ __('site.admin_admins_sample_note') }}</small>
        </article>
    </section>

    <section class="admin-section-card admin-admins-card" data-admin-list data-page-size="4">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_admins_list_title') }}</h2>
                <p>{{ __('site.admin_admins_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_admins_search_placeholder') }}" aria-label="{{ __('site.admin_admins_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table admin-admins-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_admins_name') }}</th>
                        <th>{{ __('site.admin_admins_role') }}</th>
                        <th>{{ __('site.admin_admins_status') }}</th>
                        <th>{{ __('site.admin_admins_last_login') }}</th>
                        <th>{{ __('site.admin_admins_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $admin)
                        <tr data-admin-row data-admin-account data-id="{{ $admin['id'] }}" data-name-ar="{{ $admin['name_ar'] }}" data-name-en="{{ $admin['name_en'] }}" data-email="{{ $admin['email'] }}" data-role="{{ $admin['role'] }}" data-status="{{ $admin['status'] }}" data-last-login="{{ $admin['last_login'] }}" data-protected="{{ $admin['protected'] ? 'true' : 'false' }}" data-search="{{ $admin['name_ar'].' '.$admin['name_en'].' '.$admin['email'] }}">
                            <td>
                                <span class="admin-user-account">
                                    <span class="admin-user-account-avatar" aria-hidden="true">{{ mb_substr(app()->getLocale() === 'ar' ? $admin['name_ar'] : $admin['name_en'], 0, 1) }}</span>
                                    <span class="admin-user-account-info">
                                        <strong data-admin-primary-name>{{ app()->getLocale() === 'ar' ? $admin['name_ar'] : $admin['name_en'] }}</strong>
                                        <small>{{ $admin['email'] }}</small>
                                    </span>
                                </span>
                            </td>
                            <td><span class="admin-assigned-role">{{ $roles[$admin['role']] }}</span></td>
                            <td><span class="admin-admin-status is-{{ $admin['status'] }}">{{ __('site.admin_admins_'.($admin['status'] === 'active' ? 'active_status' : 'inactive_status')) }}</span></td>
                            <td dir="ltr">
                                @if ($admin['last_login'])
                                    {{ date('d/m/Y', strtotime($admin['last_login'])) }}
                                @else
                                    <span class="admin-last-login-empty">{{ __('site.admin_admins_never_logged_in') }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($admin['protected'])
                                    <span class="admin-role-protected" title="{{ __('site.admin_admins_owner_protected') }}">{{ __('site.admin_admins_system_owner') }}</span>
                                @else
                                    <div class="admin-table-actions">
                                        <button class="admin-table-action" type="button" data-admin-edit aria-label="{{ __('site.admin_roles_edit') }}: {{ app()->getLocale() === 'ar' ? $admin['name_ar'] : $admin['name_en'] }}">{{ __('site.admin_roles_edit') }}</button>
                                        <button class="admin-table-action is-danger" type="button" data-admin-delete aria-label="{{ __('site.admin_delete') }}: {{ app()->getLocale() === 'ar' ? $admin['name_ar'] : $admin['name_en'] }}">{{ __('site.admin_delete') }}</button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_admins_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_admins_preview_note') }}</p>
    </section>

    <dialog class="admin-modal" data-admin-modal aria-labelledby="admin-account-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_admins') }}</p>
                <h2 id="admin-account-modal-title" data-admin-modal-title>{{ __('site.admin_admins_modal_add_title') }}</h2>
            </div>
            <button class="admin-modal-close" type="button" data-admin-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <p class="admin-modal-description">{{ __('site.admin_admins_modal_description') }}</p>
        <form method="dialog" data-admin-form>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_admins_name_ar') }}</span>
                <input type="text" name="name_ar" required maxlength="100" autocomplete="off" data-admin-name-ar>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_admins_name_en') }}</span>
                <input type="text" name="name_en" required maxlength="100" autocomplete="off" dir="ltr" data-admin-name-en>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_admins_email') }}</span>
                <input type="email" name="email" required maxlength="190" autocomplete="off" dir="ltr" data-admin-email>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_admins_role') }}</span>
                <select name="role" required data-admin-role>
                    @foreach ($roles as $key => $label)
                        @if ($key !== 'owner')
                            <option value="{{ $key }}" {{ $key === 'manager' ? 'selected' : '' }}>{{ $label }}</option>
                        @endif
                    @endforeach
                </select>
            </label>
            <label class="admin-modal-field">
                <span>{{ __('site.admin_admins_status') }}</span>
                <select name="status" required data-admin-status>
                    <option value="active">{{ __('site.admin_admins_active_status') }}</option>
                    <option value="inactive">{{ __('site.admin_admins_inactive_status') }}</option>
                </select>
            </label>
            <p class="admin-modal-preview-note">{{ __('site.admin_admins_preview_note') }}</p>
            <div class="admin-modal-actions">
                <button class="admin-modal-cancel" type="button" data-admin-close>{{ __('site.admin_cancel') }}</button>
                <button class="admin-primary-button" type="submit">{{ __('site.admin_save') }}</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-modal', [
        'title' => __('site.admin_admins_delete_title'),
        'prompt' => __('site.admin_admins_delete_prompt', ['name' => ':name']),
    ])
    <p class="admin-toast" data-admin-toast role="status" aria-live="polite" hidden></p>
@endsection

@push('scripts')
    <script>
        (function () {
            var tableBody = document.querySelector('.admin-admins-table tbody');
            var rows = Array.from(tableBody.querySelectorAll('[data-admin-account]'));
            var modal = document.querySelector('[data-admin-modal]');
            var deleteModal = document.querySelector('[data-delete-modal]');
            var form = document.querySelector('[data-admin-form]');
            var nameArInput = document.querySelector('[data-admin-name-ar]');
            var nameEnInput = document.querySelector('[data-admin-name-en]');
            var emailInput = document.querySelector('[data-admin-email]');
            var roleInput = document.querySelector('[data-admin-role]');
            var statusInput = document.querySelector('[data-admin-status]');
            var modalTitle = document.querySelector('[data-admin-modal-title]');
            var adminCount = document.querySelector('[data-admin-count]');
            var activeCount = document.querySelector('[data-active-count]');
            var deletePrompt = document.querySelector('[data-delete-prompt]');
            var toast = document.querySelector('[data-admin-toast]');
            var locale = @json(app()->getLocale());
            var roleLabels = @json($roles);
            var statusLabels = @json([
                'active' => __('site.admin_admins_active_status'),
                'inactive' => __('site.admin_admins_inactive_status'),
            ]);
            var activeRow = null;
            var rowToDelete = null;
            var toastTimer;

            function primaryName(nameAr, nameEn) {
                return locale === 'ar' ? nameAr : nameEn;
            }

            function updateSummary() {
                adminCount.textContent = adminCount.dataset.template.replace(':count', rows.length);
                var active = rows.filter(function (row) {
                    return row.dataset.status === 'active';
                }).length;
                activeCount.textContent = activeCount.dataset.template.replace(':count', active);
            }

            function openModal(row) {
                activeRow = row;
                form.reset();

                if (row) {
                    nameArInput.value = row.dataset.nameAr;
                    nameEnInput.value = row.dataset.nameEn;
                    emailInput.value = row.dataset.email;
                    roleInput.value = row.dataset.role;
                    statusInput.value = row.dataset.status;
                    modalTitle.textContent = @json(__('site.admin_admins_modal_edit_title'));
                } else {
                    modalTitle.textContent = @json(__('site.admin_admins_modal_add_title'));
                }

                modal.showModal();
                nameArInput.focus();
            }

            function makeRow(admin) {
                var row = document.createElement('tr');
                var nameCell = document.createElement('td');
                var account = document.createElement('span');
                var avatar = document.createElement('span');
                var accountInfo = document.createElement('span');
                var name = document.createElement('strong');
                var email = document.createElement('small');
                var roleCell = document.createElement('td');
                var role = document.createElement('span');
                var statusCell = document.createElement('td');
                var status = document.createElement('span');
                var lastLoginCell = document.createElement('td');
                var lastLogin = document.createElement('span');
                var actionsCell = document.createElement('td');
                var actions = document.createElement('div');
                var editButton = document.createElement('button');
                var deleteButton = document.createElement('button');

                row.setAttribute('data-admin-row', '');
                row.setAttribute('data-admin-account', '');
                row.dataset.id = admin.id;
                row.dataset.nameAr = admin.name_ar;
                row.dataset.nameEn = admin.name_en;
                row.dataset.email = admin.email;
                row.dataset.role = admin.role;
                row.dataset.status = admin.status;
                row.dataset.lastLogin = '';
                row.dataset.protected = 'false';
                row.dataset.search = [admin.name_ar, admin.name_en, admin.email].join(' ');
                account.className = 'admin-user-account';
                avatar.className = 'admin-user-account-avatar';
                avatar.setAttribute('aria-hidden', 'true');
                avatar.textContent = Array.from(primaryName(admin.name_ar, admin.name_en))[0];
                accountInfo.className = 'admin-user-account-info';
                name.setAttribute('data-admin-primary-name', '');
                name.textContent = primaryName(admin.name_ar, admin.name_en);
                email.textContent = admin.email;
                accountInfo.append(name, email);
                account.append(avatar, accountInfo);
                nameCell.appendChild(account);
                role.className = 'admin-assigned-role';
                role.textContent = roleLabels[admin.role];
                roleCell.appendChild(role);
                status.className = 'admin-admin-status is-' + admin.status;
                status.setAttribute('data-admin-status-label', '');
                status.textContent = statusLabels[admin.status];
                statusCell.appendChild(status);
                lastLogin.className = 'admin-last-login-empty';
                lastLogin.textContent = @json(__('site.admin_admins_never_logged_in'));
                lastLoginCell.appendChild(lastLogin);
                editButton.type = 'button';
                editButton.className = 'admin-table-action';
                editButton.setAttribute('data-admin-edit', '');
                editButton.setAttribute('aria-label', @json(__('site.admin_roles_edit')) + ': ' + primaryName(admin.name_ar, admin.name_en));
                editButton.textContent = @json(__('site.admin_roles_edit'));
                deleteButton.type = 'button';
                deleteButton.className = 'admin-table-action is-danger';
                deleteButton.setAttribute('data-admin-delete', '');
                deleteButton.setAttribute('aria-label', @json(__('site.admin_delete')) + ': ' + primaryName(admin.name_ar, admin.name_en));
                deleteButton.textContent = @json(__('site.admin_delete'));
                actions.className = 'admin-table-actions';
                actions.append(editButton, deleteButton);
                actionsCell.appendChild(actions);
                row.append(nameCell, roleCell, statusCell, lastLoginCell, actionsCell);

                return row;
            }

            function updateRow(row, admin) {
                row.dataset.nameAr = admin.name_ar;
                row.dataset.nameEn = admin.name_en;
                row.dataset.email = admin.email;
                row.dataset.role = admin.role;
                row.dataset.status = admin.status;
                row.dataset.search = [admin.name_ar, admin.name_en, admin.email].join(' ');
                row.querySelector('.admin-user-account-avatar').textContent = Array.from(primaryName(admin.name_ar, admin.name_en))[0];
                row.querySelector('[data-admin-primary-name]').textContent = primaryName(admin.name_ar, admin.name_en);
                row.querySelector('.admin-user-account-info small').textContent = admin.email;
                row.querySelector('.admin-assigned-role').textContent = roleLabels[admin.role];
                var status = row.querySelector('.admin-admin-status');
                status.className = 'admin-admin-status is-' + admin.status;
                status.textContent = statusLabels[admin.status];
                row.querySelector('[data-admin-edit]').setAttribute('aria-label', @json(__('site.admin_roles_edit')) + ': ' + primaryName(admin.name_ar, admin.name_en));
                row.querySelector('[data-admin-delete]').setAttribute('aria-label', @json(__('site.admin_delete')) + ': ' + primaryName(admin.name_ar, admin.name_en));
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

            document.querySelector('[data-admin-create]').addEventListener('click', function () {
                openModal(null);
            });

            tableBody.addEventListener('click', function (event) {
                var editButton = event.target.closest('[data-admin-edit]');
                var deleteButton = event.target.closest('[data-admin-delete]');

                if (editButton) {
                    openModal(editButton.closest('[data-admin-account]'));
                } else if (deleteButton) {
                    rowToDelete = deleteButton.closest('[data-admin-account]');
                    deletePrompt.textContent = deletePrompt.dataset.template.replace(':name', primaryName(rowToDelete.dataset.nameAr, rowToDelete.dataset.nameEn));
                    deleteModal.showModal();
                }
            });

            document.querySelectorAll('[data-admin-close]').forEach(function (button) {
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
                updateSummary();
                document.dispatchEvent(new Event('admin-table-change'));
                deleteModal.close();
                showToast(@json(__('site.admin_admins_preview_deleted')));
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                nameArInput.setCustomValidity('');
                nameEnInput.setCustomValidity('');
                emailInput.setCustomValidity('');

                if (!form.reportValidity()) return;

                var nameAr = nameArInput.value.trim();
                var nameEn = nameEnInput.value.trim();
                var email = emailInput.value.trim();
                if (!nameAr || !nameEn) {
                    var requiredMessage = @json(__('site.admin_admins_name_required'));
                    nameArInput.setCustomValidity(nameAr ? '' : requiredMessage);
                    nameEnInput.setCustomValidity(nameEn ? '' : requiredMessage);
                    (nameAr ? nameEnInput : nameArInput).reportValidity();
                    return;
                }

                var duplicateEmail = rows.some(function (row) {
                    return row !== activeRow && row.dataset.email.toLocaleLowerCase() === email.toLocaleLowerCase();
                });
                if (duplicateEmail) {
                    emailInput.setCustomValidity(@json(__('site.admin_admins_email_duplicate')));
                    emailInput.reportValidity();
                    return;
                }

                var admin = {
                    id: activeRow ? activeRow.dataset.id : 'admin-' + Date.now(),
                    name_ar: nameAr,
                    name_en: nameEn,
                    email: email,
                    role: roleInput.value,
                    status: statusInput.value,
                };

                if (activeRow) {
                    updateRow(activeRow, admin);
                } else {
                    var newRow = makeRow(admin);
                    tableBody.appendChild(newRow);
                    rows.push(newRow);
                }

                updateSummary();
                document.dispatchEvent(new Event('admin-table-change'));
                modal.close();
                showToast(activeRow ? @json(__('site.admin_admins_preview_updated')) : @json(__('site.admin_admins_preview_created')));
            });
        })();
    </script>
@endpush
