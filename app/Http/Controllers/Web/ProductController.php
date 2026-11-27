<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Content\LandingPageContentService;
use App\Services\Content\ProductContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductContentService $productService,
        protected LandingPageContentService $landingService
    ) {}

    /**
     * Render the FlowIQ Product Catalogue (/products) showcasing all 10 proposed products.
     */
    public function index(): View
    {
        $seo = [
            'title' => 'Products — FlowIQ | Intelligent Customer & Inbox Automation',
            'description' => 'Explore the five intelligent automation products FlowIQ is developing across WhatsApp, Instagram, AI Chatbots, Email Automation, and AI Voice Agents.',
            'canonical' => rtrim((string) config('app.url', 'https://flowiq.test'), '/') . '/products',
            'og_type' => 'website',
            'site_name' => 'FlowIQ',
        ];

        return view('pages.products.index', [
            'seo' => $seo,
            'navigation' => $this->landingService->getNavigation(),
            'featuredProducts' => $this->productService->getFeaturedProducts(),
            'products' => $this->productService->getAllProducts(),
            'categories' => $this->productService->getProductCategories(),
            'consultation' => $this->landingService->getConsultationOptions(),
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
}
