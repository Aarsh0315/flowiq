@extends('layouts.admin')

@section('content')
    @php
        $typeLabels = \App\Models\LeadFollowUp::TYPES;
        $details = [
            'Email' => $lead->email,
            'Phone' => $lead->phone,
            'Company' => $lead->company_name,
            'Interested product' => $productMap[$lead->interested_product] ?? $lead->interested_product,
            'Assigned administrator' => $lead->assignee ? $lead->assignee->name . ($lead->assignee->isAdmin() ? '' : ' (inactive)') : 'Unassigned',
            'Priority' => \App\Models\Lead::PRIORITIES[$lead->priority],
            'Estimated deal value' => $lead->formattedEstimate(),
            'Created (UTC)' => $lead->created_at?->utc()->format('M j, Y H:i'),
        ];
    @endphp
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.leads.index', $lead->trashed() ? ['scope' => 'archived'] : []) }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> {{ $lead->trashed() ? 'Back to archived leads' : 'Back to leads' }}
            </a>
            <div class="flex flex-wrap gap-2">
                @if ($lead->trashed())
                    <form method="post" action="{{ route('admin.leads.restore', $lead) }}">
                        @csrf @method('PATCH')
                        <button class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary"><i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i> Restore lead</button>
                    </form>
                @else
                    <a href="{{ route('admin.leads.edit', $lead) }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Edit lead</a>
                    <form id="archive-lead" method="post" action="{{ route('admin.leads.archive', $lead) }}">
                        @csrf @method('DELETE')
                        <button type="submit" data-confirm-form="archive-lead" data-confirm-title="Archive this lead?" data-confirm-message="The lead will move to the archive. You can restore it from its detail page." data-confirm-action="Archive lead" class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">
                            <i data-lucide="archive" class="h-3.5 w-3.5"></i> Archive lead
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($lead->trashed())
            <p class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] px-4 py-3 text-sm">Archived {{ $lead->deleted_at->utc()->format('M j, Y H:i') }} UTC. Restore this lead to edit it or resume its follow-ups.</p>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="min-w-0 space-y-6 lg:col-span-2">
                <x-admin.card title="Lead Details">
                    <x-slot:headerActions>
                        <x-admin.badge variant="pink">{{ \App\Models\Lead::STATUSES[$lead->status] }}</x-admin.badge>
                    </x-slot:headerActions>
                    <div class="mb-4">
                        <p class="break-words text-base font-bold">{{ $lead->full_name }}</p>
                        <p class="break-all text-xs text-[var(--admin-muted)]">{{ $lead->reference }}</p>
                    </div>
                    <dl class="grid gap-3 sm:grid-cols-2">
                        @foreach ($details as $label => $value)
                            <div class="min-w-0 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] p-3">
                                <dt class="text-xs text-[var(--admin-muted)]">{{ $label }}</dt>
                                <dd class="mt-1 break-words text-sm font-semibold">{{ $value ?? '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if ($lead->lost_reason)
                        <div class="mt-4">
                            <h3 class="text-xs font-semibold text-[var(--admin-muted)]">Reason for loss</h3>
                            <p class="mt-1 whitespace-pre-wrap break-words text-sm">{{ $lead->lost_reason }}</p>
                        </div>
                    @endif
                    <div class="mt-4">
                        <h3 class="text-xs font-semibold text-[var(--admin-muted)]">Internal notes</h3>
                        <p class="mt-1 whitespace-pre-wrap break-words text-sm">{{ $lead->internal_notes ?? 'No internal notes yet.' }}</p>
                    </div>
                </x-admin.card>

                <x-admin.card id="follow-ups" title="Follow-ups" subtitle="Dates and times are shown in UTC.">
                    @unless ($lead->trashed())
                        <details class="mb-4 rounded-xl border border-[var(--admin-line)] p-3" @if (old('follow_up_id') === 'new') open @endif>
                            <summary class="cursor-pointer text-sm font-semibold">Schedule follow-up</summary>
                            <form method="post" action="{{ route('admin.leads.follow-ups.store', $lead) }}" class="mt-3 space-y-3">
                                @csrf
                                <x-admin.lead-follow-up-fields />
                                <button class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Schedule follow-up</button>
                            </form>
                        </details>
                    @endunless
                    <ul class="space-y-3">
                        @forelse ($followUps as $item)
                            @php
                                $badge = $item->status !== 'pending' ? ucfirst($item->status) : ($item->due_at->isPast() ? 'Overdue' : 'Upcoming');
                            @endphp
                            <li class="space-y-2 rounded-xl border border-[var(--admin-line)] p-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-semibold">{{ $typeLabels[$item->type] }} · {{ $item->due_at->utc()->format('M j, Y H:i') }} UTC</p>
                                    <x-admin.badge :variant="$badge === 'Overdue' ? 'pink' : 'neutral'">{{ $badge }}</x-admin.badge>
                                </div>
                                @if ($item->notes)<p class="whitespace-pre-wrap break-words text-sm text-[var(--admin-muted)]">{{ $item->notes }}</p>@endif
                                @if (! $lead->trashed() && $item->status === 'pending')
                                    <form method="post" action="{{ route('admin.leads.follow-ups.update', [$lead, $item]) }}" class="flex flex-wrap gap-2">
                                        @csrf @method('PATCH')
                                        <button name="action" value="complete" class="rounded-xl px-3 py-1.5 text-xs font-semibold admin-btn-secondary">Mark completed</button>
                                        <button name="action" value="cancel" class="rounded-xl px-3 py-1.5 text-xs font-semibold admin-btn-secondary">Cancel follow-up</button>
                                    </form>
                                    <details class="pt-1" @if (old('follow_up_id') === (string) $item->id) open @endif>
                                        <summary class="cursor-pointer text-xs font-semibold">Reschedule</summary>
                                        <form method="post" action="{{ route('admin.leads.follow-ups.update', [$lead, $item]) }}" class="mt-3 space-y-3">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="reschedule">
                                            <x-admin.lead-follow-up-fields :follow-up="$item" />
                                            <button class="rounded-xl px-3 py-2 text-xs font-semibold admin-btn-primary">Save new schedule</button>
                                        </form>
                                    </details>
                                @endif
                            </li>
                        @empty
                            <li class="text-sm text-[var(--admin-muted)]">No follow-ups have been scheduled for this lead.</li>
                        @endforelse
                    </ul>
                    @if ($followUps->hasPages())<div class="mt-4">{{ $followUps->links() }}</div>@endif
                </x-admin.card>
            </div>

            <div class="min-w-0 space-y-6">
                @unless ($lead->trashed())
                    <x-admin.card title="Pipeline Stage"><x-admin.lead-stage-form :lead="$lead" /></x-admin.card>
                @endunless

                <x-admin.card title="Sources">
                    <ul class="space-y-3">
                        @foreach ($lead->sources as $source)
                            @php $original = $source->enquiry ?? $source->demo; @endphp
                            <li class="text-sm">
                                @if ($original)
                                    <a class="break-words font-semibold underline" href="{{ route($source->type === 'enquiry' ? 'admin.enquiries.show' : 'admin.demo-requests.show', $original) }}">{{ \App\Models\LeadSource::TYPES[$source->type] }}</a>
                                    <p class="break-all text-xs text-[var(--admin-muted)]">{{ $original->reference }}</p>
                                @else
                                    {{ \App\Models\LeadSource::TYPES[$source->type] }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </x-admin.card>

                <x-admin.card id="activity" title="Activity Timeline">
                    <ol class="divide-y divide-[var(--admin-line)]">
                        @forelse ($activities as $event)
                            <li class="py-2 first:pt-0">
                                <p class="whitespace-pre-wrap break-words text-sm">{{ $event->description }}</p>
                                <p class="mt-0.5 break-words text-xs text-[var(--admin-muted)]">{{ $event->actor?->name ?? 'System' }} · {{ $event->created_at->utc()->format('M j, Y H:i') }} UTC</p>
                            </li>
                        @empty
                            <li class="text-sm text-[var(--admin-muted)]">No activity yet.</li>
                        @endforelse
                    </ol>
                    @if ($activities->hasPages())<div class="mt-4">{{ $activities->links() }}</div>@endif
                </x-admin.card>
            </div>
        </div>
    </div>
@endsection
