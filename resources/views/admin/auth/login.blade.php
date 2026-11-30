@extends('layouts.admin-guest')

@section('content')
    <div class="w-full max-w-md">
        <div class="rounded-3xl p-7 sm:p-9 admin-card">
            {{-- Top Security Pill --}}
            <div class="inline-flex items-center gap-2 rounded-full border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] px-3 py-1 text-[11px] font-semibold text-[var(--admin-pink-ink)]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#FFB5C5]"></span>
                <span>Administrator Access</span>
            </div>

            <h1 class="mt-4 font-display text-2xl font-bold tracking-tight text-[var(--admin-ink)] sm:text-3xl">
                Sign in to FlowIQ
            </h1>
            <p class="mt-1.5 text-sm text-[var(--admin-muted)]">
                Enter your administrator credentials to access the FlowIQ console.
            </p>

            {{-- Session Status Banner (e.g., after Logout) --}}
            @if (session('status'))
                <div
                    role="status"
                    class="mt-5 flex items-start gap-2.5 rounded-2xl border border-[var(--admin-pink-border)] bg-[var(--admin-pink-soft)] px-4 py-3 text-xs font-medium text-[var(--admin-ink)]"
                >
                    <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[var(--admin-pink-ink)]"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Validation / Rate Limit Errors --}}
            @if ($errors->any())
                <div
                    role="alert"
                    class="mt-5 flex items-start gap-2.5 rounded-2xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-xs font-medium text-red-700 dark:text-red-300"
                >
                    <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                    <div class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-[var(--admin-ink)]">
                        Administrator Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="admin@flowiq.test"
                        class="mt-1.5 admin-input"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[var(--admin-ink)]">
                        Password
                    </label>
                    <div class="relative mt-1.5">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••••••"
                            class="admin-input pr-10"
                        >
                        <button
                            type="button"
                            data-password-toggle="password"
                            aria-label="Toggle password visibility"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 inline-flex w-10 items-center justify-center text-[var(--admin-muted)] hover:text-[var(--admin-ink)]"
                        >
                            <span data-pw-icon="show"><i data-lucide="eye" class="h-4 w-4"></i></span>
                            <span data-pw-icon="hide" class="hidden"><i data-lucide="eye-off" class="h-4 w-4"></i></span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <label for="remember" class="inline-flex cursor-pointer items-center gap-2 text-xs text-[var(--admin-muted)]">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            @checked(old('remember'))
                            class="h-4 w-4 rounded border-[var(--admin-line-strong)] accent-[#141414]"
                        >
                        <span>Keep me signed in</span>
                    </label>

                    <span class="inline-flex items-center gap-1 text-[11px] text-[var(--admin-muted)]">
                        <i data-lucide="shield-check" class="h-3.5 w-3.5 text-[var(--admin-pink-ink)]"></i>
                        <span>Rate-limited</span>
                    </span>
                </div>

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold admin-btn-primary"
                >
                    <span>Sign In to Admin</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </form>

            <div class="mt-6 border-t border-[var(--admin-line)] pt-4 text-xs leading-relaxed text-[var(--admin-muted)]">
                <p class="flex items-start gap-2">
                    <i data-lucide="lock" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[var(--admin-pink-ink)]"></i>
                    <span>Public registration is disabled. Provision administrators securely using <code class="rounded bg-[var(--admin-subtle)] px-1.5 py-0.5 font-mono text-[11px] text-[var(--admin-ink)]">php artisan admin:create</code>.</span>
                </p>
            </div>
        </div>
    </div>
@endsection
