@extends('layouts.admin')

@section('content')
    <div class="space-y-5">
        <section class="admin-kpi-grid" aria-label="Email summary">
            @foreach ($summary as $label => [$value, $icon, $badge])
                <x-admin.stat-card :label="$label" :value="$value" :icon="$icon" :badge="$badge" />
            @endforeach
        </section>

        <x-admin.card title="Transactional Emails" subtitle="Sent to transport means the configured mailer accepted the message. Inbox delivery is unverified." :padded="false">
            <form method="get" action="{{ route('admin.email-logs.index') }}" class="space-y-3 border-b border-[var(--admin-line)] p-4 sm:p-6">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <label class="block min-w-0 text-xs font-semibold xl:col-span-2">Search
                        <input type="search" name="q" value="{{ $filters['q'] }}" maxlength="120" placeholder="Recipient or record reference" class="admin-input mt-1">
                    </label>
                    @foreach (['type' => ['Email type', $types], 'status' => ['Status', $statuses]] as $field => [$label, $options])
                        <label class="block min-w-0 text-xs font-semibold">{{ $label }}
                            <select name="{{ $field }}" class="admin-input mt-1">
                                <option value="">All</option>
                                @foreach ($options as $value => $option)
                                    <option value="{{ $value }}" @selected($filters[$field] === $value)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-2">
                        <button class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Apply filters</button>
                        @if (array_filter($filters))
                            <a href="{{ route('admin.email-logs.index') }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">Clear filters</a>
                        @endif
                    </div>
                    <p class="text-xs text-[var(--admin-muted)]">{{ $emails->total() }} {{ Str::plural('notification', $emails->total()) }}</p>
                </div>
            </form>

            @if ($emails->isEmpty())
                <x-admin.empty-state icon="mail" title="No email notifications found" description="Transactional emails appear here once email preferences are enabled and a notification is recorded." />
            @else
                <div class="hidden overflow-x-auto md:block" role="region" aria-label="Email log table" tabindex="0">
                    <table class="w-full min-w-[53rem] text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]">
                            <tr>
                                @foreach (['Email type', 'Recipient', 'Reference', 'Status / Error', 'Time (UTC)', 'Attempts', 'Action'] as $label)
                                    <th scope="col" class="px-3.5 py-3 font-semibold">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @foreach ($emails as $email)
                                <tr>
                                    <th scope="row" class="px-3.5 py-3 font-semibold">{{ $types[$email->type] }}</th>
                                    <td class="max-w-44 break-all px-3.5 py-3">{{ $email->recipient }}</td>
                                    <td class="max-w-40 break-all px-3.5 py-3">{{ $email->record_reference }}</td>
                                    <td class="max-w-56 px-3.5 py-3">
                                        <x-admin.badge :variant="$email->status === 'failed' ? 'pink' : 'neutral'">{{ $statuses[$email->status] }}</x-admin.badge>
                                        @if ($email->error_code)<p class="mt-1 text-[var(--admin-muted)]">{{ $errorLabels[$email->error_code] }}</p>@endif
                                    </td>
                                    <td class="whitespace-nowrap px-3.5 py-3">{{ ($email->sent_at ?? $email->attempted_at ?? $email->created_at)->utc()->format('M j, Y H:i') }}</td>
                                    <td class="px-3.5 py-3">{{ $email->attempts }}</td>
                                    <td class="px-3.5 py-3">
                                        @if ($email->status === 'failed') @include('admin.email-logs.retry', ['layout' => 'table']) @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <ul class="divide-y divide-[var(--admin-line)] md:hidden">
                    @foreach ($emails as $email)
                        <li class="space-y-2 p-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold">{{ $types[$email->type] }}</p>
                                <x-admin.badge :variant="$email->status === 'failed' ? 'pink' : 'neutral'">{{ $statuses[$email->status] }}</x-admin.badge>
                            </div>
                            <p class="break-all text-xs">{{ $email->recipient }} · {{ $email->record_reference }}</p>
                            <p class="text-xs text-[var(--admin-muted)]">{{ ($email->sent_at ?? $email->attempted_at ?? $email->created_at)->utc()->format('M j, Y H:i') }} UTC · {{ $email->attempts }} {{ Str::plural('attempt', $email->attempts) }}</p>
                            @if ($email->error_code)<p class="text-xs text-[var(--admin-muted)]">{{ $errorLabels[$email->error_code] }}</p>@endif
                            @if ($email->status === 'failed') @include('admin.email-logs.retry', ['layout' => 'mobile']) @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>
        {{ $emails->links() }}
    </div>
@endsection
