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
            'title' => 'Product Portfolio — FlowIQ Technologies | Intelligent Automation & AI Products',
            'description' => 'Explore FlowIQ’s portfolio of 10 intelligent automation and AI product concepts, including WhatsApp Automation, AI Voice Agents, AI Chatbots, CRM Automation, Document AI, and Email Automation.',
            'canonical' => rtrim((string) config('app.url', 'https://flowiq.test'), '/') . '/products',
            'og_type' => 'website',
            'site_name' => 'FlowIQ Technologies',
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

        return view('pages.products.show', [
            'seo' => $product['seo'],
            'faqs' => $product['faqs'] ?? [],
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
