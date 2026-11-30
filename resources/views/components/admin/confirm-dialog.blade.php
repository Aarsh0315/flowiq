<div
    data-admin-confirm-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="admin-confirm-title"
    aria-describedby="admin-confirm-description"
    class="fixed inset-0 z-[70] hidden items-center justify-center p-4"
>
    <div
        data-admin-confirm-backdrop
        class="fixed inset-0 bg-black/65 backdrop-blur-xs"
    ></div>

    <div class="relative z-10 w-full max-w-md rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-surface)] p-6 shadow-2xl">
        <div class="flex items-start gap-3.5">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]">
                <i data-lucide="alert-circle" class="h-5 w-5"></i>
            </span>

            <div class="min-w-0 flex-1">
                <h3 id="admin-confirm-title" data-confirm-modal-title class="font-display text-base font-bold text-[var(--admin-ink)]">
                    Confirm action
                </h3>
                <p id="admin-confirm-description" data-confirm-modal-message class="mt-1.5 text-xs leading-relaxed text-[var(--admin-muted)]">
                    Are you sure you want to proceed with this action?
                </p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2.5">
            <button
                type="button"
                data-confirm-modal-cancel
                class="rounded-xl px-4 py-2 text-xs font-semibold admin-btn-secondary"
            >
                Cancel
            </button>
            <button
                type="button"
                data-confirm-modal-accept
                class="rounded-xl px-4 py-2 text-xs font-semibold admin-btn-primary"
            >
                Confirm
            </button>
        </div>
    </div>
</div>
