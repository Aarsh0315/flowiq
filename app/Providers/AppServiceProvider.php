<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Vite $vite): void
    {
        if ($this->app->environment('production')) {
            $vite->useHotFile(storage_path('framework/vite.hot'));
        }

        RateLimiter::for('contact-submissions', function (Request $request): Limit {
            return Limit::perMinute(5)
                ->by((string) $request->ip())
                ->response(function (Request $req, array $headers) {
                    if ($req->expectsJson()) {
                        return response()->json([
                            'message' => 'Too many enquiry submissions. Please wait a minute before trying again.',
                        ], 429, $headers);
                    }

                    return redirect()
                        ->to(route('contact.index') . '#flowiq-contact-form')
                        ->withInput($req->except('website_url'))
                        ->withErrors([
                            'rate_limit' => 'Too many submissions from your network. Please wait a minute before trying again.',
                        ])
                        ->withHeaders($headers);
                });
        });

        RateLimiter::for('demo-submissions', function (Request $request): Limit {
            return Limit::perMinute(5)
                ->by((string) $request->ip())
                ->response(function (Request $req, array $headers) {
                    if ($req->expectsJson()) {
                        return response()->json([
                            'message' => 'Too many demo requests. Please wait a minute before trying again.',
                        ], 429, $headers);
                    }

                    return redirect()
                        ->to(route('demo.show') . '#flowiq-book-demo-form')
                        ->withInput(array_filter($req->except(['website_url', '_token']), 'is_scalar'))
                        ->withErrors([
                            'rate_limit' => 'Too many demo requests from your network. Please wait a minute before trying again.',
                        ])
                        ->withHeaders($headers);
                });
        });
    }
}
