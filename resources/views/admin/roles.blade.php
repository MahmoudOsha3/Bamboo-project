@extends('layouts.admin')

@section('title', __('site.admin_roles'))

@section('content')
    <header class="admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">{{ __('site.admin_nav_label') }}</p>
            <h1>{{ __('site.admin_roles_title') }}</h1>
            <p>{{ __('site.admin_roles_description') }}</p>
        </div>
        <button class="admin-primary-button" type="button" data-role-create>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            {{ __('site.admin_roles_add') }}
        </button>
    </header>

    <section class="admin-stats-grid admin-role-stats" aria-label="{{ __('site.admin_roles_summary') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 5h16M4 12h16M4 19h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="8" cy="5" r="1.5" fill="currentColor"/>
                    <circle cx="15" cy="12" r="1.5" fill="currentColor"/>
                    <circle cx="10" cy="19" r="1.5" fill="currentColor"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_roles') }}</span>
            <strong data-role-count data-template="{{ __('site.admin_roles_count', ['count' => ':count']) }}">{{ __('site.admin_roles_count', ['count' => count($roles)]) }}</strong>
            <small>{{ __('site.admin_roles_sample_data_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M3 20v-1.5a6 6 0 0 1 12 0V20M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3 4.5V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_roles_members') }}</span>
            <strong data-role-members data-template="{{ __('site.admin_roles_members_count', ['count' => ':count']) }}">{{ __('site.admin_roles_members_count', ['count' => $memberCount]) }}</strong>
            <small>{{ __('site.admin_roles_sample_data_note') }}</small>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="admin-stat-label">{{ __('site.admin_roles_permissions') }}</span>
            <strong>{{ $permissionCount }}</strong>
            <small>{{ __('site.admin_roles_sample_data_note') }}</small>
        </article>
    </section>

    <section class="admin-section-card admin-role-card" data-admin-list data-page-size="5">
        <div class="admin-category-toolbar">
            <div>
                <h2>{{ __('site.admin_roles_list_title') }}</h2>
                <p>{{ __('site.admin_roles_list_description') }}</p>
            </div>
            <label class="admin-search">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input type="search" data-admin-search placeholder="{{ __('site.admin_roles_search_placeholder') }}" aria-label="{{ __('site.admin_roles_search') }}">
            </label>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table admin-role-table">
                <thead>
                    <tr>
                        <th>{{ __('site.admin_roles_name') }}</th>
                        <th>{{ __('site.admin_roles_assigned_members') }}</th>
                        <th>{{ __('site.admin_roles_permissions_column') }}</th>
                        <th>{{ __('site.admin_roles_type') }}</th>
                        <th>{{ __('site.admin_roles_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr data-admin-row data-role-row data-id="{{ $role['id'] }}" data-name-ar="{{ $role['name_ar'] }}" data-name-en="{{ $role['name_en'] }}" data-description-ar="{{ $role['description_ar'] }}" data-description-en="{{ $role['description_en'] }}" data-member-count="{{ $role['member_count'] }}" data-permissions="{{ json_encode($role['permissions'], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}" data-system="{{ $role['system'] ? 'true' : 'false' }}" data-search="{{ $role['name_ar'].' '.$role['name_en'].' '.$role['description_ar'].' '.$role['description_en'] }}">
                            <td>
                                <span class="admin-role-name">
                                    <span class="admin-role-avatar" aria-hidden="true">{{ mb_substr(app()->getLocale() === 'ar' ? $role['name_ar'] : $role['name_en'], 0, 1) }}</span>
                                    <span>
                                        <strong data-role-primary-name>{{ app()->getLocale() === 'ar' ? $role['name_ar'] : $role['name_en'] }}</strong>
                                        <small data-role-description>{{ app()->getLocale() === 'ar' ? $role['description_ar'] : $role['description_en'] }}</small>
                                    </span>
                                </span>
                            </td>
                            <td><span class="admin-role-members">{{ __('site.admin_roles_members_count', ['count' => $role['member_count']]) }}</span></td>
                            <td><span class="admin-role-permission-count" data-role-permission-count data-template="{{ __('site.admin_roles_permissions_count', ['count' => ':count']) }}">{{ __('site.admin_roles_permissions_count', ['count' => count($role['permissions'])]) }}</span></td>
                            <td>
                                @if ($role['system'])
                                    <span class="admin-role-type is-system">{{ __('site.admin_roles_system') }}</span>
                                @else
                                    <span class="admin-role-type">{{ __('site.admin_roles_custom') }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($role['system'])
                                    <span class="admin-role-protected" title="{{ __('site.admin_roles_system_protected') }}">{{ __('site.admin_roles_system') }}</span>
                                @else
                                    <div class="admin-table-actions">
                                        <button class="admin-table-action" type="button" data-role-edit aria-label="{{ __('site.admin_roles_edit') }}: {{ app()->getLocale() === 'ar' ? $role['name_ar'] : $role['name_en'] }}">{{ __('site.admin_roles_edit') }}</button>
                                        <button class="admin-table-action is-danger" type="button" data-role-delete aria-label="{{ __('site.admin_delete') }}: {{ app()->getLocale() === 'ar' ? $role['name_ar'] : $role['name_en'] }}">{{ __('site.admin_delete') }}</button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-table-empty" data-admin-empty hidden>{{ __('site.admin_roles_empty_search') }}</p>
        </div>

        <nav class="admin-pagination" aria-label="{{ __('site.admin_pagination') }}">
            <button type="button" data-page-previous>{{ __('site.admin_previous_page') }}</button>
            <span data-page-status data-template="{{ __('site.admin_page_status', ['current' => ':current', 'total' => ':total']) }}"></span>
            <button type="button" data-page-next>{{ __('site.admin_next_page') }}</button>
        </nav>
        <p class="admin-actions-note">{{ __('site.admin_roles_preview_note') }}</p>
    </section>

    <dialog class="admin-modal admin-role-modal" data-role-modal aria-labelledby="admin-role-modal-title">
        <div class="admin-modal-heading">
            <div>
                <p class="admin-page-eyebrow">{{ __('site.admin_roles') }}</p>
                <h2 id="admin-role-modal-title" data-role-modal-title>{{ __('site.admin_roles_add_title') }}</h2>
            </div>
            <button class="admin-modal-close" type="button" data-role-close aria-label="{{ __('site.close') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <p class="admin-modal-description">{{ __('site.admin_roles_modal_description') }}</p>
        <form method="dialog" data-role-form>
            <div class="admin-role-form-names">
                <label class="admin-modal-field">
                    <span>{{ __('site.admin_roles_name_ar') }}</span>
                    <input type="text" name="name_ar" required maxlength="100" autocomplete="off" data-role-name-ar>
                </label>
                <label class="admin-modal-field">
                    <span>{{ __('site.admin_roles_name_en') }}</span>
                    <input type="text" name="name_en" required maxlength="100" autocomplete="off" dir="ltr" data-role-name-en>
                </label>
                <label class="admin-modal-field">
                    <span>{{ __('site.admin_roles_description_ar') }}</span>
                    <input type="text" name="description_ar" maxlength="180" autocomplete="off" data-role-description-ar>
                </label>
                <label class="admin-modal-field">
                    <span>{{ __('site.admin_roles_description_en') }}</span>
                    <input type="text" name="description_en" maxlength="180" autocomplete="off" dir="ltr" data-role-description-en>
                </label>
            </div>

            <div class="admin-role-permissions-heading">
                <h3>{{ __('site.admin_roles_permissions_matrix') }}</h3>
                <label class="admin-role-select-all">
                    <input type="checkbox" data-role-select-all>
                    <span>{{ __('site.admin_roles_select_all') }}</span>
                </label>
            </div>
            <div class="admin-role-permission-groups">
                @foreach ($permissionGroups as $group)
                    <fieldset class="admin-role-permission-group">
                        <legend>{{ __('site.admin_role_groups.'.$group['key']) }}</legend>
                        <div>
                            @foreach ($group['permissions'] as $permission)
                                @php($action = substr($permission, strrpos($permission, '.') + 1))
                                <label class="admin-role-permission">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission }}" data-role-permission>
                                    <span>{{ __('site.admin_roles_'.$action) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
            <p class="admin-modal-preview-note">{{ __('site.admin_roles_preview_note') }}</p>
            <div class="admin-modal-actions">
                <button class="admin-modal-cancel" type="button" data-role-close>{{ __('site.admin_cancel') }}</button>
                <button class="admin-primary-button" type="submit">{{ __('site.admin_save') }}</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-modal', [
        'title' => __('site.admin_roles_delete_title'),
        'prompt' => __('site.admin_roles_delete_prompt', ['name' => ':name']),
    ])
    <p class="admin-toast" data-admin-toast role="status" aria-live="polite" hidden></p>
@endsection

@push('scripts')
    <script>
        (function () {
            var tableBody = document.querySelector('.admin-role-table tbody');
            var rows = Array.from(tableBody.querySelectorAll('[data-role-row]'));
            var modal = document.querySelector('[data-role-modal]');
            var deleteModal = document.querySelector('[data-delete-modal]');
            var form = document.querySelector('[data-role-form]');
            var nameArInput = document.querySelector('[data-role-name-ar]');
            var nameEnInput = document.querySelector('[data-role-name-en]');
            var descriptionArInput = document.querySelector('[data-role-description-ar]');
            var descriptionEnInput = document.querySelector('[data-role-description-en]');
            var modalTitle = document.querySelector('[data-role-modal-title]');
            var roleCount = document.querySelector('[data-role-count]');
            var memberCount = document.querySelector('[data-role-members]');
            var deletePrompt = document.querySelector('[data-delete-prompt]');
            var toast = document.querySelector('[data-admin-toast]');
            var permissionInputs = Array.from(form.querySelectorAll('[data-role-permission]'));
            var selectAll = document.querySelector('[data-role-select-all]');
            var locale = @json(app()->getLocale());
            var activeRow = null;
            var rowToDelete = null;
            var toastTimer;

            function primaryName(nameAr, nameEn) {
                return locale === 'ar' ? nameAr : nameEn;
            }

            function selectedPermissions() {
                return permissionInputs.filter(function (input) {
                    return input.checked;
                }).map(function (input) {
                    return input.value;
                });
            }

            function updatePermissionSelection() {
                var checkedCount = permissionInputs.filter(function (input) {
                    return input.checked;
                }).length;

                selectAll.checked = checkedCount === permissionInputs.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < permissionInputs.length;
                permissionInputs[0].setCustomValidity(checkedCount ? '' : @json(__('site.admin_roles_permissions_required')));
            }

            function updateSummary() {
                roleCount.textContent = roleCount.dataset.template.replace(':count', rows.length);
                var members = rows.reduce(function (total, row) {
                    return total + Number(row.dataset.memberCount || 0);
                }, 0);
                memberCount.textContent = memberCount.dataset.template.replace(':count', members);
            }

            function openModal(row) {
                activeRow = row;
                form.reset();
                permissionInputs.forEach(function (input) {
                    input.setCustomValidity('');
                });

                if (row) {
                    nameArInput.value = row.dataset.nameAr;
                    nameEnInput.value = row.dataset.nameEn;
                    descriptionArInput.value = row.dataset.descriptionAr;
                    descriptionEnInput.value = row.dataset.descriptionEn;
                    var permissions = JSON.parse(row.dataset.permissions);
                    permissionInputs.forEach(function (input) {
                        input.checked = permissions.includes(input.value);
                    });
                    modalTitle.textContent = @json(__('site.admin_roles_edit_title'));
                } else {
                    modalTitle.textContent = @json(__('site.admin_roles_add_title'));
                }

                updatePermissionSelection();
                modal.showModal();
                nameArInput.focus();
            }

            function makeRow(role) {
                var row = document.createElement('tr');
                var nameCell = document.createElement('td');
                var roleName = document.createElement('span');
                var avatar = document.createElement('span');
                var nameDetails = document.createElement('span');
                var primary = document.createElement('strong');
                var description = document.createElement('small');
                var membersCell = document.createElement('td');
                var permissionsCell = document.createElement('td');
                var typeCell = document.createElement('td');
                var actionsCell = document.createElement('td');
                var members = document.createElement('span');
                var permissionCount = document.createElement('span');
                var type = document.createElement('span');
                var actions = document.createElement('div');
                var editButton = document.createElement('button');
                var deleteButton = document.createElement('button');

                row.setAttribute('data-admin-row', '');
                row.setAttribute('data-role-row', '');
                row.dataset.id = role.id;
                row.dataset.nameAr = role.name_ar;
                row.dataset.nameEn = role.name_en;
                row.dataset.descriptionAr = role.description_ar;
                row.dataset.descriptionEn = role.description_en;
                row.dataset.memberCount = '0';
                row.dataset.permissions = JSON.stringify(role.permissions);
                row.dataset.system = 'false';
                row.dataset.search = [role.name_ar, role.name_en, role.description_ar, role.description_en].join(' ');
                roleName.className = 'admin-role-name';
                avatar.className = 'admin-role-avatar';
                avatar.setAttribute('aria-hidden', 'true');
                avatar.textContent = Array.from(primaryName(role.name_ar, role.name_en))[0];
                nameDetails.className = 'admin-role-name-details';
                primary.setAttribute('data-role-primary-name', '');
                primary.textContent = primaryName(role.name_ar, role.name_en);
                description.setAttribute('data-role-description', '');
                description.textContent = locale === 'ar' ? role.description_ar : role.description_en;
                nameDetails.append(primary, description);
                roleName.append(avatar, nameDetails);
                nameCell.appendChild(roleName);
                members.className = 'admin-role-members';
                members.textContent = @json(trans_choice('site.admin_roles_members_count', 0));
                membersCell.appendChild(members);
                permissionCount.className = 'admin-role-permission-count';
                permissionCount.setAttribute('data-role-permission-count', '');
                permissionCount.dataset.template = @json(__('site.admin_roles_permissions_count', ['count' => ':count']));
                permissionCount.textContent = permissionCount.dataset.template.replace(':count', role.permissions.length);
                permissionsCell.appendChild(permissionCount);
                type.className = 'admin-role-type';
                type.textContent = @json(__('site.admin_roles_custom'));
                typeCell.appendChild(type);
                editButton.type = 'button';
                editButton.className = 'admin-table-action';
                editButton.setAttribute('data-role-edit', '');
                editButton.setAttribute('aria-label', @json(__('site.admin_roles_edit')) + ': ' + primaryName(role.name_ar, role.name_en));
                editButton.textContent = @json(__('site.admin_roles_edit'));
                deleteButton.type = 'button';
                deleteButton.className = 'admin-table-action is-danger';
                deleteButton.setAttribute('data-role-delete', '');
                deleteButton.setAttribute('aria-label', @json(__('site.admin_delete')) + ': ' + primaryName(role.name_ar, role.name_en));
                deleteButton.textContent = @json(__('site.admin_delete'));
                actions.className = 'admin-table-actions';
                actions.append(editButton, deleteButton);
                actionsCell.appendChild(actions);
                row.append(nameCell, membersCell, permissionsCell, typeCell, actionsCell);

                return row;
            }

            function updateRow(row, role) {
                row.dataset.nameAr = role.name_ar;
                row.dataset.nameEn = role.name_en;
                row.dataset.descriptionAr = role.description_ar;
                row.dataset.descriptionEn = role.description_en;
                row.dataset.permissions = JSON.stringify(role.permissions);
                row.dataset.search = [role.name_ar, role.name_en, role.description_ar, role.description_en].join(' ');
                row.querySelector('.admin-role-avatar').textContent = Array.from(primaryName(role.name_ar, role.name_en))[0];
                row.querySelector('[data-role-primary-name]').textContent = primaryName(role.name_ar, role.name_en);
                row.querySelector('[data-role-description]').textContent = locale === 'ar' ? role.description_ar : role.description_en;
                var permissionCount = row.querySelector('[data-role-permission-count]');
                permissionCount.textContent = permissionCount.dataset.template.replace(':count', role.permissions.length);
                row.querySelector('[data-role-edit]').setAttribute('aria-label', @json(__('site.admin_roles_edit')) + ': ' + primaryName(role.name_ar, role.name_en));
                row.querySelector('[data-role-delete]').setAttribute('aria-label', @json(__('site.admin_delete')) + ': ' + primaryName(role.name_ar, role.name_en));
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

            document.querySelector('[data-role-create]').addEventListener('click', function () {
                openModal(null);
            });

            tableBody.addEventListener('click', function (event) {
                var editButton = event.target.closest('[data-role-edit]');
                var deleteButton = event.target.closest('[data-role-delete]');

                if (editButton) {
                    openModal(editButton.closest('[data-role-row]'));
                } else if (deleteButton) {
                    rowToDelete = deleteButton.closest('[data-role-row]');
                    deletePrompt.textContent = deletePrompt.dataset.template.replace(':name', primaryName(rowToDelete.dataset.nameAr, rowToDelete.dataset.nameEn));
                    deleteModal.showModal();
                }
            });

            document.querySelectorAll('[data-role-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    modal.close();
                });
            });

            selectAll.addEventListener('change', function () {
                permissionInputs.forEach(function (input) {
                    input.checked = selectAll.checked;
                });
                updatePermissionSelection();
            });

            permissionInputs.forEach(function (input) {
                input.addEventListener('change', updatePermissionSelection);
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
                showToast(@json(__('site.admin_roles_preview_deleted')));
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                nameArInput.setCustomValidity('');
                nameEnInput.setCustomValidity('');
                updatePermissionSelection();

                var nameAr = nameArInput.value.trim();
                var nameEn = nameEnInput.value.trim();
                if (!nameAr || !nameEn) {
                    var requiredMessage = @json(__('site.admin_roles_name_required'));
                    nameArInput.setCustomValidity(nameAr ? '' : requiredMessage);
                    nameEnInput.setCustomValidity(nameEn ? '' : requiredMessage);
                    (nameAr ? nameEnInput : nameArInput).reportValidity();
                    return;
                }

                var permissions = selectedPermissions();
                if (!permissions.length) {
                    permissionInputs[0].reportValidity();
                    return;
                }

                var duplicate = rows.some(function (row) {
                    return row !== activeRow && (
                        row.dataset.nameAr.trim().toLocaleLowerCase() === nameAr.toLocaleLowerCase() ||
                        row.dataset.nameEn.trim().toLocaleLowerCase() === nameEn.toLocaleLowerCase()
                    );
                });

                if (duplicate) {
                    nameArInput.setCustomValidity(@json(__('site.admin_roles_duplicate_name')));
                    nameEnInput.setCustomValidity(@json(__('site.admin_roles_duplicate_name')));
                    nameArInput.reportValidity();
                    return;
                }

                if (!form.reportValidity()) return;

                var role = {
                    id: activeRow ? activeRow.dataset.id : 'custom-' + Date.now(),
                    name_ar: nameAr,
                    name_en: nameEn,
                    description_ar: descriptionArInput.value.trim(),
                    description_en: descriptionEnInput.value.trim(),
                    permissions: permissions,
                };

                if (activeRow) {
                    updateRow(activeRow, role);
                } else {
                    var newRow = makeRow(role);
                    tableBody.appendChild(newRow);
                    rows.push(newRow);
                    updateSummary();
                }

                document.dispatchEvent(new Event('admin-table-change'));
                modal.close();
                showToast(activeRow ? @json(__('site.admin_roles_preview_updated')) : @json(__('site.admin_roles_preview_created')));
            });
        })();
    </script>
@endpush
