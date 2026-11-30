@extends('layouts.admin')

@section('content')
    <div class="space-y-5">
        <x-admin.card title="Administrator Activity" subtitle="Search by administrator, record reference, or changed field." :padded="false">
            <form method="get" action="{{ route('admin.activity-logs.index') }}" class="space-y-3 border-b border-[var(--admin-line)] p-4 sm:p-6">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                    <label class="block min-w-0 text-xs font-semibold xl:col-span-2">Search
                        <input type="search" name="q" value="{{ $filters['q'] }}" maxlength="120" class="admin-input mt-1">
                    </label>
                    @foreach (['module' => ['Module', $modules], 'action' => ['Action', $actions], 'actor' => ['Administrator', $actors]] as $key => [$label, $choices])
                        <label class="block min-w-0 text-xs font-semibold">{{ $label }}
                            <select name="{{ $key }}" class="admin-input mt-1">
                                <option value="">All</option>
                                @foreach ($choices as $value => $choice)
                                    <option value="{{ $value }}" @selected($filters[$key] === (string) $value)>{{ $choice }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-2">
                        <button class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Apply filters</button>
                        @if (array_filter($filters))
                            <a href="{{ route('admin.activity-logs.index') }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">Clear filters</a>
                        @endif
                    </div>
                    <p class="text-xs text-[var(--admin-muted)]">{{ $logs->total() }} {{ Str::plural('entry', $logs->total()) }}</p>
                </div>
            </form>

            @if ($logs->isEmpty())
                <x-admin.empty-state icon="activity" title="No activity entries found" description="Administrator actions appear here as they occur." />
            @else
                <div class="hidden overflow-x-auto md:block" role="region" aria-label="Activity table" tabindex="0">
                    <table class="w-full min-w-[40rem] text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]">
                            <tr>
                                @foreach (['Action', 'Administrator', 'Module', 'Record', 'Time (UTC)'] as $label)
                                    <th scope="col" class="px-4 py-3 font-semibold">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @foreach ($logs as $log)
                                <tr>
                                    <th scope="row" class="px-4 py-3">
                                        <a href="{{ route('admin.activity-logs.show', $log) }}" class="font-semibold underline">{{ $actions[$log->action] }}</a>
                                    </th>
                                    <td class="max-w-44 break-words px-4 py-3">{{ $log->actor_name }}</td>
                                    <td class="px-4 py-3">{{ $modules[$log->module] }}</td>
                                    <td class="max-w-56 break-all px-4 py-3">{{ $log->record_reference ?? ($log->record_id ? '#'.$log->record_id : '—') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $log->created_at->utc()->format('M j, Y H:i:s') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <ul class="divide-y divide-[var(--admin-line)] md:hidden">
                    @foreach ($logs as $log)
                        <li class="space-y-1 p-4">
                            <a href="{{ route('admin.activity-logs.show', $log) }}" class="text-sm font-semibold underline">{{ $actions[$log->action] }}</a>
                            <p class="break-words text-xs">{{ $log->actor_name }} · {{ $modules[$log->module] }}</p>
                            @if ($log->record_reference)<p class="break-all text-xs">{{ $log->record_reference }}</p>@endif
                            <p class="text-xs text-[var(--admin-muted)]">{{ $log->created_at->utc()->format('M j, Y H:i:s') }} UTC</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>
        {{ $logs->links() }}
    </div>
@endsection
