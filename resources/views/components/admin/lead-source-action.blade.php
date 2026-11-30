@props(['submission', 'type'])

@if ($lead = $submission->leadSource?->lead)
    <a href="{{ route('admin.leads.show', $lead) }}" class="inline-flex max-w-full items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">
        <i data-lucide="link" class="h-3.5 w-3.5 shrink-0"></i>
        <span class="break-all">{{ $lead->reference }}{{ $lead->trashed() ? ' (archived)' : '' }}</span>
    </a>
@else
    <a href="{{ route('admin.leads.preflight', ['type' => $type, 'id' => $submission->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">
        <i data-lucide="user-plus" class="h-3.5 w-3.5"></i>
        Convert to Lead
    </a>
@endif
