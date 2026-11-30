@props(['followUp' => null])

@php
    $value = static function (string $key, ?string $fallback = null) use ($followUp): ?string {
        $editingId = old('follow_up_id');
        $restore = $followUp ? (string) $followUp->id === $editingId : $editingId === 'new';
        $result = $restore ? old($key, $fallback) : $fallback;
        return is_string($result) ? $result : $fallback;
    };
    $type = $value('type', $followUp?->type ?? 'call');
@endphp

<input type="hidden" name="follow_up_id" value="{{ $followUp?->id ?? 'new' }}">
<div class="grid gap-3 sm:grid-cols-2">
    <label class="block min-w-0 text-xs font-semibold">Follow-up type
        <select name="type" class="admin-input mt-1">
            @foreach (\App\Models\LeadFollowUp::TYPES as $code => $label)
                <option value="{{ $code }}" @selected($type === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="block min-w-0 text-xs font-semibold">Due date and time (UTC)
        <input type="datetime-local" name="due_at" class="admin-input mt-1 min-w-0" value="{{ $value('due_at', $followUp?->due_at?->utc()->format('Y-m-d\TH:i')) }}" required>
    </label>
</div>
<label class="block text-xs font-semibold">Follow-up notes
    <textarea name="notes" class="admin-input mt-1" maxlength="4000" rows="3">{{ $value('notes', $followUp?->notes) }}</textarea>
</label>
