@extends('layouts.admin')

@section('content')
    @php
        $board = $filters['view'] === 'kanban';
        $archived = $filters['scope'] === 'archived';
        $query = array_filter($filters, fn ($value) => $value !== '');
        $statuses = \App\Models\Lead::STATUSES;
        $priorities = \App\Models\Lead::PRIORITIES;
        $sources = \App\Models\LeadSource::TYPES;
    @endphp

    <div class="space-y-6">
        <section aria-label="Lead summary" class="admin-kpi-grid">
            <x-admin.stat-card label="Total Leads" :value="$summary['total']" icon="users" badge="CRM" />
            <x-admin.stat-card label="New Leads" :value="$summary['new']" icon="user-plus" badge="New" />
            <x-admin.stat-card label="Active Leads" :value="$summary['active']" icon="activity" badge="Open" />
            <x-admin.stat-card label="Converted Leads" :value="$summary['converted']" icon="user-check" badge="Inbound" />
        </section>

        <x-admin.card :padded="false">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--admin-line)] p-4 sm:px-6">
                <nav class="flex flex-wrap gap-2" aria-label="Lead scope and layout">
                    @foreach (['active' => 'Current leads', 'archived' => 'Archived'] as $scope => $label)
                        <a href="{{ route('admin.leads.index', array_merge($query, ['scope' => $scope])) }}" @if (($scope === 'archived') === $archived) aria-current="page" @endif class="rounded-xl px-3 py-2 text-xs font-semibold {{ ($scope === 'archived') === $archived ? 'admin-btn-primary' : 'admin-btn-secondary' }}">{{ $label }}</a>
                    @endforeach
                    @foreach (['table' => 'Table', 'kanban' => 'Kanban'] as $view => $label)
                        <a href="{{ route('admin.leads.index', array_merge($query, ['view' => $view])) }}" @if (($view === 'kanban') === $board) aria-current="page" @endif class="rounded-xl px-3 py-2 text-xs font-semibold {{ ($view === 'kanban') === $board ? 'border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]' : 'admin-btn-secondary' }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.leads.follow-ups.index') }}" class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary"><i data-lucide="calendar" class="h-3.5 w-3.5"></i> Follow-ups</a>
                    <a href="{{ route('admin.leads.export', $query) }}" class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary"><i data-lucide="download" class="h-3.5 w-3.5"></i> Export CSV</a>
                    <a href="{{ route('admin.leads.create') }}" class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold admin-btn-primary"><i data-lucide="user-plus" class="h-3.5 w-3.5"></i> Create Lead</a>
                </div>
            </div>

            <form method="get" action="{{ route('admin.leads.index') }}" class="space-y-3 p-4 sm:px-6">
                <input name="scope" type="hidden" value="{{ $filters['scope'] }}">
                <input name="view" type="hidden" value="{{ $filters['view'] }}">
                <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-4">
                    <label class="block min-w-0 text-xs font-semibold sm:col-span-2">Search
                        <input type="search" class="admin-input mt-1" name="q" value="{{ $filters['q'] }}" maxlength="120" placeholder="Name, reference, email, phone or company">
                    </label>
                    @foreach ([
                        'status' => ['Stage', ['' => 'All stages'] + $statuses],
                        'priority' => ['Priority', ['' => 'All priorities'] + $priorities],
                        'source' => ['Source', ['' => 'All sources'] + $sources],
                        'product' => ['Product', ['' => 'All products'] + $productMap],
                        'assigned_to' => ['Assigned to', ['' => 'All administrators', 'unassigned' => 'Unassigned'] + $administrators->pluck('name', 'id')->all()],
                        'sort' => ['Sort by', ['newest' => 'Newest first', 'oldest' => 'Oldest first', 'name' => 'Name', 'updated' => 'Last updated']],
                    ] as $key => [$label, $options])
                        <label class="block min-w-0 text-xs font-semibold">{{ $label }}
                            <select name="{{ $key }}" class="admin-input mt-1">
                                @foreach ($options as $value => $option)
                                    <option value="{{ $value }}" @selected($filters[$key] === (string) $value)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <button class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Apply filters</button>
                        @if (array_diff_key($query, array_flip(['scope', 'view'])))
                            <a href="{{ route('admin.leads.index', array_intersect_key($query, array_flip(['scope', 'view']))) }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">Clear filters</a>
                        @endif
                    </div>
                    <p class="text-xs text-[var(--admin-muted)]">{{ $leads->total() }} {{ Str::plural('lead', $leads->total()) }}</p>
                </div>
            </form>
        </x-admin.card>

        @if ($board)
            <section aria-label="Kanban pipeline" class="min-w-0">
                <div class="grid gap-3 sm:grid-flow-col sm:auto-cols-[minmax(13rem,1fr)] sm:overflow-x-auto sm:pb-3 xl:auto-cols-[minmax(8.5rem,1fr)]" tabindex="0" role="region" aria-label="Pipeline stages, scroll horizontally on wider screens">
                    @foreach ($statuses as $stage => $label)
                        <section class="min-w-0 rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] p-3" aria-labelledby="lead-lane-{{ $stage }}">
                            <div class="mb-3 flex items-center justify-between gap-2">
                                <h2 id="lead-lane-{{ $stage }}" class="text-sm font-bold">{{ $label }}</h2>
                                <x-admin.badge>{{ $stageCounts[$stage] ?? 0 }}</x-admin.badge>
                            </div>
                            <div class="space-y-3">
                                @forelse ($lanes->get($stage, []) as $lead)
                                    <article class="min-w-0 space-y-2 rounded-xl p-3 admin-card">
                                        <a href="{{ route('admin.leads.show', $lead) }}" class="block break-words text-sm font-bold hover:underline">{{ $lead->full_name }}</a>
                                        @if ($lead->company_name)<p class="break-words text-xs text-[var(--admin-muted)]">{{ $lead->company_name }}</p>@endif
                                        <p class="break-words text-xs text-[var(--admin-muted)]">{{ $lead->assignee?->name ?? 'Unassigned' }} · {{ $priorities[$lead->priority] }}</p>
                                        @if ($lead->formattedEstimate())<p class="text-xs font-semibold">{{ $lead->formattedEstimate() }}</p>@endif
                                        @unless ($archived)
                                            <details class="border-t border-[var(--admin-line)] pt-2" @if (old('stage_lead_id') === (string) $lead->id && $errors->hasAny(['status', 'lost_reason'])) open @endif>
                                                <summary class="cursor-pointer text-xs font-semibold">Change stage<span class="sr-only"> for {{ $lead->full_name }}</span></summary>
                                                <div class="mt-2"><x-admin.lead-stage-form :lead="$lead" compact /></div>
                                            </details>
                                        @endunless
                                    </article>
                                @empty
                                    <p class="py-2 text-xs text-[var(--admin-muted)]">{{ ($stageCounts[$stage] ?? 0) ? 'No cards on this page.' : 'No leads in this stage.' }}</p>
                                @endforelse
                            </div>
                        </section>
                    @endforeach
                </div>
            </section>
        @elseif ($leads->isEmpty())
            <x-admin.card :padded="false">
                <x-admin.empty-state icon="users" :title="$archived ? 'No archived leads found' : 'No leads found'" description="Try changing the filters or create a lead to start tracking a prospect." />
            </x-admin.card>
        @else
            <x-admin.card :padded="false">
                <div class="hidden overflow-x-auto md:block" tabindex="0" role="region" aria-label="Lead table">
                    <table class="w-full min-w-[43rem] text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]">
                            <tr>
                                @foreach (['Prospect', 'Stage', 'Priority', 'Assigned to', 'Estimate', 'Sources'] as $label)
                                    <th scope="col" class="px-4 py-3 font-semibold">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @foreach ($leads as $lead)
                                <tr>
                                    <th scope="row" class="max-w-56 px-4 py-3 font-normal">
                                        <a class="block break-words font-semibold hover:underline" href="{{ route('admin.leads.show', $lead) }}">{{ $lead->full_name }}</a>
                                        <span class="block break-words text-[var(--admin-muted)]">{{ $lead->company_name ?: $lead->email }}</span>
                                    </th>
                                    <td class="px-4 py-3"><x-admin.badge :variant="$lead->status === 'qualified' ? 'pink' : 'neutral'">{{ $statuses[$lead->status] }}</x-admin.badge></td>
                                    <td class="px-4 py-3">{{ $priorities[$lead->priority] }}</td>
                                    <td class="max-w-44 break-words px-4 py-3">{{ $lead->assignee?->name ?? 'Unassigned' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $lead->formattedEstimate() ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $lead->sources->pluck('type')->unique()->map(fn ($type) => $sources[$type])->implode(', ') ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <ul class="divide-y divide-[var(--admin-line)] md:hidden">
                    @foreach ($leads as $lead)
                        <li class="space-y-2 p-4">
                            <a class="block break-words text-sm font-semibold underline" href="{{ route('admin.leads.show', $lead) }}">{{ $lead->full_name }}</a>
                            <p class="break-words text-xs text-[var(--admin-muted)]">{{ $lead->company_name ?: $lead->email }}</p>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <x-admin.badge>{{ $statuses[$lead->status] }}</x-admin.badge>
                                <span>{{ $priorities[$lead->priority] }}</span>
                                <span class="break-words">{{ $lead->assignee?->name ?? 'Unassigned' }}</span>
                                @if ($lead->formattedEstimate())<span>{{ $lead->formattedEstimate() }}</span>@endif
                            </div>
                            <p class="text-xs text-[var(--admin-muted)]">{{ $lead->sources->pluck('type')->unique()->map(fn ($type) => $sources[$type])->implode(', ') }}</p>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        @endif

        {{ $leads->links() }}
    </div>
@endsection
