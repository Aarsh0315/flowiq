@extends('layouts.admin')

@section('content')
    @php
        $name = old('name', $profile->name);
        $email = old('email', $profile->email);
    @endphp
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <x-admin.card title="Profile Details">
                <form method="post" action="{{ route('admin.profile.update') }}" class="max-w-2xl space-y-4">
                    @csrf @method('PATCH')
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block min-w-0 text-sm font-semibold">Name
                            <input name="name" value="{{ is_string($name) ? $name : $profile->name }}" autocomplete="name" required maxlength="120" class="admin-input mt-1.5">
                        </label>
                        <label class="block min-w-0 text-sm font-semibold">Email address
                            <input type="email" name="email" value="{{ is_string($email) ? $email : $profile->email }}" autocomplete="email" required maxlength="255" class="admin-input mt-1.5">
                        </label>
                    </div>
                    <label class="block text-sm font-semibold">Current password
                        <input type="password" name="current_password" autocomplete="current-password" class="admin-input mt-1.5">
                        <span class="mt-1 block text-xs font-normal text-[var(--admin-muted)]">Required to change your email address.</span>
                    </label>
                    <button class="rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">Save profile</button>
                </form>
            </x-admin.card>
            <x-admin.card title="Change Password">
                @if ($errors->passwordChange->any())
                    <ul role="alert" class="mb-4 list-disc rounded-xl border border-red-500/40 bg-red-500/10 p-4 pl-8 text-sm text-red-700 dark:text-red-300">
                        @foreach ($errors->passwordChange->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <form id="profile-password-form" method="post" action="{{ route('admin.profile.password') }}" class="max-w-2xl space-y-4">
                    @csrf @method('PATCH')
                    <label class="block text-sm font-semibold">Current password
                        <input type="password" name="current_password" autocomplete="current-password" required class="admin-input mt-1.5">
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block min-w-0 text-sm font-semibold">New password
                            <input type="password" name="password" autocomplete="new-password" minlength="10" required class="admin-input mt-1.5">
                        </label>
                        <label class="block min-w-0 text-sm font-semibold">Confirm new password
                            <input type="password" name="password_confirmation" autocomplete="new-password" minlength="10" required class="admin-input mt-1.5">
                        </label>
                    </div>
                    <p class="text-xs text-[var(--admin-muted)]">Use at least 10 characters, including uppercase and lowercase letters and a number.</p>
                    <button type="submit" data-confirm-form="profile-password-form" data-confirm-title="Change your password?" data-confirm-message="Use your new password the next time you sign in." data-confirm-action="Change password" class="rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">Change password</button>
                </form>
            </x-admin.card>
        </div>
        <x-admin.card title="Account" class="min-w-0 self-start">
            <dl class="space-y-4">
                <div><dt class="text-xs font-semibold text-[var(--admin-muted)]">Role</dt><dd class="mt-1"><x-admin.badge variant="pink">{{ $profile->roleLabel() }}</x-admin.badge></dd></div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--admin-muted)]">Last sign-in</dt>
                    <dd class="mt-1 break-words text-sm">
                        {{ $profile->last_login_at ? $profile->last_login_at->copy()->setTimezone($timezone)->format('M j, Y H:i T') : 'No sign-in recorded' }}
                    </dd>
                </div>
                @if ($profile->last_login_ip)
                    <div><dt class="text-xs font-semibold text-[var(--admin-muted)]">Last sign-in IP</dt><dd class="mt-1 break-all font-mono text-sm">{{ $profile->last_login_ip }}</dd></div>
                @endif
            </dl>
        </x-admin.card>
    </div>
@endsection
