@extends('layouts.admin')

@section('content')
    @php
        $editing = $lead->exists;
        $text = static function ($key, $default = null) {
            $value = old($key, $default);
            return is_scalar($value) ? (string) $value : '';
        };
        $productOptions = $productMap;
        if ($lead->interested_product) {
            $productOptions[$lead->interested_product] ??= $lead->interested_product;
        }
    @endphp
    <div class="max-w-4xl space-y-5">
        <a href="{{ $editing ? route('admin.leads.show', $lead) : route('admin.leads.index') }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> {{ $editing ? 'Back to lead' : 'Back to leads' }}
        </a>

        @if ($matches->isNotEmpty())
            <x-admin.card title="Matching Leads" subtitle="Review these records before creating a separate prospect.">
                <ul class="space-y-2 text-sm">
                    @foreach ($matches as $match)
                        <li>
                            <a class="break-words font-semibold underline" href="{{ route('admin.leads.show', $match) }}">{{ $match->full_name }} · <span class="break-all">{{ $match->reference }}</span>{{ $match->trashed() ? ' (archived)' : '' }}</a>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        @endif

        <x-admin.card title="Lead Details" subtitle="Enter at least one contact method.">
            <form method="post" action="{{ $editing ? route('admin.leads.update', $lead) : route('admin.leads.store') }}" class="space-y-5">
                @csrf
                @if ($editing) @method('PATCH') @endif
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium">Full name
                        <input name="full_name" class="admin-input mt-1.5" required maxlength="160" value="{{ $text('full_name', $lead->full_name) }}">
                    </label>
                    <label class="block text-sm font-medium">Company
                        <input name="company_name" class="admin-input mt-1.5" maxlength="160" value="{{ $text('company_name', $lead->company_name) }}">
                    </label>
                    <label class="block text-sm font-medium">Email
                        <input type="email" name="email" class="admin-input mt-1.5" maxlength="255" value="{{ $text('email', $lead->email) }}">
                    </label>
                    <label class="block text-sm font-medium">Phone
                        <input type="tel" name="phone" class="admin-input mt-1.5" maxlength="40" value="{{ $text('phone', $lead->phone) }}">
                    </label>
                    <label class="block text-sm font-medium">Interested product
                        <select name="interested_product" class="admin-input mt-1.5">
                            <option value="">Unspecified</option>
                            @foreach ($productOptions as $slug => $name)
                                <option value="{{ $slug }}" @selected($text('interested_product', $lead->interested_product) === $slug)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Assigned administrator
                        <select name="assigned_to" class="admin-input mt-1.5">
                            <option value="">Unassigned</option>
                            @foreach ($administrators as $administrator)
                                <option value="{{ $administrator->id }}" @selected($text('assigned_to', $lead->assigned_to) === (string) $administrator->id)>{{ $administrator->name }}{{ $administrator->isAdmin() ? '' : ' (inactive)' }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Priority
                        <select name="priority" class="admin-input mt-1.5">
                            @foreach (\App\Models\Lead::PRIORITIES as $value => $label)
                                <option value="{{ $value }}" @selected($text('priority', $lead->priority) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Estimated deal value
                        <input name="estimated_value" inputmode="decimal" class="admin-input mt-1.5" maxlength="15" placeholder="0.00" value="{{ $text('estimated_value', $lead->estimated_value_minor === null ? null : \App\Models\Lead::formatMinor($lead->estimated_value_minor)) }}">
                    </label>
                    <label class="block text-sm font-medium">Currency
                        <select name="currency" class="admin-input mt-1.5">
                            <option value="">Select currency</option>
                            @foreach (\App\Models\Lead::CURRENCIES as $currency)
                                <option value="{{ $currency }}" @selected($text('currency', $lead->currency) === $currency)>{{ $currency }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <label class="block text-sm font-medium">Internal notes
                    <textarea name="internal_notes" class="admin-input mt-1.5" rows="5" maxlength="10000">{{ $text('internal_notes', $lead->internal_notes) }}</textarea>
                </label>
                @if ($matches->isNotEmpty())
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="separate_prospect" value="1" required> Create a separate prospect.</label>
                @endif
                <button class="rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">{{ $editing ? 'Save lead' : 'Create lead' }}</button>
            </form>
        </x-admin.card>
    </div>
@endsection
