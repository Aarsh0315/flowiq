@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl space-y-5">
        <a href="{{ route('admin.activity-logs.index') }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"><i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Back to activity logs</a>
        <x-admin.card :title="$actions[$log->action]">
            <dl class="grid gap-3 sm:grid-cols-2">
                @foreach ([
                    'Administrator' => $log->actor_name,
                    'Module' => $modules[$log->module],
                    'Record reference' => $log->record_reference,
                    'Record ID' => $log->record_id,
                    'Recorded at (UTC)' => $log->created_at->utc()->format('M j, Y H:i:s'),
                ] as $label => $value)
                    <div class="min-w-0 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)] p-3">
                        <dt class="text-xs text-[var(--admin-muted)]">{{ $label }}</dt>
                        <dd class="mt-1 break-words text-sm font-semibold">{{ $value ?? '—' }}</dd>
                    </div>
                @endforeach
            </dl>
            @if ($log->changed_fields)
                <h3 class="mt-5 text-sm font-semibold">Changed fields</h3>
                <ul class="mt-2 flex flex-wrap gap-2">
                    @foreach ($log->changed_fields as $field)<li><x-admin.badge>{{ $field }}</x-admin.badge></li>@endforeach
                </ul>
            @endif
        </x-admin.card>
    </div>
@endsection
