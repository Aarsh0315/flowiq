<?php

namespace App\Providers;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\LeadSource;
use App\Models\Product;
use App\Observers\AdminMutationObserver;
use App\Services\Settings\WebsiteSettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(WebsiteSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Vite $vite): void
    {
        foreach ([ContactEnquiry::class, DemoRequest::class, Lead::class, LeadFollowUp::class, LeadSource::class, Product::class] as $model) {
            $model::observe(AdminMutationObserver::class);
        }

        View::composer([
            'layouts.app', 'components.layout.navbar', 'components.layout.footer',
            'components.sections.workflow-hero', 'components.products.landing-hero', 'components.products.landing-cta',
            'pages.home', 'pages.about', 'pages.contact', 'pages.products.index',
        ], fn ($view) => $view->with('website', app(WebsiteSettings::class)->publicValues()));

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
