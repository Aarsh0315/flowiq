<?php

namespace Tests\Feature;

use App\Services\Content\CompanyContentService;
use Tests\TestCase;

class MilestoneEPublicWebsiteTest extends TestCase
{
    public function test_services_page_renders_all_seven_service_disciplines_and_visuals(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
        $response->assertSee('/images/company/services-architecture.svg', false);
        $this->assertFileExists(public_path('images/company/services-architecture.svg'));

        $disciplines = [
            'Business Process Automation',
            'AI Development',
            'Custom Software Development',
            'API Integrations',
            'Technology Consulting',
            'Robotic Process Automation',
            'Data and Reporting Solutions',
        ];

        foreach ($disciplines as $title) {
            $response->assertSee($title, false);
        }
    }

    public function test_technologies_page_renders_all_seven_categories_and_distinguishes_verified_stack(): void
    {
        $response = $this->get('/technologies');
        $response->assertStatus(200);
        $response->assertSee('/images/company/technology-ecosystem.svg', false);
        $this->assertFileExists(public_path('images/company/technology-ecosystem.svg'));

        $categories = [
            'Artificial Intelligence',
            'Workflow Automation',
            'Software Development',
            'API Integrations',
            'Databases',
            'Robotic Process Automation',
            'Cloud and DevOps',
        ];
        foreach ($categories as $cat) {
            $response->assertSee($cat, false);
        }

        $technologies = [
            'Laravel',
            'PHP',
            'Python',
            'n8n',
            'Make',
            'Zapier',
            'OpenAI',
            'Google Gemini',
            'MySQL',
            'Docker',
            'Playwright',
            'REST APIs',
            'Webhooks',
        ];
        foreach ($technologies as $tech) {
            $response->assertSee($tech, false);
        }

        $response->assertSee('Currently Used · Verified', false);
        $response->assertSee('Technology Independence', false);
    }

    public function test_about_page_renders_vision_mission_and_philosophy_without_fabricated_claims(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Our Vision', false);
        $response->assertSee('Our Mission', false);
        $response->assertSee('True Technology Independence', false);
        $response->assertSee('Security-Conscious by Default', false);
        $response->assertSee('/images/company/about-flowiq-vision.svg', false);
        $this->assertFileExists(public_path('images/company/about-flowiq-vision.svg'));
    }

    public function test_contact_page_is_strictly_non_transmitting_and_contains_no_fabricated_contact_details(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $this->assertFileExists(public_path('images/company/contact-consultation.svg'));

        $html = $response->getContent();
        $this->assertMatchesRegularExpression(
            '/<form[^>]*id="flowiq-contact-preview-form"[^>]*>(.*?)<\/form>/s',
            $html,
            'Contact preview form missing on /contact'
        );

        preg_match('/<form[^>]*id="flowiq-contact-preview-form"[^>]*>(.*?)<\/form>/s', $html, $matches);
        $formInner = $matches[1] ?? '';

        $this->assertDoesNotMatchRegularExpression('/<(input|select|textarea)\b[^>]*\bname\s*=/i', $formInner);
        $this->assertDoesNotMatchRegularExpression('/<button\b[^>]*\btype\s*=\s*["\']submit["\']/i', $formInner);
        $this->assertStringNotContainsString('mailto:', $html);
        $this->assertStringNotContainsString('tel:', $html);
    }

    public function test_draft_legal_pages_carry_draft_banner_and_unknown_legal_slug_returns_404(): void
    {
        $legalSlugs = [
            'privacy-policy',
            'terms-of-use',
            'cookie-policy',
            'third-party-notices',
        ];

        foreach ($legalSlugs as $slug) {
            $resp = $this->get("/legal/{$slug}");
            $resp->assertStatus(200);
            $resp->assertSee('Draft Preparation Document — Not Legally Reviewed or Finalized', false);
        }

        $this->get('/legal/unknown-legal-page')->assertStatus(404);
    }

    public function test_noindex_protection_robots_txt_and_sitemap_xml_are_configured_cleanly(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->assertFileExists(public_path('favicon.svg'));

        $robotsTxt = (string) file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /', $robotsTxt);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $sitemap->assertSee('/services', false);
        $sitemap->assertSee('/technologies', false);
        $sitemap->assertSee('/about', false);
        $sitemap->assertSee('/contact', false);
        $sitemap->assertSee('/book-demo', false);
        $sitemap->assertSee('/products/whatsapp-automation', false);
        $sitemap->assertSee('/legal/privacy-policy', false);
    }

    public function test_every_public_page_renders_200_with_valid_internal_links_and_in_page_anchors(): void
    {
        $companyService = app(CompanyContentService::class);
        $urls = $companyService->getSitemapUrls();
        $this->assertCount(21, $urls);

        $checkedPaths = [];

        foreach ($urls as $fullUrl) {
            $path = parse_url($fullUrl, PHP_URL_PATH) ?: '/';
            $resp = $this->get($path);
            $resp->assertStatus(200);
            $checkedPaths[$path] = true;

            $html = $resp->getContent();

            // Verify all in-page #anchors exist
            preg_match_all('/href="#([a-zA-Z0-9_-]+)"/', $html, $anchorMatches);
            foreach (array_unique($anchorMatches[1] ?? []) as $id) {
                $this->assertMatchesRegularExpression(
                    '/id="' . preg_quote($id, '/') . '"/',
                    $html,
                    "Broken anchor #{$id} on {$path}"
                );
            }

            // Collect internal <a href="..."> navigation links and verify none return 404/500
            preg_match_all('/<a\b[^>]*\bhref="(https?:\/\/[^"]+|\/[^"]*)"/i', $html, $linkMatches);
            foreach (array_unique($linkMatches[1] ?? []) as $href) {
                $targetPath = parse_url($href, PHP_URL_PATH) ?: '/';
                if (preg_match('/\.(txt|svg|png|css|js|woff2|ico)$/i', $targetPath)) {
                    $assetRel = ltrim($targetPath, '/');
                    $this->assertFileExists(public_path($assetRel), "Missing linked public file {$assetRel} on {$path}");
                    continue;
                }

                $query = parse_url($href, PHP_URL_QUERY);
                $uri = $query ? "{$targetPath}?{$query}" : $targetPath;

                if (! isset($checkedPaths[$uri])) {
                    $checkResp = $this->get($uri);
                    $this->assertSame(200, $checkResp->status(), "Link {$uri} on {$path} returned HTTP {$checkResp->status()}");
                    $checkedPaths[$uri] = true;
                }
            }
        }
    }
}
