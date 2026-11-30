@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <x-admin.card>
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-start gap-3.5">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] text-[var(--admin-pink-ink)]">
                        <i data-lucide="{{ $module['icon'] ?? 'layers' }}" class="h-6 w-6"></i>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-display text-xl font-bold text-[var(--admin-ink)]">
                                {{ $module['title'] }}
                            </h2>
                            <x-admin.badge variant="pink">Coming Soon</x-admin.badge>
                        </div>
                        <p class="mt-1 text-sm text-[var(--admin-muted)]">
                            {{ $module['summary'] }}
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-secondary"
                >
                    <span>Back to Dashboard</span>
                </a>
            </div>

            @if (($module['key'] ?? '') === 'profile' && $adminUser)
                <div class="mt-6 grid grid-cols-1 gap-4 rounded-2xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/55 p-5 sm:grid-cols-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Signed-In Name</p>
                        <p class="mt-1 font-display text-sm font-bold text-[var(--admin-ink)]">{{ $adminUser->name }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Email Address</p>
                        <p class="mt-1 font-mono text-xs text-[var(--admin-ink)]">{{ $adminUser->email }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[var(--admin-muted)]">Assigned Role</p>
                        <p class="mt-1 text-xs font-semibold text-[var(--admin-pink-ink)]">{{ $adminUser->roleLabel() }}</p>
                    </div>
                </div>
            @endif

            <div class="mt-6 border-t border-[var(--admin-line)] pt-6">
                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[var(--admin-muted)]">
                    Planned Module Scope
                </h3>
                <ul class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach (($module['planned_capabilities'] ?? []) as $capability)
                        <li class="flex items-start gap-2.5 rounded-xl border border-[var(--admin-line)] bg-[var(--admin-subtle)]/40 p-3.5 text-xs leading-relaxed text-[var(--admin-ink)]">
                            <i data-lucide="clock" class="mt-0.5 h-4 w-4 shrink-0 text-[var(--admin-pink-ink)]"></i>
                            <span>{{ $capability }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-admin.card>
    </div>
@endsection
