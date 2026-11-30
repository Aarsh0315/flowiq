@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <a class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary" href="{{ route($sourceType === 'enquiry' ? 'admin.enquiries.show' : 'admin.demo-requests.show', $submission) }}">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Back to submission
        </a>

        <x-admin.card title="Original Submission">
            <p class="break-words text-sm font-semibold">{{ $customer['full_name'] }}</p>
            <p class="break-all text-xs text-[var(--admin-muted)]">{{ $customer['email'] }}</p>
            <p class="break-words text-xs text-[var(--admin-muted)]">{{ $customer['company_name'] }}</p>
        </x-admin.card>

        @if ($matches->total())
            <x-admin.card title="Matching Leads" subtitle="These leads share the submission’s email address or phone number.">
                <ul class="divide-y divide-[var(--admin-line)]">
                    @foreach ($matches as $match)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.leads.show', $match) }}" class="break-words text-sm font-semibold underline">{{ $match->full_name }}</a>
                                <p class="break-all text-xs text-[var(--admin-muted)]">{{ $match->reference }}{{ $match->trashed() ? ' · Archived' : '' }}</p>
                                <p class="break-words text-xs text-[var(--admin-muted)]">{{ $match->company_name }}</p>
                            </div>
                            <form method="post" action="{{ route('admin.leads.convert', [$sourceType, $submission->id]) }}">
                                @csrf
                                <input type="hidden" name="lead_id" value="{{ $match->id }}">
                                <button class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary" aria-label="Link to {{ $match->full_name }}, {{ $match->reference }}">Link existing lead</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
                {{ $matches->links() }}
            </x-admin.card>
        @endif

        <x-admin.card title="Create a Lead">
            <form method="post" action="{{ route('admin.leads.convert', [$sourceType, $submission->id]) }}" class="space-y-4">
                @csrf
                @if ($matches->total())
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="separate_prospect" value="1" required> This is a separate prospect.</label>
                @endif
                <button class="rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">Create lead from submission</button>
            </form>
        </x-admin.card>
    </div>
@endsection
