@extends('layouts.admin')

@section('content')
    @php
        $isArchivedScope = ($filters['scope'] ?? 'active') === 'archived';
    @endphp

    <div class="space-y-6">
        {{-- 1. Summary KPI Stat Cards --}}
        <section aria-label="Demo request summary metrics" class="admin-kpi-grid">
            <x-admin.stat-card
                label="Total Demo Requests"
                :value="$summary['total_active']"
                icon="calendar"
                :badge="$summary['archived_count'] . ' archived'"
                footnote="Active walkthrough queue"
            />

            <x-admin.stat-card
                label="New Demo Requests"
                :value="$summary['new_count']"
                icon="sparkles"
                badge="Needs Outreach"
                footnote="Status currently set to New"
            />

            <x-admin.stat-card
                label="Upcoming Scheduled"
                :value="$summary['upcoming_scheduled']"
                icon="clock"
                badge="Scheduled"
                footnote="Confirmed upcoming walkthroughs"
            />

            <x-admin.stat-card
                label="Unread Requests"
                :value="$summary['unread_count']"
                icon="inbox"
                badge="Unread"
                footnote="Opening a request marks it read"
            />
        </section>

        {{-- 2. Scope Tabs, Search, Filters, Sort & CSV Export --}}
        <x-admin.card :padded="false" :overflow-visible="true">
            {{-- Top Scope Bar & CSV Export --}}
            <div class="flex flex-col justify-between gap-3 border-b border-[var(--admin-line)] px-4 py-3.5 sm:flex-row sm:items-center sm:px-6">
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Demo request scope">
                    <a
                        href="{{ route('admin.demo-requests.index', array_filter(array_merge($filters, ['scope' => null]))) }}"
                        role="tab"
                        aria-selected="{{ ! $isArchivedScope ? 'true' : 'false' }}"
                        class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition-colors {{ ! $isArchivedScope ? 'bg-[var(--admin-ink)] text-[var(--admin-bg)]' : 'text-[var(--admin-muted)] hover:bg-[var(--admin-subtle)] hover:text-[var(--admin-ink)]' }}"
                    >
                        <i data-lucide="inbox" class="h-3.5 w-3.5"></i>
                        <span>Active Queue</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ ! $isArchivedScope ? 'bg-[#FFB5C5] text-[#141414]' : 'bg-[var(--admin-subtle)] text-[var(--admin-muted)]' }}">
                            {{ $summary['total_active'] }}
                        </span>
                    </a>

                    <a
                        href="{{ route('admin.demo-requests.index', array_filter(array_merge($filters, ['scope' => 'archived']))) }}"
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
                        href="{{ route('admin.demo-requests.export', request()->query()) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"
                    >
                        <i data-lucide="download" class="h-3.5 w-3.5 text-[var(--admin-pink-ink)]"></i>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            {{-- Filter & Search Form --}}
            <form method="GET" action="{{ route('admin.demo-requests.index') }}" class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)]/35 p-4 sm:px-6">
                @if ($isArchivedScope)
                    <input type="hidden" name="scope" value="archived">
                @endif

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
                    {{-- Search --}}
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="demo_filter_q" class="sr-only">Search demo requests</label>
                        <div class="relative">
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--admin-faint)]"></i>
                            <input
                                type="search"
                                id="demo_filter_q"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="Search ref, name, email, company..."
                                class="admin-input admin-input-search text-xs"
                            >
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="lg:col-span-2">
                        <label for="demo_filter_status" class="sr-only">Filter by status</label>
                        <select id="demo_filter_status" name="status" class="admin-input text-xs">
                            <option value="">All statuses</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Read / Unread --}}
                    <div class="lg:col-span-2">
                        <label for="demo_filter_read" class="sr-only">Filter by read state</label>
                        <select id="demo_filter_read" name="read" class="admin-input text-xs">
                            <option value="">All read states</option>
                            <option value="unread" @selected($filters['read'] === 'unread')>Unread only</option>
                            <option value="read" @selected($filters['read'] === 'read')>Read only</option>
                        </select>
                    </div>

                    {{-- Product --}}
                    <div class="lg:col-span-2">
                        <label for="demo_filter_product" class="sr-only">Filter by product</label>
                        <select id="demo_filter_product" name="product" class="admin-input text-xs">
                            <option value="">All products</option>
                            @foreach (config('products.public_slugs', []) as $slug)
                                @if (isset($productMap[$slug]))
                                    <option value="{{ $slug }}" @selected($filters['product'] === $slug)>{{ $productMap[$slug] }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort --}}
                    <div class="lg:col-span-2">
                        <label for="demo_filter_sort" class="sr-only">Sort order</label>
                        <select id="demo_filter_sort" name="sort" class="admin-input text-xs">
                            <option value="newest" @selected($filters['sort'] === 'newest')>Newest first</option>
                            <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest first</option>
                            <option value="scheduled_soonest" @selected($filters['sort'] === 'scheduled_soonest')>Scheduled soonest</option>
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
                                href="{{ route('admin.demo-requests.index', $isArchivedScope ? ['scope' => 'archived'] : []) }}"
                                class="inline-flex items-center gap-1 rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary"
                            >
                                <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                    <p class="text-xs text-[var(--admin-muted)]">
                        Showing <span class="font-semibold text-[var(--admin-ink)]">{{ $demoRequests->total() }}</span>
                        {{ $demoRequests->total() === 1 ? 'request' : 'requests' }}
                    </p>
                </div>
            </form>

            {{-- 3. Demo Request Records: Empty State vs Responsive Mobile Cards + Desktop Table --}}
            @if ($demoRequests->isEmpty())
                @if ($hasActiveFilters)
                    <x-admin.empty-state
                        icon="search"
                        title="No matching demo requests found"
                        description="Try adjusting your search query, product filter, or status selection."
                    >
                        <a
                            href="{{ route('admin.demo-requests.index', $isArchivedScope ? ['scope' => 'archived'] : []) }}"
                            class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold admin-btn-secondary"
                        >
                            <span>Clear active filters</span>
                        </a>
                    </x-admin.empty-state>
                @elseif ($isArchivedScope)
                    <x-admin.empty-state
                        icon="archive"
                        title="No archived demo requests"
                        description="Archived demo requests appear here and can be restored anytime."
                    />
                @else
                    <x-admin.empty-state
                        icon="calendar"
                        title="No demo requests received yet"
                        description="Submissions from the public Book a Demo page are stored automatically and appear here immediately."
                    />
                @endif
            @else
                {{-- Desktop & Tablet Data Table (>= 768px) --}}
                <div class="hidden md:block overflow-x-auto lg:overflow-visible">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)]/70 text-[11px] uppercase tracking-wider text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Prospect &amp; Company</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Product &amp; Schedule</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Status</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Submitted</th>
                                <th scope="col" class="px-5 py-3.5 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @foreach ($demoRequests as $demo)
                                @php
                                    $menuId = 'demo-menu-desktop-' . $demo->id;
                                    $archiveFormId = 'demo-archive-form-' . $demo->id;
                                    $restoreFormId = 'demo-restore-form-' . $demo->id;
                                    $productLabel = $productMap[$demo->interested_product] ?? $demo->interested_product;
                                    $localScheduled = $demo->scheduledInLocalTimezone();
                                @endphp
                                <tr class="transition-colors hover:bg-[var(--admin-subtle)]/40 {{ $demo->isUnread() ? 'bg-[var(--admin-pink-soft)]/20' : '' }}">
                                    <td class="px-5 py-4 align-top">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1.5 flex h-2.5 w-2.5 shrink-0 items-center justify-center">
                                                @if ($demo->isUnread())
                                                    <span class="h-2.5 w-2.5 rounded-full bg-[#FFB5C5]" title="Unread demo request"></span>
                                                @else
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[var(--admin-line-strong)]" title="Read"></span>
                                                @endif
                                            </span>
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a
                                                        href="{{ route('admin.demo-requests.show', $demo->id) }}"
                                                        class="{{ $demo->isUnread() ? 'font-bold' : 'font-semibold' }} text-sm text-[var(--admin-ink)] hover:text-[var(--admin-pink-ink)]"
                                                    >
                                                        {{ $demo->fullName() }}
                                                    </a>
                                                    <span class="font-mono text-[10px] text-[var(--admin-muted)]">
                                                        {{ $demo->reference }}
                                                    </span>
                                                </div>
                                                <p class="mt-0.5 text-xs text-[var(--admin-muted)]">
                                                    {{ $demo->company_name }} · {{ $demo->business_email }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <p class="font-semibold text-[var(--admin-ink)] line-clamp-1 max-w-[260px]">
                                            {{ $productLabel }}
                                        </p>
                                        @if ($localScheduled)
                                            <p class="mt-0.5 flex items-center gap-1 text-[11px] font-medium text-[var(--admin-pink-ink)]">
                                                <i data-lucide="clock" class="h-3 w-3 shrink-0"></i>
                                                <span>{{ $localScheduled->format('M j, Y H:i') }} ({{ $demo->scheduled_timezone ?? 'UTC' }})</span>
                                            </p>
                                        @else
                                            <p class="mt-0.5 text-[11px] text-[var(--admin-muted)] line-clamp-1 max-w-[260px]">
                                                Prefers {{ $demo->contactMethodLabel() }} · Not scheduled yet
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <x-admin.enquiry-status-badge :status="$demo->status" />
                                    </td>

                                    <td class="px-4 py-4 align-top whitespace-nowrap text-[var(--admin-muted)]">
                                        <span class="block font-medium text-[var(--admin-ink)]">
                                            {{ $demo->submitted_at?->format('M j, Y') }}
                                        </span>
                                        <span class="block text-[11px]">
                                            {{ $demo->submitted_at?->format('H:i') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5 relative">
                                            <a
                                                href="{{ route('admin.demo-requests.show', $demo->id) }}"
                                                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold admin-btn-secondary"
                                            >
                                                <span>View</span>
                                            </a>

                                            <button
                                                type="button"
                                                data-action-menu-toggle="{{ $menuId }}"
                                                aria-label="Actions for {{ $demo->reference }}"
                                                aria-expanded="false"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg admin-btn-secondary"
                                            >
                                                <i data-lucide="more-horizontal" class="h-4 w-4"></i>
                                            </button>

                                            {{-- Row Dropdown Menu --}}
                                            <div
                                                id="{{ $menuId }}"
                                                data-action-menu
                                                class="hidden absolute right-0 top-full z-30 mt-1.5 w-52 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-surface)] p-1.5 text-left shadow-xl"
                                            >
                                                <a
                                                    href="{{ route('admin.demo-requests.show', $demo->id) }}"
                                                    class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--admin-ink)] hover:bg-[var(--admin-subtle)]"
                                                >
                                                    <i data-lucide="eye" class="h-3.5 w-3.5 text-[var(--admin-muted)]"></i>
                                                    <span>View &amp; Schedule</span>
                                                </a>

                                                <form method="POST" action="{{ route('admin.demo-requests.toggle-read', $demo->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="state" value="{{ $demo->isUnread() ? 'read' : 'unread' }}">
                                                    <button
                                                        type="submit"
                                                        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--admin-ink)] hover:bg-[var(--admin-subtle)]"
                                                    >
                                                        <i data-lucide="{{ $demo->isUnread() ? 'mail-open' : 'mail' }}" class="h-3.5 w-3.5 text-[var(--admin-muted)]"></i>
                                                        <span>{{ $demo->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                                                    </button>
                                                </form>

                                                <div class="my-1 border-t border-[var(--admin-line)]"></div>

                                                @if (! $demo->trashed())
                                                    @foreach (['contacted' => 'Mark Contacted', 'completed' => 'Mark Completed', 'cancelled' => 'Mark Cancelled'] as $targetStatus => $actionLabel)
                                                        @if ($demo->status !== $targetStatus && $demo->canTransitionTo($targetStatus))
                                                            <form method="POST" action="{{ route('admin.demo-requests.update-status', $demo->id) }}">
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

                                                    <form id="{{ $archiveFormId }}" method="POST" action="{{ route('admin.demo-requests.archive', $demo->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="button"
                                                            data-confirm-form="{{ $archiveFormId }}"
                                                            data-confirm-title="Archive demo request {{ $demo->reference }}?"
                                                            data-confirm-message="This request from {{ $demo->fullName() }} will move to Archived and can be restored anytime."
                                                            data-confirm-action="Archive Request"
                                                            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-500/10"
                                                        >
                                                            <i data-lucide="archive" class="h-3.5 w-3.5"></i>
                                                            <span>Archive</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <form id="{{ $restoreFormId }}" method="POST" action="{{ route('admin.demo-requests.restore', $demo->id) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button
                                                            type="button"
                                                            data-confirm-form="{{ $restoreFormId }}"
                                                            data-confirm-title="Restore demo request {{ $demo->reference }}?"
                                                            data-confirm-message="Restore this request to the Active Queue with schedule and notes preserved?"
                                                            data-confirm-action="Restore Request"
                                                            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-[var(--admin-pink-ink)] hover:bg-[var(--admin-pink-soft)]"
                                                        >
                                                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                                                            <span>Restore to Queue</span>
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
                    @foreach ($demoRequests as $demo)
                        @php
                            $mobileMenuId = 'demo-menu-mobile-' . $demo->id;
                            $mobileArchiveId = 'demo-mobile-archive-' . $demo->id;
                            $mobileRestoreId = 'demo-mobile-restore-' . $demo->id;
                            $mobileProductLabel = $productMap[$demo->interested_product] ?? $demo->interested_product;
                            $mobileLocalScheduled = $demo->scheduledInLocalTimezone();
                        @endphp
                        <article class="p-4 space-y-3 {{ $demo->isUnread() ? 'bg-[var(--admin-pink-soft)]/20' : '' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        @if ($demo->isUnread())
                                            <span class="h-2 w-2 shrink-0 rounded-full bg-[#FFB5C5]" title="Unread"></span>
                                        @endif
                                        <a
                                            href="{{ route('admin.demo-requests.show', $demo->id) }}"
                                            class="truncate text-sm {{ $demo->isUnread() ? 'font-bold' : 'font-semibold' }} text-[var(--admin-ink)]"
                                        >
                                            {{ $demo->fullName() }}
                                        </a>
                                    </div>
                                    <p class="mt-0.5 truncate text-xs text-[var(--admin-muted)]">
                                        {{ $demo->company_name }} · {{ $demo->business_email }}
                                    </p>
                                </div>

                                <x-admin.enquiry-status-badge :status="$demo->status" />
                            </div>

                            <div class="text-xs">
                                <p class="font-semibold text-[var(--admin-ink)]">{{ $mobileProductLabel }}</p>
                                @if ($mobileLocalScheduled)
                                    <p class="mt-0.5 text-[11px] font-medium text-[var(--admin-pink-ink)]">
                                        Scheduled: {{ $mobileLocalScheduled->format('M j, Y H:i') }} ({{ $demo->scheduled_timezone ?? 'UTC' }})
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                <span class="font-mono text-[11px] text-[var(--admin-muted)]">
                                    {{ $demo->reference }} · {{ $demo->submitted_at?->format('M j, H:i') }}
                                </span>

                                <div class="relative inline-flex items-center gap-1.5">
                                    <a
                                        href="{{ route('admin.demo-requests.show', $demo->id) }}"
                                        class="rounded-lg px-3 py-1.5 text-xs font-semibold admin-btn-secondary"
                                    >
                                        View
                                    </a>

                                    <button
                                        type="button"
                                        data-action-menu-toggle="{{ $mobileMenuId }}"
                                        aria-label="Mobile actions for {{ $demo->reference }}"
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
                                        <form method="POST" action="{{ route('admin.demo-requests.toggle-read', $demo->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="state" value="{{ $demo->isUnread() ? 'read' : 'unread' }}">
                                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-[var(--admin-ink)] hover:bg-[var(--admin-subtle)]">
                                                <span>{{ $demo->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                                            </button>
                                        </form>

                                        @if (! $demo->trashed())
                                            <form id="{{ $mobileArchiveId }}" method="POST" action="{{ route('admin.demo-requests.archive', $demo->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    data-confirm-form="{{ $mobileArchiveId }}"
                                                    data-confirm-title="Archive demo request {{ $demo->reference }}?"
                                                    data-confirm-message="Move this request to Archived?"
                                                    data-confirm-action="Archive"
                                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-500/10"
                                                >
                                                    <span>Archive</span>
                                                </button>
                                            </form>
                                        @else
                                            <form id="{{ $mobileRestoreId }}" method="POST" action="{{ route('admin.demo-requests.restore', $demo->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="button"
                                                    data-confirm-form="{{ $mobileRestoreId }}"
                                                    data-confirm-title="Restore demo request {{ $demo->reference }}?"
                                                    data-confirm-message="Restore this request to Active Queue?"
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
                @if ($demoRequests->hasPages())
                    <div class="flex flex-col items-center justify-between gap-3 border-t border-[var(--admin-line)] px-4 py-3.5 text-xs sm:flex-row sm:px-6">
                        <p class="text-[var(--admin-muted)]">
                            Showing <span class="font-semibold text-[var(--admin-ink)]">{{ $demoRequests->firstItem() }}</span>
                            to <span class="font-semibold text-[var(--admin-ink)]">{{ $demoRequests->lastItem() }}</span>
                            of <span class="font-semibold text-[var(--admin-ink)]">{{ $demoRequests->total() }}</span>
                        </p>

                        <div class="flex items-center gap-1.5">
                            @if ($demoRequests->onFirstPage())
                                <span class="inline-flex items-center gap-1 rounded-lg border border-[var(--admin-line)] px-3 py-1.5 text-[var(--admin-faint)] opacity-60">
                                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                                    <span>Previous</span>
                                </span>
                            @else
                                <a href="{{ $demoRequests->previousPageUrl() }}" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 font-semibold admin-btn-secondary">
                                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                                    <span>Previous</span>
                                </a>
                            @endif

                            <span class="px-2 font-mono text-[11px] text-[var(--admin-muted)]">
                                Page {{ $demoRequests->currentPage() }} / {{ $demoRequests->lastPage() }}
                            </span>

                            @if ($demoRequests->hasMorePages())
                                <a href="{{ $demoRequests->nextPageUrl() }}" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 font-semibold admin-btn-secondary">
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
