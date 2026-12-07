<dialog class="admin-modal admin-confirm-modal" data-delete-modal aria-labelledby="admin-delete-modal-title">
    <span class="admin-confirm-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
            <path d="M12 8v5m0 3h.01M10.3 3.8 2.8 17.2A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.8L13.7 3.8a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
    <h2 id="admin-delete-modal-title">{{ $title }}</h2>
    <p class="admin-modal-description" data-delete-prompt data-template="{{ $prompt }}"></p>
    <p class="admin-modal-preview-note">{{ __('site.admin_delete_preview_note') }}</p>
    <div class="admin-modal-actions">
        <button class="admin-modal-cancel" type="button" data-delete-cancel>{{ __('site.admin_cancel') }}</button>
        <button class="admin-danger-button" type="button" data-delete-confirm>{{ __('site.admin_delete_confirm') }}</button>
    </div>
</dialog>
