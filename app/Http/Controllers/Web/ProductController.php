<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Content\LandingPageContentService;
use App\Services\Content\ProductContentService;
use Illuminate\Contracts\View\View;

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
        $products = $this->productService->getAllProducts();
        $categories = $this->productService->getProductCategories();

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
            'products' => $products,
            'categories' => $categories,
            'consultation' => $this->landingService->getConsultationOptions(),
            'footer' => $this->landingService->getFooterData(),
        ]);
    }
}
