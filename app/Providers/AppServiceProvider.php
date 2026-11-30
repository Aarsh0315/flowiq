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
use App\Services\Content\ProductContentService;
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
        $this->app->scoped(ProductContentService::class);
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
                        ->withInput($this->publicOldInput($req, ['full_name', 'business_email', 'company_name', 'enquiry_type', 'related_product', 'message', 'privacy_consent']))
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
                        ->withInput($this->publicOldInput($req, ['first_name', 'last_name', 'business_email', 'company_name', 'interested_product',
                            'business_requirements', 'preferred_contact_method', 'country_code', 'phone_number', 'country', 'preferred_language', 'privacy_consent']))
                        ->withErrors([
                            'rate_limit' => 'Too many demo requests from your network. Please wait a minute before trying again.',
                        ])
                        ->withHeaders($headers);
                });
        });
    }
    private function publicOldInput(Request $request, array $fields): array
    {
        return array_map(
            fn ($value) => is_string($value) ? mb_substr($value, 0, 4000) : $value,
            array_filter($request->only($fields), 'is_scalar')
        );
    }

}
