<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreDemoRequest;
use App\Models\DemoRequest;
use App\Services\Content\LandingPageContentService;
use App\Services\Content\ProductContentService;
use App\Services\Email\EmailEvents;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Support\DatabaseWrite;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductContentService $productService,
        protected LandingPageContentService $landingService
    ) {}

    /**
     * Render the catalogue of publicly enabled products.
     */
    public function index(): View
    {
        $seo = [
            'title' => 'Products — FlowIQ | Intelligent Customer & Inbox Automation',
            'description' => 'Explore FlowIQ products for customer communication and everyday business automation.',
            'canonical' => rtrim((string) config('app.url', 'https://flowiq.test'), '/') . '/products',
            'og_type' => 'website',
            'site_name' => 'FlowIQ',
        ];

        return view('pages.products.index', [
            'seo' => $seo,
            'navigation' => $this->landingService->getNavigation(),
            'featuredProducts' => $this->productService->getFeaturedProducts(),
            'products' => $this->productService->getPortfolioProducts(),
            'footer' => $this->landingService->getFooterData(),
        ]);
    }

    /**
     * Render a dedicated product sales landing page (/products/{slug}).
     * Returns HTTP 404 for unknown or unpublished product routes.
     */
    public function show(string $slug): View
    {
        $product = $this->productService->getPublishedProductDetail($slug);

        abort_if($product === null, 404);

        $view = match ($slug) {
            'whatsapp-automation' => 'pages.products.whatsapp',
            'instagram-automation' => 'pages.products.instagram',
            'ai-chatbots-and-assistants' => 'pages.products.chatbots',
            'email-automation' => 'pages.products.email',
            'ai-voice-agents' => 'pages.products.voice',
            default => 'pages.products.show',
        };

        return view($view, [
            'seo' => $product['seo'],
            'faqs' => $slug === 'whatsapp-automation' ? [] : ($product['faqs'] ?? []),
            'product' => $product,
            'navigation' => $this->landingService->getNavigation(),
            'featuredProducts' => $this->productService->getFeaturedProducts(),
            'footer' => $this->landingService->getFooterData(),
        ]);
    }

    /**
     * Render the dedicated Book a Demo page (/book-demo) with validated product slug pre-selection.
     */
    public function bookDemo(Request $request): View
    {
        $requestedProduct = $request->query('product');
        $slug = is_string($requestedProduct) ? trim($requestedProduct) : null;

        $demoData = $this->productService->getBookDemoPageData($slug);

        return view('pages.book-demo', array_merge($demoData, [
            'navigation' => $this->landingService->getNavigation(),
            'featuredProducts' => $this->productService->getFeaturedProducts(),
            'footer' => $this->landingService->getFooterData(),
        ]));
    }

    /**
     * Store a validated public Book a Demo request.
     */
    public function storeDemo(StoreDemoRequest $request, EmailEvents $emails): RedirectResponse
    {
        $validated = $request->validated();

        $demoRequest = DatabaseWrite::run(function () use ($request, $validated, $emails): DemoRequest {
            $request->ensureNotDuplicate();
            $demoRequest = DemoRequest::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'business_email' => $validated['business_email'],
                'company_name' => $validated['company_name'],
                'interested_product' => $validated['interested_product'],
                'business_requirements' => $validated['business_requirements'],
                'preferred_contact_method' => $validated['preferred_contact_method'] ?? 'email',
                'country_code' => ! empty($validated['phone_number']) ? ($validated['country_code'] ?? null) : null,
                'phone_number' => $validated['phone_number'] ?? null,
                'country' => $validated['country'] ?? null,
                'preferred_language' => $validated['preferred_language'] ?? null,
                'privacy_consent' => true,
                'status' => DemoRequest::STATUS_NEW,
                'submission_hash' => $request->submissionHash(),
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 512),
                'submitted_at' => now(),
            ]);
            $emails->submitted($demoRequest);

            return $demoRequest;
        });

        $product = $this->productService->getProductBySlug($demoRequest->interested_product, true);

        return redirect()
            ->to(route('demo.show', ['product' => $demoRequest->interested_product]) . '#flowiq-book-demo-form')
            ->with('demo_submitted', [
                'reference' => $demoRequest->reference,
                'first_name' => $demoRequest->first_name,
                'product_name' => $product['name'] ?? $demoRequest->interested_product,
            ]);
    }
}
