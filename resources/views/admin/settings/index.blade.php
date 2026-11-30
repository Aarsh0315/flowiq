@extends('layouts.admin')

@section('content')
    <div class="space-y-5">
        <x-admin.card :padded="false">
            <nav aria-label="Settings sections" class="flex flex-wrap gap-2 p-3 sm:p-4">
                @foreach ($sections as $key => $label)
                    <a href="{{ route('admin.settings.index', ['section' => $key]) }}" @if ($section === $key) aria-current="page" @endif
                       class="rounded-xl px-3 py-2 text-xs font-semibold {{ $section === $key ? 'admin-btn-primary' : 'admin-btn-secondary' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </x-admin.card>
        <x-admin.card :title="$sections[$section]">
            <form method="post" action="{{ route('admin.settings.update', $section) }}" class="max-w-3xl space-y-5">
                @csrf @method('PATCH')
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($fields as $key => [$label, $type, $default, $limit])
                        @php
                            $value = old($key, $values[$key]);
                            $value = is_scalar($value) ? (string) $value : '';
                        @endphp
                        @if ($type === 'boolean')
                            <div class="rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] p-3.5">
                                <label class="flex min-w-0 items-start gap-2.5 text-sm font-semibold">
                                    <input type="hidden" name="{{ $key }}" value="0">
                                    <input type="checkbox" name="{{ $key }}" value="1" @checked($value === '1') class="mt-0.5 accent-[#FFB5C5]">
                                    {{ $label }}
                                </label>
                            </div>
                        @else
                            <label @class(['block min-w-0 text-sm font-semibold', 'sm:col-span-2' => str_contains($type, 'textarea') || in_array($type, ['timezone', 'email-list'], true)])>
                                {{ $label }}
                                @if (str_contains($type, 'textarea') || $type === 'email-list')
                                    <textarea name="{{ $key }}" rows="3" maxlength="{{ $limit }}" @required($type === 'textarea') class="admin-input mt-1.5">{{ $value }}</textarea>
                                @elseif ($type === 'timezone')
                                    <select name="{{ $key }}" class="admin-input mt-1.5" required>
                                        @foreach (timezone_identifiers_list() as $timezone)
                                            <option value="{{ $timezone }}" @selected($timezone === $value)>{{ $timezone }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($type === 'currency')
                                    <select name="{{ $key }}" class="admin-input mt-1.5">
                                        <option value="">No default</option>
                                        @foreach (\App\Models\Lead::CURRENCIES as $currency)
                                            <option value="{{ $currency }}" @selected($currency === $value)>{{ $currency }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="{{ $type === 'whatsapp' ? 'tel' : $type }}" name="{{ $key }}" value="{{ $value }}" maxlength="{{ $limit }}" @required($type === 'text') class="admin-input mt-1.5">
                                @endif
                                @if ($type === 'whatsapp')
                                    <span class="mt-1 block text-xs font-normal text-[var(--admin-muted)]">Use an international number starting with + and its country code.</span>
                                @elseif ($type === 'email-list')
                                    <span class="mt-1 block text-xs font-normal text-[var(--admin-muted)]">Up to ten addresses, one per line or separated by commas.</span>
                                @elseif ($type === 'url')
                                    <span class="mt-1 block text-xs font-normal text-[var(--admin-muted)]">Use an HTTPS URL.</span>
                                @endif
                            </label>
                        @endif
                    @endforeach
                </div>
                @if ($section === 'notifications')
                    <p class="text-sm text-[var(--admin-muted)]">These preferences control in-app alerts. Upcoming follow-up alerts cover the next 24 hours.</p>
                @elseif ($section === 'email')
                    <p class="text-sm text-[var(--admin-muted)]">Administrator emails use the recipients above. Follow-up reminders go to the active assigned administrator, or to these recipients when there is no active assignee.</p>
                @elseif ($section === 'business')
                    <p class="text-sm text-[var(--admin-muted)]">Defaults apply when you create a deal estimate or schedule a demo. Business hours appear on the Contact page when set.</p>
                @endif
                <button class="rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">Save settings</button>
            </form>
        </x-admin.card>
    </div>
@endsection
