@extends('layouts.admin')

@section('content')
    @php
        $productLabel = $enquiry->related_product
            ? ($productMap[$enquiry->related_product] ?? $enquiry->related_product)
            : 'Not specified';
    @endphp

    <div class="space-y-6">
        {{-- Top Breadcrumb & Quick Actions Bar --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <a
                href="{{ route('admin.enquiries.index', $enquiry->trashed() ? ['scope' => 'archived'] : []) }}"
                class="inline-flex items-center gap-2 self-start rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
            >
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                <span>{{ $enquiry->trashed() ? 'Back to Archived Enquiries' : 'Back to Contact Enquiries' }}</span>
            </a>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin.lead-source-action :submission="$enquiry" type="enquiry" />

                <form method="POST" action="{{ route('admin.enquiries.toggle-read', $enquiry->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="state" value="{{ $enquiry->isUnread() ? 'read' : 'unread' }}">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
                    >
                        <i data-lucide="{{ $enquiry->isUnread() ? 'mail-open' : 'mail' }}" class="h-3.5 w-3.5"></i>
                        <span>{{ $enquiry->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                    </button>
                </form>

                @if (! $enquiry->trashed())
                    <form id="detail-archive-form" method="POST" action="{{ route('admin.enquiries.archive', $enquiry->id) }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="redirect_to_index" value="1">
                        <button
                            type="button"
                            data-confirm-form="detail-archive-form"
                            data-confirm-title="Archive enquiry {{ $enquiry->reference }}?"
                            data-confirm-message="This enquiry will move out of the Active Inbox into Archived. You can restore it anytime."
                            data-confirm-action="Archive Enquiry"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-red-500/35 bg-red-500/10 px-3.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 transition-colors hover:bg-red-500/20"
                        >
                            <i data-lucide="archive" class="h-3.5 w-3.5"></i>
                            <span>Archive</span>
                        </button>
                    </form>
                @else
                    <form id="detail-restore-form" method="POST" action="{{ route('admin.enquiries.restore', $enquiry->id) }}">
                        @csrf
                        @method('PATCH')
                        <button
                            type="button"
                            data-confirm-form="detail-restore-form"
                            data-confirm-title="Restore enquiry {{ $enquiry->reference }}?"
                            data-confirm-message="Restore this enquiry back to the Active Inbox?"
                            data-confirm-action="Restore Enquiry"
                            class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold admin-btn-primary"
                        >
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                            <span>Restore to Inbox</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($enquiry->trashed())
            <div class="flex items-center gap-2.5 rounded-2xl border border-[var(--admin-line-strong)] bg-[var(--admin-subtle)] px-4 py-3 text-xs text-[var(--admin-muted)]">
                <i data-lucide="archive" class="h-4 w-4 shrink-0 text-[var(--admin-pink-ink)]"></i>
                <span>
                    Archived on <strong class="text-[var(--admin-ink)]">{{ $enquiry->deleted_at?->format('M j, Y \a\t H:i') }}</strong>. Restore to return it to the active queue.
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left Column (8 Cols): Complete Customer Details & Message --}}
            <div class="space-y-6 lg:col-span-8">
                <x-admin.card title="Customer & Enquiry Details" :subtitle="'Reference ' . $enquiry->reference">
                    <x-slot:headerActions>
                        <x-admin.enquiry-status-badge :status="$enquiry->status" />
                    </x-slot:headerActions>

                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Full Name</dt>
                            <dd class="mt-1 font-display text-sm font-bold text-[var(--admin-ink)]">{{ $enquiry->full_name }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Business Email</dt>
                            <dd class="mt-1 flex items-center justify-between gap-2">
                                <span class="truncate font-mono text-xs text-[var(--admin-ink)]">{{ $enquiry->business_email }}</span>
                                <button
                                    type="button"
                                    data-copy-command="{{ $enquiry->business_email }}"
                                    class="shrink-0 rounded-md border border-[var(--admin-line)] bg-[var(--admin-surface)] px-2 py-0.5 text-[10px] font-semibold text-[var(--admin-muted)] hover:text-[var(--admin-ink)]"
                                >
                                    <span data-copy-label>Copy</span>
                                </button>
                            </dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Company Name</dt>
                            <dd class="mt-1 text-sm font-semibold text-[var(--admin-ink)]">{{ $enquiry->company_name }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Product of Interest</dt>
                            <dd class="mt-1 text-sm font-semibold text-[var(--admin-ink)]">{{ $productLabel }}</dd>
                        </div>

                        <div class="sm:col-span-2 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Enquiry Focus</dt>
                            <dd class="mt-1 text-sm font-semibold text-[var(--admin-ink)]">{{ $enquiry->enquiry_type }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--admin-muted)]">
                            Project or Workflow Overview
                        </h3>
                        <div class="mt-2 rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/35 p-4 text-sm leading-relaxed whitespace-pre-line text-[var(--admin-ink)]">{{ $enquiry->message }}</div>
                    </div>
                </x-admin.card>

                {{-- Internal Team Notes --}}
                <x-admin.card
                    title="Internal Notes"
                    subtitle="Private administrator context — never visible to public visitors"
                >
                    <form method="POST" action="{{ route('admin.enquiries.update-notes', $enquiry->id) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="internal_notes" class="sr-only">Internal notes</label>
                            <textarea
                                id="internal_notes"
                                name="internal_notes"
                                rows="4"
                                maxlength="5000"
                                placeholder="Record triage notes, follow-up summaries, or qualification context..."
                                class="admin-input text-sm"
                            >{{ old('internal_notes', $enquiry->internal_notes) }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[11px] text-[var(--admin-muted)]">
                                @if ($enquiry->notes_updated_at)
                                    Last updated {{ $enquiry->notes_updated_at->format('M j, Y H:i') }}
                                    @if ($enquiry->notesAuthor)
                                        by <strong class="text-[var(--admin-ink)]">{{ $enquiry->notesAuthor->name }}</strong>
                                    @endif
                                @else
                                    No internal notes recorded yet.
                                @endif
                            </p>

                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">
                                <span>Save Notes</span>
                            </button>
                        </div>
                    </form>
                </x-admin.card>
            </div>

            {{-- Right Column (4 Cols): Status Workflow & Submission Audit Metadata --}}
            <div class="space-y-6 lg:col-span-4">
                <x-admin.card title="Workflow Status" subtitle="Update triage progression">
                    <form method="POST" action="{{ route('admin.enquiries.update-status', $enquiry->id) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="enquiry_status_select" class="block text-xs font-semibold text-[var(--admin-ink)]">
                                Current Status
                            </label>
                            <select id="enquiry_status_select" name="status" class="mt-1.5 admin-input text-xs">
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">
                            <span>Update Status</span>
                        </button>
                    </form>
                </x-admin.card>

                <x-admin.card title="Submission Metadata" subtitle="Audit & read timestamps">
                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Reference</dt>
                            <dd class="font-mono font-semibold text-[var(--admin-ink)]">{{ $enquiry->reference }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Submitted</dt>
                            <dd class="font-medium text-[var(--admin-ink)]">{{ $enquiry->submitted_at?->format('M j, Y H:i:s') }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Read Status</dt>
                            <dd class="font-medium text-[var(--admin-ink)]">
                                @if ($enquiry->read_at)
                                    Read · {{ $enquiry->read_at->format('M j, H:i') }}
                                @else
                                    <span class="font-semibold text-[var(--admin-pink-ink)]">Unread</span>
                                @endif
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Consent Logged</dt>
                            <dd class="font-medium text-[var(--admin-ink)]">{{ $enquiry->privacy_consent ? 'Yes' : 'No' }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-[var(--admin-muted)]">Source IP</dt>
                            <dd class="font-mono text-[11px] text-[var(--admin-muted)]">{{ $enquiry->ip_address ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </x-admin.card>
            </div>
        </div>
    </div>
@endsection
