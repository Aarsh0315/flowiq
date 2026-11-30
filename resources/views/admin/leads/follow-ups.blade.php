@extends('layouts.admin')

@section('content')
    <div class="space-y-5">
        <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Back to leads
        </a>
        <x-admin.card :padded="false">
            <nav aria-label="Follow-up queue" class="flex flex-wrap gap-2 border-b border-[var(--admin-line)] p-4">
                @foreach (['upcoming' => 'Upcoming', 'overdue' => 'Overdue'] as $key => $label)
                    <a href="{{ route('admin.leads.follow-ups.index', ['scope' => $key]) }}" @if ($scope === $key) aria-current="page" @endif class="rounded-xl px-3.5 py-2 text-xs font-semibold {{ $scope === $key ? 'admin-btn-primary' : 'admin-btn-secondary' }}">{{ $label }}</a>
                @endforeach
            </nav>
            @if ($followUps->isEmpty())
                <x-admin.empty-state icon="calendar" :title="'No ' . $scope . ' follow-ups'" description="You can schedule and manage follow-ups from a lead’s detail page." />
            @else
                <ul class="divide-y divide-[var(--admin-line)]">
                    @foreach ($followUps as $item)
                        <li class="flex flex-wrap items-start justify-between gap-3 p-4">
                            <div class="min-w-0">
                                <a class="break-words text-sm font-semibold underline" href="{{ route('admin.leads.show', $item->lead) }}#follow-ups">{{ $item->lead->full_name }}</a>
                                <p class="break-words text-xs text-[var(--admin-muted)]">{{ $item->lead->assignee?->name ?? 'Unassigned' }}</p>
                            </div>
                            <p class="text-sm">{{ \App\Models\LeadFollowUp::TYPES[$item->type] }} · {{ $item->due_at->utc()->format('M j, Y H:i') }} UTC</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>
        {{ $followUps->links() }}
    </div>
@endsection
