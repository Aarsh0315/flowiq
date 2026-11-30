@extends('layouts.admin')

@section('content')
    @php
        $productLabel = $productMap[$demoRequest->interested_product] ?? $demoRequest->interested_product;
        $oldText = static function (string $key, ?string $default = null): ?string {
            $value = old($key, $default);

            return is_string($value) || $value === null ? $value : $default;
        };
        $localSlot = $demoRequest->scheduledInLocalTimezone();
        $defaultDate = $oldText('scheduled_date', $localSlot ? $localSlot->format('Y-m-d') : '');
        $defaultTime = $oldText('scheduled_time', $localSlot ? $localSlot->format('H:i') : '');
        $defaultTz = $oldText('scheduled_timezone', $demoRequest->scheduled_timezone) ?: $businessTimezone;
    @endphp

    <div class="space-y-6">
        {{-- Top Breadcrumb & Quick Actions Bar --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <a
                href="{{ route('admin.demo-requests.index', $demoRequest->trashed() ? ['scope' => 'archived'] : []) }}"
                class="inline-flex items-center gap-2 self-start rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
            >
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                <span>{{ $demoRequest->trashed() ? 'Back to Archived Requests' : 'Back to Demo Requests' }}</span>
            </a>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin.lead-source-action :submission="$demoRequest" type="demo" />

                <form method="POST" action="{{ route('admin.demo-requests.toggle-read', $demoRequest->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="state" value="{{ $demoRequest->isUnread() ? 'read' : 'unread' }}">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
                    >
                        <i data-lucide="{{ $demoRequest->isUnread() ? 'mail-open' : 'mail' }}" class="h-3.5 w-3.5"></i>
                        <span>{{ $demoRequest->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                    </button>
                </form>

                @if (! $demoRequest->trashed())
                    <form id="detail-demo-archive-form" method="POST" action="{{ route('admin.demo-requests.archive', $demoRequest->id) }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="redirect_to_index" value="1">
                        <button
                            type="button"
                            data-confirm-form="detail-demo-archive-form"
                            data-confirm-title="Archive demo request {{ $demoRequest->reference }}?"
                            data-confirm-message="This request will move out of the Active Queue into Archived. You can restore it anytime."
                            data-confirm-action="Archive Request"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-red-500/35 bg-red-500/10 px-3.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 transition-colors hover:bg-red-500/20"
                        >
                            <i data-lucide="archive" class="h-3.5 w-3.5"></i>
                            <span>Archive</span>
                        </button>
                    </form>
                @else
                    <form id="detail-demo-restore-form" method="POST" action="{{ route('admin.demo-requests.restore', $demoRequest->id) }}">
                        @csrf
                        @method('PATCH')
                        <button
                            type="button"
                            data-confirm-form="detail-demo-restore-form"
                            data-confirm-title="Restore demo request {{ $demoRequest->reference }}?"
                            data-confirm-message="Restore this demo request back to the Active Queue?"
                            data-confirm-action="Restore Request"
                            class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold admin-btn-primary"
                        >
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                            <span>Restore to Queue</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($demoRequest->trashed())
            <div class="flex items-center gap-2.5 rounded-2xl border border-[var(--admin-line-strong)] bg-[var(--admin-subtle)] px-4 py-3 text-xs text-[var(--admin-muted)]">
                <i data-lucide="archive" class="h-4 w-4 shrink-0 text-[var(--admin-pink-ink)]"></i>
                <span>
                    Archived on <strong class="text-[var(--admin-ink)]">{{ $demoRequest->deleted_at?->format('M j, Y \a\t H:i') }}</strong>. Restore to return it to the active queue.
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left Column (7 Cols): Prospect Details, Requirements & Internal Notes --}}
            <div class="space-y-6 lg:col-span-7">
                <x-admin.card title="Prospect & Business Details" :subtitle="'Reference ' . $demoRequest->reference">
                    <x-slot:headerActions>
                        <x-admin.enquiry-status-badge :status="$demoRequest->status" />
                    </x-slot:headerActions>

                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Full Name</dt>
                            <dd class="mt-1 font-display text-sm font-bold text-[var(--admin-ink)]">{{ $demoRequest->fullName() }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Business Email</dt>
                            <dd class="mt-1 flex items-center justify-between gap-2">
                                <span class="truncate font-mono text-xs text-[var(--admin-ink)]">{{ $demoRequest->business_email }}</span>
                                <button
                                    type="button"
                                    data-copy-command="{{ $demoRequest->business_email }}"
                                    class="shrink-0 rounded-md border border-[var(--admin-line)] bg-[var(--admin-surface)] px-2 py-0.5 text-[10px] font-semibold text-[var(--admin-muted)] hover:text-[var(--admin-ink)]"
                                >
                                    <span data-copy-label>Copy</span>
                                </button>
                            </dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Company Name</dt>
                            <dd class="mt-1 text-sm font-semibold text-[var(--admin-ink)]">{{ $demoRequest->company_name }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Selected Product</dt>
                            <dd class="mt-1 text-sm font-semibold text-[var(--admin-ink)]">{{ $productLabel }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Preferred Contact Method</dt>
                            <dd class="mt-1 text-sm font-semibold text-[var(--admin-ink)]">{{ $demoRequest->contactMethodLabel() }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Phone Number</dt>
                            <dd class="mt-1 text-xs font-medium text-[var(--admin-ink)]">
                                @if ($demoRequest->phone_number)
                                    {{ trim(($demoRequest->country_code ?? '') . ' ' . $demoRequest->phone_number) }}
                                @else
                                    <span class="text-[var(--admin-muted)]">Not provided</span>
                                @endif
                            </dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Country</dt>
                            <dd class="mt-1 text-xs font-medium text-[var(--admin-ink)]">{{ $demoRequest->country ?: 'Not provided' }}</dd>
                        </div>

                        <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Preferred Language</dt>
                            <dd class="mt-1 text-xs font-medium text-[var(--admin-ink)]">{{ $demoRequest->preferred_language ?: 'Not provided' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--admin-muted)]">
                            Business Requirements
                        </h3>
                        <div class="mt-2 rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/35 p-4 text-sm leading-relaxed whitespace-pre-line text-[var(--admin-ink)]">{{ $demoRequest->business_requirements }}</div>
                    </div>
                </x-admin.card>

                {{-- Internal Team Notes --}}
                <x-admin.card
                    title="Internal Notes"
                    subtitle="Private walkthrough preparation & qualification context"
                >
                    <form method="POST" action="{{ route('admin.demo-requests.update-notes', $demoRequest->id) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="internal_notes" class="sr-only">Internal notes</label>
                            <textarea
                                id="internal_notes"
                                name="internal_notes"
                                rows="4"
                                maxlength="5000"
                                placeholder="Record discovery notes, product walkthrough focus, or follow-up actions..."
                                class="admin-input text-sm"
                            >{{ $oldText('internal_notes', $demoRequest->internal_notes) }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[11px] text-[var(--admin-muted)]">
                                @if ($demoRequest->notes_updated_at)
                                    Last updated {{ $demoRequest->notes_updated_at->format('M j, Y H:i') }}
                                    @if ($demoRequest->notesAuthor)
                                        by <strong class="text-[var(--admin-ink)]">{{ $demoRequest->notesAuthor->name }}</strong>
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

            {{-- Right Column (5 Cols): Manual Demo Scheduling, Workflow Status & Audit Metadata --}}
            <div class="space-y-6 lg:col-span-5">
                {{-- Manual Demo Scheduling --}}
                <x-admin.card title="Demo Scheduling" subtitle="Assign date, time, timezone & optional meeting link">
                    @if ($localSlot)
                        <div class="mb-4 rounded-xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] p-3.5 text-xs">
                            <p class="font-display font-bold text-[var(--admin-ink)]">
                                Scheduled Slot
                            </p>
                            <p class="mt-1 font-medium text-[var(--admin-ink)]">
                                {{ $localSlot->format('D, M j, Y · H:i') }} ({{ $demoRequest->scheduled_timezone ?? 'UTC' }})
                            </p>
                            <p class="mt-0.5 font-mono text-[11px] text-[var(--admin-muted)]">
                                UTC: {{ $demoRequest->scheduled_at?->utc()->format('Y-m-d H:i') }}
                            </p>
                            @if ($demoRequest->meeting_link)
                                <a
                                    href="{{ $demoRequest->meeting_link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 inline-flex items-center gap-1 font-semibold text-[var(--admin-pink-ink)] hover:underline"
                                >
                                    <span>Open Meeting Link</span>
                                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                </a>
                            @endif
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.demo-requests.update-schedule', $demoRequest->id) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="scheduled_date" class="block text-xs font-semibold text-[var(--admin-ink)]">
                                    Date <span class="text-[var(--admin-pink-ink)]">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="scheduled_date"
                                    name="scheduled_date"
                                    value="{{ $defaultDate }}"
                                    required
                                    class="mt-1.5 admin-input text-xs"
                                >
                            </div>

                            <div>
                                <label for="scheduled_time" class="block text-xs font-semibold text-[var(--admin-ink)]">
                                    Time (24h) <span class="text-[var(--admin-pink-ink)]">*</span>
                                </label>
                                <input
                                    type="time"
                                    id="scheduled_time"
                                    name="scheduled_time"
                                    value="{{ $defaultTime }}"
                                    required
                                    class="mt-1.5 admin-input text-xs"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="scheduled_timezone" class="block text-xs font-semibold text-[var(--admin-ink)]">
                                Timezone <span class="text-[var(--admin-pink-ink)]">*</span>
                            </label>
                            <select id="scheduled_timezone" name="scheduled_timezone" class="mt-1.5 admin-input text-xs">
                                @foreach ($timezones as $tzKey => $tzLabel)
                                    <option value="{{ $tzKey }}" @selected($defaultTz === $tzKey)>{{ $tzLabel }}</option>
                                @endforeach
                                @if (! array_key_exists($defaultTz, $timezones))
                                    <option value="{{ $defaultTz }}" selected>{{ $defaultTz }}</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="meeting_link" class="block text-xs font-semibold text-[var(--admin-ink)]">
                                Meeting Link <span class="font-normal text-[var(--admin-muted)]">(Optional · HTTPS)</span>
                            </label>
                            <input
                                type="url"
                                id="meeting_link"
                                name="meeting_link"
                                value="{{ $oldText('meeting_link', $demoRequest->meeting_link) }}"
                                placeholder="https://meet.example.com/your-room"
                                class="mt-1.5 admin-input text-xs"
                            >
                            <p class="mt-1 text-[11px] text-[var(--admin-muted)]">
                                Paste an existing meeting URL if applicable. Meeting links are never generated automatically.
                            </p>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">
                            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                            <span>{{ $localSlot ? 'Update Demo Schedule' : 'Schedule Walkthrough' }}</span>
                        </button>
                    </form>

                    @if ($localSlot)
                        <form method="POST" action="{{ route('admin.demo-requests.update-schedule', $demoRequest->id) }}" class="mt-2.5">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="clear_schedule" value="1">
                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold admin-btn-secondary">
                                Clear Scheduled Slot
                            </button>
                        </form>
                    @endif
                </x-admin.card>

                {{-- Workflow Status --}}
                <x-admin.card title="Workflow Status" subtitle="Validated stage transitions">
                    <form method="POST" action="{{ route('admin.demo-requests.update-status', $demoRequest->id) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="demo_status_select" class="block text-xs font-semibold text-[var(--admin-ink)]">
                                Current Status
                            </label>
                            <select id="demo_status_select" name="status" class="mt-1.5 admin-input text-xs">
                                @foreach ($statuses as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected($demoRequest->status === $value)
                                        @disabled(! $demoRequest->canTransitionTo($value) || ($value === 'scheduled' && ! $localSlot && $demoRequest->status !== $value))
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">
                            <span>Update Status</span>
                        </button>
                    </form>
                </x-admin.card>

                {{-- Audit Metadata --}}
                <x-admin.card title="Submission Metadata" subtitle="Audit & read timestamps">
                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Reference</dt>
                            <dd class="font-mono font-semibold text-[var(--admin-ink)]">{{ $demoRequest->reference }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Submitted</dt>
                            <dd class="font-medium text-[var(--admin-ink)]">{{ $demoRequest->submitted_at?->format('M j, Y H:i:s') }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Read Status</dt>
                            <dd class="font-medium text-[var(--admin-ink)]">
                                @if ($demoRequest->read_at)
                                    Read · {{ $demoRequest->read_at->format('M j, H:i') }}
                                @else
                                    <span class="font-semibold text-[var(--admin-pink-ink)]">Unread</span>
                                @endif
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-2 border-b border-[var(--admin-line)] pb-2.5">
                            <dt class="text-[var(--admin-muted)]">Consent Logged</dt>
                            <dd class="font-medium text-[var(--admin-ink)]">{{ $demoRequest->privacy_consent ? 'Yes' : 'No' }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-[var(--admin-muted)]">Source IP</dt>
                            <dd class="font-mono text-[11px] text-[var(--admin-muted)]">{{ $demoRequest->ip_address ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </x-admin.card>
            </div>
        </div>
    </div>
@endsection
