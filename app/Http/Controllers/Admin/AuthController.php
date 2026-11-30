<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use App\Services\Admin\AdminAudit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Display the FlowIQ Admin sign-in screen (/admin/login).
     */
    public function create(): View
    {
        return view('admin.auth.login', [
            'pageTitle' => 'Admin Sign In — FlowIQ',
        ]);
    }

    /**
     * Handle an incoming administrator authentication request.
     */
    public function store(AdminLoginRequest $request, AdminAudit $audit): RedirectResponse
    {
        $user = $request->authenticate();

        $request->session()->regenerate();

        DB::transaction(function () use ($request, $user, $audit): void {
            $user->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ])->save();
            $audit->record($user, 'authentication', 'login', $user->id);
        });

        $intended = $request->session()->pull('url.intended');
        $parts = is_string($intended) ? parse_url($intended) : false;
        $path = $parts['path'] ?? '';
        if (is_array($parts)
            && ! isset($parts['user']) && ! isset($parts['pass'])
            && rtrim(($parts['scheme'] ?? '').'://'.($parts['host'] ?? '').(isset($parts['port']) ? ':'.$parts['port'] : ''), '/') === $request->getSchemeAndHttpHost()
            && preg_match('~^/admin(?:/[a-zA-Z0-9_-]+)*/?$~D', $path)
            && $path !== '/admin/login') {
            return redirect()->to($path.(isset($parts['query']) ? '?'.$parts['query'] : ''));
        }

        return to_route('admin.dashboard');
    }

    /**
     * Log the administrator out and invalidate the session securely.
     */
    public function destroy(Request $request, AdminAudit $audit): RedirectResponse
    {
        $user = $request->user();
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $audit->record($user, 'authentication', 'logout', $user->id);

        return redirect()
            ->route('admin.login')
            ->with('status', 'You have been signed out securely.');
    }
}
