@extends('layouts.admin')

@section('content')
    @php
        $isArchivedScope = ($filters['scope'] ?? 'active') === 'archived';
    @endphp

    <div class="space-y-6">
        {{-- 1. Summary Stat Cards --}}
        <section aria-label="Enquiry summary metrics" class="admin-kpi-grid">
            <x-admin.stat-card
                label="Total Enquiries"
                :value="$summary['total_active']"
                icon="mail"
                :badge="$summary['archived_count'] . ' archived'"
                footnote="Active inbox submissions"
            />

            <x-admin.stat-card
                label="New Enquiries"
                :value="$summary['new_count']"
                icon="sparkles"
                badge="Needs Triage"
                footnote="Status currently set to New"
            />

            <x-admin.stat-card
                label="Unread Enquiries"
                :value="$summary['unread_count']"
                icon="inbox"
                badge="Unread"
                footnote="Opening an enquiry marks it read"
            />

            <x-admin.stat-card
                label="Resolved & Closed"
                :value="$summary['resolved_count']"
                icon="check-circle-2"
                badge="Completed"
                footnote="Handled & closed conversations"
            />
        </section>

        {{-- 2. Inbox Scope Tabs, Search, Filters, Sort & CSV Export --}}
        <x-admin.card :padded="false" :overflow-visible="true">
            {{-- Top Scope Bar & CSV Export --}}
            <div class="flex flex-col justify-between gap-3 border-b border-[var(--admin-line)] px-4 py-3.5 sm:flex-row sm:items-center sm:px-6">
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Enquiry inbox scope">
                    <a
                        href="{{ route('admin.enquiries.index', array_filter(array_merge($filters, ['scope' => null]))) }}"
                        role="tab"
                        aria-selected="{{ ! $isArchivedScope ? 'true' : 'false' }}"
                        class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition-colors {{ ! $isArchivedScope ? 'bg-[var(--admin-ink)] text-[var(--admin-bg)]' : 'text-[var(--admin-muted)] hover:bg-[var(--admin-subtle)] hover:text-[var(--admin-ink)]' }}"
                    >
                        <i data-lucide="inbox" class="h-3.5 w-3.5"></i>
                        <span>Active Inbox</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ ! $isArchivedScope ? 'bg-[#FFB5C5] text-[#141414]' : 'bg-[var(--admin-subtle)] text-[var(--admin-muted)]' }}">
                            {{ $summary['total_active'] }}
                        </span>
                    </a>

                    <a
                        href="{{ route('admin.enquiries.index', array_filter(array_merge($filters, ['scope' => 'archived']))) }}"
                        role="tab"
                        aria-selected="{{ $isArchivedScope ? 'true' : 'false' }}"
                        class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition-colors {{ $isArchivedScope ? 'bg-[var(--admin-ink)] text-[var(--admin-bg)]' : 'text-[var(--admin-muted)] hover:bg-[var(--admin-subtle)] hover:text-[var(--admin-ink)]' }}"
                    >
                        <i data-lucide="archive" class="h-3.5 w-3.5"></i>
                        <span>Archived</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $isArchivedScope ? 'bg-[#FFB5C5] text-[#141414]' : 'bg-[var(--admin-subtle)] text-[var(--admin-muted)]' }}">
                            {{ $summary['archived_count'] }}
                        </span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('admin.enquiries.export', request()->query()) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
                    >
                        <i data-lucide="download" class="h-3.5 w-3.5 text-[var(--admin-pink-ink)]"></i>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            {{-- Filter & Search Form --}}
            <form method="GET" action="{{ route('admin.enquiries.index') }}" class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)]/35 p-4 sm:px-6">
                @if ($isArchivedScope)
                    <input type="hidden" name="scope" value="archived">
                @endif

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
                    {{-- Search --}}
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="filter_q" class="sr-only">Search enquiries</label>
                        <div class="relative">
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--admin-faint)]"></i>
                            <input
                                type="search"
                                id="filter_q"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="Search ref, name, email, company..."
                                class="admin-input admin-input-search text-xs"
                            >
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="lg:col-span-2">
                        <label for="filter_status" class="sr-only">Filter by status</label>
                        <select id="filter_status" name="status" class="admin-input text-xs">
                            <option value="">All statuses</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Read / Unread --}}
                    <div class="lg:col-span-2">
                        <label for="filter_read" class="sr-only">Filter by read state</label>
                        <select id="filter_read" name="read" class="admin-input text-xs">
                            <option value="">All read states</option>
                            <option value="unread" @selected($filters['read'] === 'unread')>Unread only</option>
                            <option value="read" @selected($filters['read'] === 'read')>Read only</option>
                        </select>
                    </div>

                    {{-- Product --}}
                    <div class="lg:col-span-2">
                        <label for="filter_product" class="sr-only">Filter by product</label>
                        <select id="filter_product" name="product" class="admin-input text-xs">
                            <option value="">All products</option>
                            @foreach (config('products.public_slugs', []) as $slug)
                                @if (isset($productMap[$slug]))
                                    <option value="{{ $slug }}" @selected($filters['product'] === $slug)>{{ $productMap[$slug] }}</option>
                                @endif
                            @endforeach
                            <option value="none" @selected($filters['product'] === 'none')>No product specified</option>
                        </select>
                    </div>

                    {{-- Sort --}}
                    <div class="lg:col-span-2">
                        <label for="filter_sort" class="sr-only">Sort order</label>
                        <select id="filter_sort" name="sort" class="admin-input text-xs">
                            <option value="newest" @selected($filters['sort'] === 'newest')>Newest first</option>
                            <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest first</option>
                            <option value="name_asc" @selected($filters['sort'] === 'name_asc')>Name A–Z</option>
                            <option value="status" @selected($filters['sort'] === 'status')>By status</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold admin-btn-primary">
                            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                            <span>Apply Filters</span>
                        </button>

                        @if ($hasActiveFilters)
                            <a
                                href="{{ route('admin.enquiries.index', $isArchivedScope ? ['scope' => 'archived'] : []) }}"
                                class="inline-flex items-center gap-1 rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary"
                            >
                                <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                    <p class="text-xs text-[var(--admin-muted)]">
                        Showing <span class="font-semibold text-[var(--admin-ink)]">{{ $enquiries->total() }}</span>
                        {{ $enquiries->total() === 1 ? 'enquiry' : 'enquiries' }}
                    </p>
                </div>
            </form>

            {{-- 3. Enquiry Records: Empty State vs Responsive Mobile Cards + Desktop Table --}}
            @if ($enquiries->isEmpty())
                @if ($hasActiveFilters)
                    <x-admin.empty-state
                        icon="search"
                        title="No matching enquiries found"
                        description="Try adjusting your search query, status filter, or sort selection."
                    >
                        <a
                            href="{{ route('admin.enquiries.index', $isArchivedScope ? ['scope' => 'archived'] : []) }}"
                            class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold admin-btn-secondary"
                        >
                            <span>Clear active filters</span>
                        </a>
                    </x-admin.empty-state>
                @elseif ($isArchivedScope)
                    <x-admin.empty-state
                        icon="archive"
                        title="No archived enquiries"
                        description="Enquiries archived from your active inbox appear here and can be restored anytime."
                    />
                @else
                    <x-admin.empty-state
                        icon="mail"
                        title="No contact enquiries received yet"
                        description="Submissions from the public Contact page are stored automatically and will appear here immediately."
                    />
                @endif
            @else
                {{-- Desktop & Tablet Data Table (>= 768px) --}}
                <div class="hidden md:block overflow-x-auto lg:overflow-visible">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)]/70 text-[11px] uppercase tracking-wider text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Sender &amp; Company</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Focus &amp; Product</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Status</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Submitted</th>
                                <th scope="col" class="px-5 py-3.5 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @foreach ($enquiries as $enquiry)
                                @php
                                    $menuId = 'enquiry-menu-desktop-' . $enquiry->id;
                                    $archiveFormId = 'enquiry-archive-form-' . $enquiry->id;
                                    $restoreFormId = 'enquiry-restore-form-' . $enquiry->id;
                                    $productLabel = $enquiry->related_product
                                        ? ($productMap[$enquiry->related_product] ?? $enquiry->related_product)
                                        : null;
                                @endphp
                                <tr class="transition-colors hover:bg-[var(--admin-subtle)]/40 {{ $enquiry->isUnread() ? 'bg-[var(--admin-pink-soft)]/20' : '' }}">
                                    <td class="px-5 py-4 align-top">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1.5 flex h-2.5 w-2.5 shrink-0 items-center justify-center">
                                                @if ($enquiry->isUnread())
                                                    <span class="h-2.5 w-2.5 rounded-full bg-[#FFB5C5]" title="Unread enquiry"></span>
                                                @else
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[var(--admin-line-strong)]" title="Read"></span>
                                                @endif
                                            </span>
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a
                                                        href="{{ route('admin.enquiries.show', $enquiry->id) }}"
                                                        class="{{ $enquiry->isUnread() ? 'font-bold' : 'font-semibold' }} text-sm text-[var(--admin-ink)] hover:text-[var(--admin-pink-ink)]"
                                                    >
                                                        {{ $enquiry->full_name }}
                                                    </a>
                                                    <span class="font-mono text-[10px] text-[var(--admin-muted)]">
                                                        {{ $enquiry->reference }}
                                                    </span>
                                                </div>
                                                <p class="mt-0.5 text-xs text-[var(--admin-muted)]">
                                                    {{ $enquiry->company_name }} · {{ $enquiry->business_email }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <p class="font-medium text-[var(--admin-ink)] line-clamp-1 max-w-[260px]">
                                            {{ $enquiry->enquiry_type }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-[var(--admin-muted)] line-clamp-1 max-w-[260px]">
                                            {{ $productLabel ? 'Product: ' . $productLabel : Str::limit($enquiry->message, 60) }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <x-admin.enquiry-status-badge :status="$enquiry->status" />
                                    </td>

                                    <td class="px-4 py-4 align-top whitespace-nowrap text-[var(--admin-muted)]">
                                        <span class="block font-medium text-[var(--admin-ink)]">
                                            {{ $enquiry->submitted_at?->format('M j, Y') }}
                                        </span>
                                        <span class="block text-[11px]">
                                            {{ $enquiry->submitted_at?->format('H:i') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5 relative">
                                            <a
                                                href="{{ route('admin.enquiries.show', $enquiry->id) }}"
                                                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold admin-btn-secondary"
                                            >
                                                <span>View</span>
                                            </a>

                                            <button
                                                type="button"
                                                data-action-menu-toggle="{{ $menuId }}"
                                                aria-label="Actions for {{ $enquiry->reference }}"
                                                aria-expanded="false"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg admin-btn-secondary"
                                            >
                                                <i data-lucide="more-horizontal" class="h-4 w-4"></i>
                                            </button>

                                            {{-- Row Dropdown Menu --}}
                                            <div
                                                id="{{ $menuId }}"
                                                data-action-menu
                                                class="hidden absolute right-0 top-full z-30 mt-1.5 w-48 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-surface)] p-1.5 text-left shadow-xl"
                                            >
                                                <a
                                                    href="{{ route('admin.enquiries.show', $enquiry->id) }}"
                                                    class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--admin-ink)] hover:bg-[var(--admin-subtle)]"
                                                >
                                                    <i data-lucide="eye" class="h-3.5 w-3.5 text-[var(--admin-muted)]"></i>
                                                    <span>View Full Enquiry</span>
                                                </a>

                                                <form method="POST" action="{{ route('admin.enquiries.toggle-read', $enquiry->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="state" value="{{ $enquiry->isUnread() ? 'read' : 'unread' }}">
                                                    <button
                                                        type="submit"
                                                        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--admin-ink)] hover:bg-[var(--admin-subtle)]"
                                                    >
                                                        <i data-lucide="{{ $enquiry->isUnread() ? 'mail-open' : 'mail' }}" class="h-3.5 w-3.5 text-[var(--admin-muted)]"></i>
                                                        <span>{{ $enquiry->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                                                    </button>
                                                </form>

                                                <div class="my-1 border-t border-[var(--admin-line)]"></div>

                                                @if (! $enquiry->trashed())
                                                    @foreach (['in_progress' => 'Mark In Progress', 'contacted' => 'Mark Contacted', 'resolved' => 'Mark Resolved'] as $targetStatus => $actionLabel)
                                                        @if ($enquiry->status !== $targetStatus)
                                                            <form method="POST" action="{{ route('admin.enquiries.update-status', $enquiry->id) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="{{ $targetStatus }}">
                                                                <button
                                                                    type="submit"
                                                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs text-[var(--admin-muted)] hover:bg-[var(--admin-subtle)] hover:text-[var(--admin-ink)]"
                                                                >
                                                                    <span>{{ $actionLabel }}</span>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endforeach

                                                    <div class="my-1 border-t border-[var(--admin-line)]"></div>

                                                    <form id="{{ $archiveFormId }}" method="POST" action="{{ route('admin.enquiries.archive', $enquiry->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="button"
                                                            data-confirm-form="{{ $archiveFormId }}"
                                                            data-confirm-title="Archive enquiry {{ $enquiry->reference }}?"
                                                            data-confirm-message="This enquiry from {{ $enquiry->full_name }} will move to the Archived tab and can be restored at any time."
                                                            data-confirm-action="Archive Enquiry"
                                                            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-500/10"
                                                        >
                                                            <i data-lucide="archive" class="h-3.5 w-3.5"></i>
                                                            <span>Archive</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <form id="{{ $restoreFormId }}" method="POST" action="{{ route('admin.enquiries.restore', $enquiry->id) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button
                                                            type="button"
                                                            data-confirm-form="{{ $restoreFormId }}"
                                                            data-confirm-title="Restore enquiry {{ $enquiry->reference }}?"
                                                            data-confirm-message="This enquiry will return to the Active Inbox with all status history and internal notes preserved."
                                                            data-confirm-action="Restore Enquiry"
                                                            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-[var(--admin-pink-ink)] hover:bg-[var(--admin-pink-soft)]"
                                                        >
                                                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                                                            <span>Restore to Inbox</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Responsive Card Stack (< 768px, 320px/390px optimized) --}}
                <div class="divide-y divide-[var(--admin-line)] md:hidden">
                    @foreach ($enquiries as $enquiry)
                        @php
                            $mobileMenuId = 'enquiry-menu-mobile-' . $enquiry->id;
                            $mobileArchiveId = 'enquiry-mobile-archive-' . $enquiry->id;
                            $mobileRestoreId = 'enquiry-mobile-restore-' . $enquiry->id;
                        @endphp
                        <article class="p-4 space-y-3 {{ $enquiry->isUnread() ? 'bg-[var(--admin-pink-soft)]/20' : '' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        @if ($enquiry->isUnread())
                                            <span class="h-2 w-2 shrink-0 rounded-full bg-[#FFB5C5]" title="Unread"></span>
                                        @endif
                                        <a
                                            href="{{ route('admin.enquiries.show', $enquiry->id) }}"
                                            class="truncate text-sm {{ $enquiry->isUnread() ? 'font-bold' : 'font-semibold' }} text-[var(--admin-ink)]"
                                        >
                                            {{ $enquiry->full_name }}
                                        </a>
                                    </div>
                                    <p class="mt-0.5 truncate text-xs text-[var(--admin-muted)]">
                                        {{ $enquiry->company_name }} · {{ $enquiry->business_email }}
                                    </p>
                                </div>

                                <x-admin.enquiry-status-badge :status="$enquiry->status" />
                            </div>

                            <p class="text-xs font-medium text-[var(--admin-ink)]">
                                {{ $enquiry->enquiry_type }}
                            </p>

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                <span class="font-mono text-[11px] text-[var(--admin-muted)]">
                                    {{ $enquiry->reference }} · {{ $enquiry->submitted_at?->format('M j, H:i') }}
                                </span>

                                <div class="relative inline-flex items-center gap-1.5">
                                    <a
                                        href="{{ route('admin.enquiries.show', $enquiry->id) }}"
                                        class="rounded-lg px-3 py-1.5 text-xs font-semibold admin-btn-secondary"
                                    >
                                        View
                                    </a>

                                    <button
                                        type="button"
                                        data-action-menu-toggle="{{ $mobileMenuId }}"
                                        aria-label="Mobile actions for {{ $enquiry->reference }}"
                                        aria-expanded="false"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg admin-btn-secondary"
                                    >
                                        <i data-lucide="more-horizontal" class="h-4 w-4"></i>
                                    </button>

                                    <div
                                        id="{{ $mobileMenuId }}"
                                        data-action-menu
                                        class="hidden absolute right-0 top-full z-30 mt-1.5 w-44 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-surface)] p-1.5 shadow-xl"
                                    >
                                        <form method="POST" action="{{ route('admin.enquiries.toggle-read', $enquiry->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="state" value="{{ $enquiry->isUnread() ? 'read' : 'unread' }}">
                                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--admin-ink)] hover:bg-[var(--admin-subtle)]">
                                                <span>{{ $enquiry->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                                            </button>
                                        </form>

                                        @if (! $enquiry->trashed())
                                            <form id="{{ $mobileArchiveId }}" method="POST" action="{{ route('admin.enquiries.archive', $enquiry->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    data-confirm-form="{{ $mobileArchiveId }}"
                                                    data-confirm-title="Archive enquiry {{ $enquiry->reference }}?"
                                                    data-confirm-message="Move this enquiry to the Archived tab?"
                                                    data-confirm-action="Archive"
                                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-500/10"
                                                >
                                                    <span>Archive</span>
                                                </button>
                                            </form>
                                        @else
                                            <form id="{{ $mobileRestoreId }}" method="POST" action="{{ route('admin.enquiries.restore', $enquiry->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="button"
                                                    data-confirm-form="{{ $mobileRestoreId }}"
                                                    data-confirm-title="Restore enquiry {{ $enquiry->reference }}?"
                                                    data-confirm-message="Restore this enquiry to the Active Inbox?"
                                                    data-confirm-action="Restore"
                                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-[var(--admin-pink-ink)]"
                                                >
                                                    <span>Restore</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination Footer --}}
                @if ($enquiries->hasPages())
                    <div class="flex flex-col items-center justify-between gap-3 border-t border-[var(--admin-line)] px-4 py-3.5 text-xs sm:flex-row sm:px-6">
                        <p class="text-[var(--admin-muted)]">
                            Showing <span class="font-semibold text-[var(--admin-ink)]">{{ $enquiries->firstItem() }}</span>
                            to <span class="font-semibold text-[var(--admin-ink)]">{{ $enquiries->lastItem() }}</span>
                            of <span class="font-semibold text-[var(--admin-ink)]">{{ $enquiries->total() }}</span>
                        </p>

                        <div class="flex items-center gap-1.5">
                            @if ($enquiries->onFirstPage())
                                <span class="inline-flex items-center gap-1 rounded-lg border border-[var(--admin-line)] px-3 py-1.5 text-[var(--admin-faint)] opacity-60">
                                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                                    <span>Previous</span>
                                </span>
                            @else
                                <a href="{{ $enquiries->previousPageUrl() }}" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 font-semibold admin-btn-secondary">
                                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                                    <span>Previous</span>
                                </a>
                            @endif

                            <span class="px-2 font-mono text-[11px] text-[var(--admin-muted)]">
                                Page {{ $enquiries->currentPage() }} / {{ $enquiries->lastPage() }}
                            </span>

                            @if ($enquiries->hasMorePages())
                                <a href="{{ $enquiries->nextPageUrl() }}" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 font-semibold admin-btn-secondary">
                                    <span>Next</span>
                                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-lg border border-[var(--admin-line)] px-3 py-1.5 text-[var(--admin-faint)] opacity-60">
                                    <span>Next</span>
                                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </x-admin.card>
    </div>
@endsection
