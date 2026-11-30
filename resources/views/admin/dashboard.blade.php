@extends('layouts.admin')

@section('content')
    <div class="space-y-6 lg:space-y-8">
        {{-- Phase Status Banner --}}
        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#141414] text-[#FFB5C5]">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                </span>
                <div>
                    <p class="font-display text-sm font-bold text-[var(--admin-ink)]">
                        Welcome back, {{ $adminUser?->name ?? 'Administrator' }}
                    </p>
                    <p class="mt-0.5 text-xs text-[var(--admin-muted)]">
                        Contact Enquiries is live: {{ $enquirySummary['total'] ?? 0 }} total ({{ $enquirySummary['new'] ?? 0 }} new, {{ $enquirySummary['unread'] ?? 0 }} unread) · Demo Requests: {{ $demoSummary['total'] ?? 0 }} total ({{ $demoSummary['new'] ?? 0 }} new, {{ $demoSummary['upcoming_scheduled'] ?? 0 }} upcoming).
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
                <a href="{{ route('admin.leads.follow-ups.index') }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">Follow-ups</a>
                <a
                    href="{{ route('admin.demo-requests.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary"
                >
                    <span>Demo Requests</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        {{-- KPI Summary --}}
        <section aria-label="Key metrics" class="admin-kpi-grid">
            @foreach ($metrics as $metric)
                <x-admin.stat-card
                    :label="$metric['label']"
                    :value="$metric['value']"
                    :icon="$metric['icon']"
                    :badge="$metric['badge']"
                    :footnote="$metric['footnote']"
                />
            @endforeach
        </section>

        <x-admin.lead-pipeline-summary :summary="$leadSummary" />

        {{-- 2. Analytics Charts Row (Live Enquiry Activity & Live Product Interest Chart) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Enquiry Activity Chart --}}
            <x-admin.card
                title="Enquiry Activity"
                subtitle="Daily contact enquiries and demo requests"
                class="lg:col-span-7"
            >
                <x-slot:headerActions>
                    <div class="inline-flex items-center rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] p-0.5 text-[11px] font-semibold">
                        <button
                            type="button"
                            data-chart-period="7d"
                            data-period-total="{{ $enquiryActivity['total_7d'] }}"
                            data-period-demos="{{ $enquiryActivity['demos_7d'] ?? 0 }}"
                            aria-pressed="true"
                            class="rounded-lg bg-[var(--admin-ink)] px-2.5 py-1 text-[var(--admin-bg)] transition-colors"
                        >
                            7D
                        </button>
                        <button
                            type="button"
                            data-chart-period="30d"
                            data-period-total="{{ $enquiryActivity['total_30d'] }}"
                            data-period-demos="{{ $enquiryActivity['demos_30d'] ?? 0 }}"
                            aria-pressed="false"
                            class="rounded-lg px-2.5 py-1 text-[var(--admin-muted)] transition-colors"
                        >
                            30D
                        </button>
                    </div>
                </x-slot:headerActions>

                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[var(--admin-muted)]">
                        <span data-chart-period-label>
                            Last 7 days · {{ $enquiryActivity['total_7d'] }} {{ $enquiryActivity['total_7d'] === 1 ? 'enquiry' : 'enquiries' }}
                        </span>
                        <span class="inline-flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#FFB5C5]"></span>
                                <span data-chart-legend-count>Enquiries ({{ $enquiryActivity['total_7d'] }})</span>
                            </span>
                            <span data-chart-legend-demos>Demo Requests ({{ $enquiryActivity['demos_7d'] ?? 0 }})</span>
                        </span>
                    </div>

                    {{-- 7D SVG Series --}}
                    <div data-chart-panel="7d" class="relative rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/55 p-4 sm:p-5">
                        <svg viewBox="0 0 560 175" class="h-44 w-full overflow-visible" role="img" aria-label="7-day enquiry activity chart">
                            @foreach ([24, 64, 104, 144] as $idx => $y)
                                <line
                                    x1="34"
                                    y1="{{ $y }}"
                                    x2="546"
                                    y2="{{ $y }}"
                                    stroke="var(--admin-line)"
                                    stroke-dasharray="{{ $y === 144 ? '0' : '4 4' }}"
                                    stroke-width="1"
                                />
                                <text x="6" y="{{ $y + 4 }}" fill="var(--admin-faint)" font-size="10">
                                    {{ $enquiryActivity['ticks_7d'][$idx] ?? 0 }}
                                </text>
                            @endforeach

                            <polyline
                                fill="none"
                                stroke="#FFB5C5"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                points="{{ $enquiryActivity['polyline_7d'] }}"
                            />

                            @foreach ($enquiryActivity['days_7d'] as $point)
                                <circle
                                    cx="{{ $point['cx'] }}"
                                    cy="{{ $point['cy'] }}"
                                    r="4"
                                    fill="{{ $point['enquiries'] > 0 ? '#FFB5C5' : 'var(--admin-surface)' }}"
                                    stroke="{{ $point['enquiries'] > 0 ? 'var(--admin-ink)' : '#FFB5C5' }}"
                                    stroke-width="2"
                                >
                                    <title>{{ $point['full_date'] }}: {{ $point['enquiries'] }} {{ $point['enquiries'] === 1 ? 'enquiry' : 'enquiries' }}</title>
                                </circle>
                                <text x="{{ $point['cx'] }}" y="166" text-anchor="middle" fill="var(--admin-muted)" font-size="11" font-weight="500">
                                    {{ $point['label'] }}
                                </text>
                            @endforeach
                        </svg>

                        @if ($enquiryActivity['total_7d'] === 0)
                            <div
                                style="top: 38px; left: 50%; transform: translateX(-50%);"
                                class="pointer-events-none absolute w-max max-w-[90%] rounded-xl border border-[var(--admin-line)] bg-[var(--admin-surface)]/95 px-3.5 py-2 text-center shadow-xs"
                            >
                                <p class="text-xs font-semibold text-[var(--admin-ink)]">No enquiry activity in the last 7 days</p>
                                <p class="text-[11px] text-[var(--admin-muted)]">Submitted Contact enquiries plot automatically on this timeline.</p>
                            </div>
                        @endif
                    </div>

                    {{-- 30D SVG Series --}}
                    <div data-chart-panel="30d" class="hidden relative rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/55 p-4 sm:p-5">
                        <svg viewBox="0 0 560 175" class="h-44 w-full overflow-visible" role="img" aria-label="30-day enquiry activity chart">
                            @foreach ([24, 64, 104, 144] as $idx => $y)
                                <line
                                    x1="34"
                                    y1="{{ $y }}"
                                    x2="546"
                                    y2="{{ $y }}"
                                    stroke="var(--admin-line)"
                                    stroke-dasharray="{{ $y === 144 ? '0' : '4 4' }}"
                                    stroke-width="1"
                                />
                                <text x="6" y="{{ $y + 4 }}" fill="var(--admin-faint)" font-size="10">
                                    {{ $enquiryActivity['ticks_30d'][$idx] ?? 0 }}
                                </text>
                            @endforeach

                            <polyline
                                fill="none"
                                stroke="#FFB5C5"
                                stroke-width="2.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                points="{{ $enquiryActivity['polyline_30d'] }}"
                            />

                            @foreach ($enquiryActivity['days_30d'] as $point)
                                @if ($point['enquiries'] > 0 || $point['show_label'])
                                    <circle
                                        cx="{{ $point['cx'] }}"
                                        cy="{{ $point['cy'] }}"
                                        r="3.2"
                                        fill="{{ $point['enquiries'] > 0 ? '#FFB5C5' : 'var(--admin-surface)' }}"
                                        stroke="{{ $point['enquiries'] > 0 ? 'var(--admin-ink)' : '#FFB5C5' }}"
                                        stroke-width="1.8"
                                    >
                                        <title>{{ $point['full_date'] }}: {{ $point['enquiries'] }}</title>
                                    </circle>
                                @endif
                                @if ($point['show_label'])
                                    <text x="{{ $point['cx'] }}" y="166" text-anchor="middle" fill="var(--admin-muted)" font-size="10" font-weight="500">
                                        {{ $point['label'] }}
                                    </text>
                                @endif
                            @endforeach
                        </svg>

                        @if ($enquiryActivity['total_30d'] === 0)
                            <div
                                style="top: 38px; left: 50%; transform: translateX(-50%);"
                                class="pointer-events-none absolute w-max max-w-[90%] rounded-xl border border-[var(--admin-line)] bg-[var(--admin-surface)]/95 px-3.5 py-2 text-center shadow-xs"
                            >
                                <p class="text-xs font-semibold text-[var(--admin-ink)]">No enquiry activity in the last 30 days</p>
                                <p class="text-[11px] text-[var(--admin-muted)]">Submitted Contact enquiries plot automatically on this timeline.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </x-admin.card>

            {{-- Product Interest Chart (Live from Demo Requests) --}}
            <x-admin.card
                title="Product Interest"
                subtitle="Demo request distribution across FlowIQ’s five products"
                class="lg:col-span-5"
            >
                <x-slot:headerActions>
                    <x-admin.badge variant="pink">{{ $productInterest['total'] }} total</x-admin.badge>
                </x-slot:headerActions>

                <div class="space-y-4">
                    @foreach ($productInterest['items'] as $product)
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-[var(--admin-ink)]">{{ $product['name'] }}</span>
                                <span class="font-mono text-[11px] text-[var(--admin-muted)]">
                                    {{ $product['count'] }} ({{ $product['percentage'] }}%)
                                </span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[var(--admin-subtle)]">
                                <div
                                    class="h-full rounded-full bg-[#FFB5C5] transition-all duration-300"
                                    style="width: {{ max(0, min(100, (int) $product['percentage'])) }}%;"
                                ></div>
                            </div>
                        </div>
                    @endforeach

                    <p class="border-t border-[var(--admin-line)] pt-3 text-xs text-[var(--admin-muted)]">
                        @if (($productInterest['total'] ?? 0) > 0)
                            Calculated from {{ $productInterest['total'] }} active {{ $productInterest['total'] === 1 ? 'demo request' : 'demo requests' }}.
                        @else
                            Zero product demo selections recorded yet. Interest shares calculate automatically from incoming requests.
                        @endif
                    </p>
                </div>
            </x-admin.card>
        </div>

        {{-- 3. Recent Enquiries (Live) & Recent Demo Requests (Live) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Recent Enquiries --}}
            <x-admin.card
                title="Recent Enquiries"
                subtitle="Latest submissions from the public Contact page"
                :padded="false"
            >
                <x-slot:headerActions>
                    <a
                        href="{{ route('admin.enquiries.index') }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--admin-pink-ink)] hover:underline"
                    >
                        <span>View All ({{ $enquirySummary['total'] ?? 0 }})</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </x-slot:headerActions>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)]/70 text-[11px] uppercase tracking-wider text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Contact</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Focus</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @forelse ($recentEnquiries as $enquiry)
                                <tr class="transition-colors hover:bg-[var(--admin-subtle)]/45">
                                    <td class="px-5 py-3.5">
                                        <a href="{{ route('admin.enquiries.show', $enquiry->id) }}" class="group block">
                                            <span class="flex items-center gap-2">
                                                @if ($enquiry->isUnread())
                                                    <span class="h-2 w-2 shrink-0 rounded-full bg-[#FFB5C5]" title="Unread"></span>
                                                @endif
                                                <span class="{{ $enquiry->isUnread() ? 'font-bold' : 'font-semibold' }} text-[var(--admin-ink)] group-hover:text-[var(--admin-pink-ink)]">
                                                    {{ $enquiry->full_name }}
                                                </span>
                                            </span>
                                            <span class="mt-0.5 block text-[11px] text-[var(--admin-muted)]">
                                                {{ $enquiry->company_name }} · {{ $enquiry->submitted_at?->diffForHumans(short: true) }}
                                            </span>
                                        </a>
                                    </td>
                                    <td class="px-5 py-3.5 text-[var(--admin-muted)]">
                                        <span class="line-clamp-1 max-w-[200px]">{{ $enquiry->enquiry_type }}</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <x-admin.enquiry-status-badge :status="$enquiry->status" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <x-admin.empty-state
                                            icon="mail"
                                            title="No contact enquiries yet"
                                            description="New submissions from the public Contact page will appear here immediately."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-admin.card>

            {{-- Recent Demo Requests --}}
            <x-admin.card
                title="Recent Demo Requests"
                subtitle="Latest walkthrough requests from Book a Demo"
                :padded="false"
            >
                <x-slot:headerActions>
                    <a
                        href="{{ route('admin.demo-requests.index') }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--admin-pink-ink)] hover:underline"
                    >
                        <span>View All ({{ $demoSummary['total'] ?? 0 }})</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </x-slot:headerActions>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)]/70 text-[11px] uppercase tracking-wider text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Prospect</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Product</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Stage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @forelse ($recentDemoRequests as $demo)
                                @php
                                    $prodName = $productMap[$demo->interested_product] ?? $demo->interested_product;
                                    $localSlot = $demo->scheduledInLocalTimezone();
                                @endphp
                                <tr class="transition-colors hover:bg-[var(--admin-subtle)]/45">
                                    <td class="px-5 py-3.5">
                                        <a href="{{ route('admin.demo-requests.show', $demo->id) }}" class="group block">
                                            <span class="flex items-center gap-2">
                                                @if ($demo->isUnread())
                                                    <span class="h-2 w-2 shrink-0 rounded-full bg-[#FFB5C5]" title="Unread"></span>
                                                @endif
                                                <span class="{{ $demo->isUnread() ? 'font-bold' : 'font-semibold' }} text-[var(--admin-ink)] group-hover:text-[var(--admin-pink-ink)]">
                                                    {{ $demo->fullName() }}
                                                </span>
                                            </span>
                                            <span class="mt-0.5 block text-[11px] text-[var(--admin-muted)]">
                                                {{ $demo->company_name }} · {{ $demo->submitted_at?->diffForHumans(short: true) }}
                                            </span>
                                        </a>
                                    </td>
                                    <td class="px-5 py-3.5 text-[var(--admin-muted)]">
                                        <span class="block font-medium text-[var(--admin-ink)] line-clamp-1 max-w-[180px]">{{ $prodName }}</span>
                                        @if ($localSlot)
                                            <span class="block text-[10px] text-[var(--admin-muted)]">
                                                {{ $localSlot->format('M j, H:i') }} ({{ $demo->scheduled_timezone ?? 'UTC' }})
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <x-admin.enquiry-status-badge :status="$demo->status" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <x-admin.empty-state
                                            icon="calendar"
                                            title="No demo requests yet"
                                            description="New walkthrough submissions from the public Book a Demo page will appear here immediately."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-admin.card>
        </div>

        {{-- 4. Notifications (Combined Unread Alerts) & Quick Actions --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Notifications --}}
            <x-admin.card
                title="Notifications"
                subtitle="Unread enquiry and demo request alerts"
                class="lg:col-span-5"
            >
                <x-slot:headerActions>
                    <x-admin.badge :variant="($unreadTotalCount ?? 0) > 0 ? 'pink' : 'neutral'">
                        {{ $unreadTotalCount ?? 0 }} unread
                    </x-admin.badge>
                </x-slot:headerActions>

                @if (count($unreadNotifications ?? []) > 0)
                    <div class="divide-y divide-[var(--admin-line)]">
                        @foreach ($unreadNotifications as $item)
                            <a
                                href="{{ $item['href'] }}"
                                class="flex items-start justify-between gap-3 py-3 first:pt-0 last:pb-0 transition-colors hover:opacity-85"
                            >
                                <div class="min-w-0">
                                    <p class="flex items-center gap-2 text-xs font-bold text-[var(--admin-ink)]">
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-[#FFB5C5]"></span>
                                        <span class="truncate">{{ $item['title'] }}</span>
                                    </p>
                                    <p class="mt-0.5 truncate pl-4 text-[11px] text-[var(--admin-muted)]">
                                        <span class="font-semibold text-[var(--admin-pink-ink)]">{{ $item['type_label'] }}</span> · {{ $item['subtitle'] }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-mono text-[10px] text-[var(--admin-muted)]">
                                    {{ $item['submitted_at']?->diffForHumans(short: true) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-admin.empty-state
                        icon="bell"
                        title="You’re all caught up"
                        description="There are zero unread enquiry or demo request notifications right now."
                        :compact="true"
                    />
                @endif

                <div class="mt-4 flex items-center justify-between rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/65 px-3.5 py-2.5 text-xs">
                    <span class="inline-flex items-center gap-2 font-medium text-[var(--admin-ink)]">
                        <i data-lucide="shield-check" class="h-4 w-4 text-[var(--admin-pink-ink)]"></i>
                        <span>Session &amp; CSRF protection active</span>
                    </span>
                    <span class="font-mono text-[11px] text-[var(--admin-muted)]">Healthy</span>
                </div>
            </x-admin.card>

            {{-- Quick Actions --}}
            <x-admin.card
                title="Quick Actions"
                subtitle="Common shortcuts and administrator provisioning"
                class="lg:col-span-7"
            >
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($quickActions as $action)
                        <a
                            href="{{ $action['href'] }}"
                            @if (! empty($action['external'])) target="_blank" rel="noopener noreferrer" @endif
                            class="group flex items-start gap-3 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/45 p-3.5 transition-colors hover:border-[var(--admin-pink-border)] hover:bg-[var(--admin-pink-soft)]/45"
                        >
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[var(--admin-line)] bg-[var(--admin-surface)] text-[var(--admin-ink)] group-hover:border-[var(--admin-pink-border)] group-hover:text-[var(--admin-pink-ink)]">
                                <i data-lucide="{{ $action['icon'] }}" class="h-4 w-4"></i>
                            </span>
                            <span class="min-w-0">
                                <span class="flex items-center gap-1 font-display text-xs font-bold text-[var(--admin-ink)]">
                                    <span>{{ $action['title'] }}</span>
                                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 opacity-60"></i>
                                </span>
                                <span class="mt-0.5 block text-[11px] leading-snug text-[var(--admin-muted)]">
                                    {{ $action['description'] }}
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- Copyable CLI Admin Provisioning Helper --}}
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#2A2A2E] bg-[#141414] px-4 py-3 text-xs text-[#F5F5F5]">
                    <div class="flex items-center gap-2.5 font-mono">
                        <i data-lucide="terminal" class="h-4 w-4 shrink-0 text-[#FFB5C5]"></i>
                        <span>php artisan admin:create</span>
                    </div>
                    <button
                        type="button"
                        data-copy-command="php artisan admin:create"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#34343A] bg-[#202024] px-2.5 py-1 text-[11px] font-semibold text-[#FFB5C5] transition-colors hover:bg-[#FFB5C5] hover:text-[#141414]"
                    >
                        <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                        <span data-copy-label>Copy Command</span>
                    </button>
                </div>
            </x-admin.card>
        </div>
    </div>
@endsection
