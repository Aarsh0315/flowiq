<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminAudit;
use App\Services\Admin\AdminDashboardService;
use App\Services\Settings\WebsiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index(Request $request, AdminDashboardService $dashboard, WebsiteSettings $settings)
    {
        return view('admin.profile.index', $dashboard->getSharedAdminContext($request->user(), 'profile') + [
            'pageTitle' => 'Admin Profile — FlowIQ Admin',
            'pageHeading' => 'Admin Profile',
            'pageSubheading' => 'Manage your administrator account and password.',
            'profile' => $request->user(),
            'timezone' => $settings->values()['business_timezone'],
        ]);
    }

    public function update(Request $request, AdminAudit $audit)
    {
        $user = $request->user();
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => Str::lower($email)]);
        }

        $emailChanged = $request->input('email') !== $user->email;
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'current_password' => ['bail', Rule::requiredIf($emailChanged), 'nullable', 'string', 'max:1024', 'current_password:web'],
        ]);

        DB::transaction(function () use ($audit, $user, $validated, $emailChanged): void {
            $user->fill(['name' => $validated['name'], 'email' => $validated['email']]);
            if ($emailChanged) {
                $user->forceFill(['email_verified_at' => null, 'remember_token' => Str::random(60)]);
            }
            $fields = array_intersect_key(['name' => 'Name', 'email' => 'Email'], $user->getDirty());
            if ($fields) {
                $user->save();
                $audit->record($user, 'profile', 'updated', $user->id, fields: $fields);
            }
        });

        if ($emailChanged) {
            $request->session()->regenerate(true);
        }

        return to_route('admin.profile.index')->with('admin_notice', 'Profile saved.');
    }

    public function password(Request $request, AdminAudit $audit)
    {
        $validated = $request->validateWithBag('passwordChange', [
            'current_password' => ['bail', 'required', 'string', 'max:1024', 'current_password:web'],
            'password' => [
                'bail', 'required', 'string', 'confirmed', 'different:current_password', Password::min(10)->mixedCase()->numbers(),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value)) {
                        return;
                    }
                    if (str_contains($value, "\0")) {
                        $fail('The password must not contain null bytes.');
                    } elseif (strlen($value) > 72) {
                        $fail('The password must contain at most 72 bytes.');
                    }
                },
            ],
        ]);
        $user = $request->user();

        DB::transaction(function () use ($audit, $user, $validated): void {
            $user->forceFill(['password' => $validated['password'], 'remember_token' => Str::random(60)])->save();
            $audit->record($user, 'profile', 'password_changed', $user->id);
            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table'))
                    ->where('user_id', $user->id)->delete();
            }
        });
        $request->session()->regenerate(true);

        return to_route('admin.profile.index')->with('admin_notice', 'Password changed.');
    }
}
