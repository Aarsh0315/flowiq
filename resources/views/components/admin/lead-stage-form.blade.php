@props(['lead', 'compact' => false])

@php
    $retry = old('stage_lead_id') === (string) $lead->id && $errors->hasAny(['status', 'lost_reason']);
    $selectedStage = $retry ? old('status') : $lead->status;
    $reason = $retry ? old('lost_reason') : $lead->lost_reason;
@endphp

<form method="post" action="{{ route('admin.leads.status', $lead) }}" class="space-y-2" data-lead-stage-form>
    @csrf
    @method('PATCH')
    <input type="hidden" name="stage_lead_id" value="{{ $lead->id }}">
    <label class="block text-xs font-semibold">Pipeline stage
        <select class="admin-input mt-1 text-xs" name="status" data-lead-stage-select>
            @foreach (\App\Models\Lead::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected($selectedStage === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-xs font-semibold" data-lead-lost-reason>Reason for loss
        <textarea class="admin-input mt-1 text-xs" name="lost_reason" rows="{{ $compact ? 2 : 3 }}" maxlength="2000">{{ is_string($reason) ? $reason : '' }}</textarea>
    </label>
    <button class="rounded-xl px-3.5 py-2 text-xs font-semibold {{ $compact ? 'admin-btn-secondary' : 'admin-btn-primary' }}">Save stage</button>
</form>
