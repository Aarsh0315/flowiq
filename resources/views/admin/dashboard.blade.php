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
                        Admin Foundation is active. Metrics show zero values until public Contact and Book a Demo forms are connected in the next backend phase.
                    </p>
                </div>
            </div>

            <x-admin.badge variant="dark" class="self-start sm:self-center">
                Live Data · 0 Records
            </x-admin.badge>
        </div>

        {{-- 1. KPI Summary Grid (Total Enquiries, Total Demo Requests, New Leads, Converted Leads) --}}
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

        {{-- 2. Analytics Charts Row (Enquiry Activity Chart & Product Interest Chart) --}}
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
                            aria-pressed="true"
                            class="rounded-lg bg-[var(--admin-ink)] px-2.5 py-1 text-[var(--admin-bg)] transition-colors"
                        >
                            7D
                        </button>
                        <button
                            type="button"
                            data-chart-period="30d"
                            aria-pressed="false"
                            class="rounded-lg px-2.5 py-1 text-[var(--admin-muted)] transition-colors"
                        >
                            30D
                        </button>
                    </div>
                </x-slot:headerActions>

                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[var(--admin-muted)]">
                        <span data-chart-period-label>Last 7 days · 0 enquiries</span>
                        <span class="inline-flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: var(--admin-ink);"></span>
                                <span>Enquiries (0)</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#FFB5C5]"></span>
                                <span>Demo Requests (0)</span>
                            </span>
                        </span>
                    </div>

                    {{-- Zero-State Coordinate Grid & Baseline SVG --}}
                    <div class="relative rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/55 p-4 sm:p-5">
                        <svg viewBox="0 0 560 175" class="h-44 w-full overflow-visible" role="img" aria-label="Enquiry activity chart showing 0 enquiries across the last 7 days">
                            @foreach ([24, 64, 104, 144] as $y)
                                <line
                                    x1="34"
                                    y1="{{ $y }}"
                                    x2="546"
                                    y2="{{ $y }}"
                                    stroke="var(--admin-line)"
                                    stroke-dasharray="{{ $y === 144 ? '0' : '4 4' }}"
                                    stroke-width="1"
                                />
                            @endforeach

                            <text x="6" y="28" fill="var(--admin-faint)" font-size="10">15</text>
                            <text x="6" y="68" fill="var(--admin-faint)" font-size="10">10</text>
                            <text x="12" y="108" fill="var(--admin-faint)" font-size="10">5</text>
                            <text x="12" y="148" fill="var(--admin-faint)" font-size="10">0</text>

                            {{-- Flat Zero-Value Baseline with #FFB5C5 Nodes --}}
                            <line x1="58" y1="144" x2="526" y2="144" stroke="#FFB5C5" stroke-width="2.5" stroke-linecap="round" />

                            @foreach ($enquiryActivity['days'] as $index => $day)
                                @php $cx = 58 + ($index * 78); @endphp
                                <circle cx="{{ $cx }}" cy="144" r="4" fill="var(--admin-surface)" stroke="#FFB5C5" stroke-width="2.2" />
                                <text x="{{ $cx }}" y="166" text-anchor="middle" fill="var(--admin-muted)" font-size="11" font-weight="500">
                                    {{ $day['label'] }}
                                </text>
                            @endforeach
                        </svg>

                        <div
                            style="top: 38px; left: 50%; transform: translateX(-50%);"
                            class="pointer-events-none absolute w-max max-w-[90%] rounded-xl border border-[var(--admin-line)] bg-[var(--admin-surface)]/95 px-3.5 py-2 text-center shadow-xs"
                        >
                            <p class="text-xs font-semibold text-[var(--admin-ink)]">No enquiry activity recorded yet</p>
                            <p class="text-[11px] text-[var(--admin-muted)]">Daily volume will plot here once form capture is enabled.</p>
                        </div>
                    </div>
                </div>
            </x-admin.card>

            {{-- Product Interest Chart --}}
            <x-admin.card
                title="Product Interest"
                subtitle="Distribution across FlowIQ’s five public products"
                class="lg:col-span-5"
            >
                <x-slot:headerActions>
                    <x-admin.badge variant="pink">0 total</x-admin.badge>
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
                                    class="h-full rounded-full bg-[#FFB5C5]"
                                    style="width: {{ max(0, min(100, (int) $product['percentage'])) }}%;"
                                ></div>
                            </div>
                        </div>
                    @endforeach

                    <p class="border-t border-[var(--admin-line)] pt-3 text-xs text-[var(--admin-muted)]">
                        Zero product demo selections recorded. Interest shares calculate automatically from incoming requests.
                    </p>
                </div>
            </x-admin.card>
        </div>

        {{-- 3. Recent Enquiries & Recent Demo Requests --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Recent Enquiries --}}
            <x-admin.card
                title="Recent Enquiries"
                subtitle="Latest submissions from the public Contact page"
                :padded="false"
            >
                <x-slot:headerActions>
                    <a
                        href="{{ route('admin.modules.show', ['module' => 'enquiries']) }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--admin-pink-ink)] hover:underline"
                    >
                        <span>Module</span>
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
                        <tbody>
                            <tr>
                                <td colspan="3">
                                    <x-admin.empty-state
                                        icon="mail"
                                        title="No contact enquiries yet"
                                        description="Public Contact form submissions are not connected in Phase F1. Incoming enquiries will list here once backend capture is enabled."
                                    />
                                </td>
                            </tr>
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
                        href="{{ route('admin.modules.show', ['module' => 'demo-requests']) }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--admin-pink-ink)] hover:underline"
                    >
                        <span>Module</span>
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
                        <tbody>
                            <tr>
                                <td colspan="3">
                                    <x-admin.empty-state
                                        icon="calendar"
                                        title="No demo requests yet"
                                        description="Book a Demo form submissions are not connected yet. Scheduled product walkthrough requests will appear here automatically."
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </x-admin.card>
        </div>

        {{-- 4. Notifications & Quick Actions --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Notifications --}}
            <x-admin.card
                title="Notifications"
                subtitle="System alerts and inbound lead notifications"
                class="lg:col-span-5"
            >
                <x-slot:headerActions>
                    <x-admin.badge variant="neutral">0 unread</x-admin.badge>
                </x-slot:headerActions>

                <x-admin.empty-state
                    icon="bell"
                    title="You’re all caught up"
                    description="There are zero unread notifications. Real-time lead, enquiry, and walkthrough alerts will surface here."
                    :compact="true"
                />

                <div class="mt-3 flex items-center justify-between rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/65 px-3.5 py-2.5 text-xs">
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
