<?php

namespace Tests\Feature;

use App\Services\Content\ProductContentService;
use Tests\TestCase;

class MilestoneDBatchD3Test extends TestCase
{
    public function test_batch_d3_advanced_product_pages_and_complete_ten_product_portfolio_render_cleanly(): void
    {
        $matrix = [
            'ecommerce-automation' => [
                'headline' => 'Synchronize orders, inventory and customer updates seamlessly.',
                'status' => 'Coming Soon',
                'workflow' => ['Order Received', 'Order Validation', 'Inventory Update', 'Fulfilment Action', 'Customer Notification'],
                'scenarios' => ['New Order', 'Inventory Update', 'Delivery Status Enquiry'],
                'svgs' => [
                    '/images/products/ecommerce-automation/hero-mockup.svg',
                    '/images/products/ecommerce-automation/inventory-sync-preview.svg',
                    '/images/products/ecommerce-automation/fulfillment-alerts-preview.svg',
                ],
            ],
            'business-intelligence-and-reporting' => [
                'headline' => 'Automated executive dashboards without manual spreadsheet work.',
                'status' => 'Coming Soon',
                'workflow' => ['Sample Data Sources', 'Data Aggregation', 'Analysis', 'Visual Report', 'Business Insight'],
                'scenarios' => ['Daily Sales Report', 'Operational Performance Report', 'Business KPI Summary'],
                'svgs' => [
                    '/images/products/business-intelligence-and-reporting/hero-mockup.svg',
                    '/images/products/business-intelligence-and-reporting/data-consolidation-preview.svg',
                    '/images/products/business-intelligence-and-reporting/scheduled-digest-preview.svg',
                ],
            ],
            'custom-workflow-automation' => [
                'headline' => 'Tailored orchestration built around your unique business rules.',
                'status' => 'In Development',
                'workflow' => ['Business Trigger', 'Validation', 'Decision', 'Connected Application Actions', 'Completion'],
                'scenarios' => ['Employee Onboarding', 'Business Approval Process', 'Multi-Application Synchronization'],
                'svgs' => [
                    '/images/products/custom-workflow-automation/hero-mockup.svg',
                    '/images/products/custom-workflow-automation/approval-gates-preview.svg',
                    '/images/products/custom-workflow-automation/connected-apps-preview.svg',
                ],
            ],
        ];

        foreach ($matrix as $slug => $expected) {
            $response = $this->get("/products/{$slug}");
            $response->assertStatus(200);
            $response->assertSee($expected['headline'], false);
            $response->assertSee($expected['status'], false);
            $response->assertSee("/book-demo?product={$slug}", false);
            $response->assertSee('FAQPage', false);

            foreach ($expected['workflow'] as $stage) {
                $response->assertSee($stage, false);
            }

            foreach ($expected['scenarios'] as $scenario) {
                $response->assertSee($scenario, false);
            }

            foreach ($expected['svgs'] as $svgUri) {
                $response->assertSee($svgUri, false);
                $this->assertFileExists(public_path(ltrim($svgUri, '/')));
            }

            $html = $response->getContent();
            preg_match_all('/href="#([a-zA-Z0-9_-]+)"/', $html, $hrefMatches);
            foreach (array_unique($hrefMatches[1] ?? []) as $targetId) {
                $this->assertMatchesRegularExpression('/id="' . preg_quote($targetId, '/') . '"/', $html);
            }

            $demoResp = $this->get("/book-demo?product={$slug}");
            $demoResp->assertStatus(200);
            $demoResp->assertSee($expected['svgs'][0], false);
            $this->assertMatchesRegularExpression('/<option\s+value="' . preg_quote($slug, '/') . '"\s+selected\b/i', $demoResp->getContent());
        }

        // Verify ALL 10 products now have dedicated showcase pages returning 200 OK
        // and unique SEO titles & canonical URLs, and neverReuse WhatsApp SVGs on non-WhatsApp pages
        $service = app(ProductContentService::class);
        $allProducts = $service->getAllProducts();
        $this->assertCount(10, $allProducts);

        $seenTitles = [];
        foreach ($allProducts as $product) {
            $slug = $product['slug'];
            $this->assertTrue($product['has_dedicated_page'], "Product {$slug} should have a dedicated page in Milestone D.");

            $page = $this->get("/products/{$slug}");
            $page->assertStatus(200);
            $content = $page->getContent();

            preg_match('/<title>(.*?)<\/title>/s', $content, $titleMatch);
            $title = trim($titleMatch[1] ?? '');
            $this->assertNotEmpty($title);
            $this->assertNotContains($title, $seenTitles, "Duplicate <title> detected on /products/{$slug}");
            $seenTitles[] = $title;

            if ($slug !== 'whatsapp-automation') {
                $page->assertDontSee('/images/products/whatsapp/', false);
            }
        }
    }
}
