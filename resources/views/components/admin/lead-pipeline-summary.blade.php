@props(['summary'])

<div class="grid gap-6 lg:grid-cols-3">
    <x-admin.card title="Sales Pipeline" class="min-w-0 lg:col-span-2">
        <x-slot:headerActions>
            <a href="{{ route('admin.leads.index', ['view' => 'kanban']) }}" class="rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary">Open pipeline</a>
        </x-slot:headerActions>
        <dl class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:grid-cols-7">
            @foreach (\App\Models\Lead::STATUSES as $stage => $label)
                <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] px-3 py-2.5">
                    <dt class="text-xs text-[var(--admin-muted)]">{{ $label }}</dt>
                    <dd class="mt-1 text-lg font-bold">{{ $summary['stages'][$stage] }}</dd>
                </div>
            @endforeach
        </dl>
    </x-admin.card>
    <x-admin.card title="Estimated Pipeline Value" subtitle="Open leads, grouped by currency" class="min-w-0">
        <dl class="space-y-2 text-sm">
            @forelse ($summary['estimates'] as $currency => $amount)
                <div class="flex flex-wrap justify-between gap-x-2">
                    <dt class="text-[var(--admin-muted)]">{{ $currency }}</dt>
                    <dd class="font-semibold">{{ \App\Models\Lead::formatMinor((int) $amount) }}</dd>
                </div>
            @empty
                <p class="text-sm text-[var(--admin-muted)]">No open leads have an estimated deal value.</p>
            @endforelse
        </dl>
    </x-admin.card>
</div>
