<?php

namespace App\Services\Content;

class LandingPageContentService
{
    public function __construct(
        protected ProductContentService $productService
    ) {}

    /**
     * Returns concise, customer-focused data for the redesigned FlowIQ Homepage.
     */
    public function getLandingPageData(): array
    {
        $publicProducts = $this->productService->getAllProducts();

        return [
            'seo' => $this->getSeoMetadata(),
            'navigation' => $this->getNavigation(),
            'featuredProducts' => array_values(array_filter($this->productService->getPortfolioProducts(),
                fn (array $product): bool => $product['is_featured'])),
            'products' => $publicProducts,
            'workflows' => HomepageExperience::WORKFLOWS,
            'applications' => HomepageExperience::APPLICATIONS,
            'faqs' => HomepageExperience::FAQS,
            'intro' => $this->getFlowiqIntroduction(),
            'benefits' => $this->getBusinessBenefits(),
            'footer' => $this->getFooterData(),
        ];
    }

    public function getSeoMetadata(): array
    {
        return [
            'title' => 'FlowIQ — Intelligence in Motion | Automate What Matters',
            'description' => 'Discover intelligent automation solutions designed to simplify customer communication and everyday business operations.',
            'canonical' => rtrim((string) config('app.url', 'https://flowiq.test'), '/'),
            'og_type' => 'website',
            'site_name' => 'FlowIQ',
        ];
    }

    /**
     * Clean 5-item Navigation: Home, Products, About, Contact + Book a Demo CTA.
     */
    public function getNavigation(): array
    {
        return [
            ['label' => 'Home', 'href' => '/', 'type' => 'link'],
            ['label' => 'Products', 'href' => '/products', 'type' => 'dropdown-products'],
            ['label' => 'About', 'href' => '/about', 'type' => 'link'],
            ['label' => 'Contact', 'href' => '/contact', 'type' => 'link'],
        ];
    }

    public function getFlowiqIntroduction(): array
    {
        return [
            'eyebrow' => 'About FlowIQ',
            'heading' => 'Making automation simpler.',
            'description' => 'FlowIQ is developing intelligent automation solutions that help businesses connect with customers, simplify repetitive tasks and create more efficient operations.',
        ];
    }

    public function getBusinessBenefits(): array
    {
        return [
            [
                'number' => '01',
                'title' => 'Reduce repetitive manual work',
                'description' => 'Handle routine enquiries, follow-ups, and scheduling steps consistently without hours of manual admin.',
                'icon' => 'zap',
            ],
            [
                'number' => '02',
                'title' => 'Simplify customer communication',
                'description' => 'Meet customers across messaging, web chat, email, and voice with clear, timely responses.',
                'icon' => 'message-square',
            ],
            [
                'number' => '03',
                'title' => 'Connect everyday business operations',
                'description' => 'Keep customer conversations aligned with your team’s leads, bookings, and support handoffs.',
                'icon' => 'workflow',
            ],
            [
                'number' => '04',
                'title' => 'Create more time for meaningful work',
                'description' => 'Free your team from repetitive responses so they can focus on relationships, service, and growth.',
                'icon' => 'sparkles',
            ],
        ];
    }

    public function getConsultationOptions(): array
    {
        return [
            'interests' => array_map(
                fn (array $p) => $p['name'] . ' (' . $p['status'] . ')',
                $this->productService->getAllProducts()
            ),
            'industries' => [
                'Retail & E-commerce',
                'Real Estate',
                'Healthcare & Clinics',
                'Hospitality',
                'Professional Services',
                'Education',
                'Other Business',
            ],
        ];
    }

    public function getFooterData(): array
    {
        return [
            'legal_links' => [
                ['label' => 'Privacy Policy (Draft)', 'href' => '/legal/privacy-policy'],
                ['label' => 'Terms of Use (Draft)', 'href' => '/legal/terms-of-use'],
                ['label' => 'Cookie Policy (Draft)', 'href' => '/legal/cookie-policy'],
            ],
        ];
    }
}
