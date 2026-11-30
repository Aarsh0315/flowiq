<?php

namespace Tests\Feature;

use App\Services\Content\CompanyContentService;
use Tests\TestCase;

class MilestoneEPublicWebsiteTest extends TestCase
{
    public function test_technologies_and_services_pages_are_not_exposed_publicly(): void
    {
        $this->get('/technologies')->assertStatus(404);
        $this->get('/services')->assertStatus(404);

        // Internal service methods remain preserved for future use
        $companyService = app(CompanyContentService::class);
        $this->assertNotEmpty($companyService->getTechnologiesPageData());
        $this->assertNotEmpty($companyService->getServicesPageData());
    }

    public function test_about_and_contact_pages_render_cleanly_with_live_csrf_contact_form(): void
    {
        $about = $this->get('/about');
        $about->assertStatus(200);
        $about->assertSee('Our Vision', false);
        $about->assertSee('Our Mission', false);

        $contact = $this->get('/contact');
        $contact->assertStatus(200);
        $html = $contact->getContent();

        preg_match('/<form[^>]*id="flowiq-contact-form"[^>]*>(.*?)<\/form>/s', $html, $matches);
        $formInner = $matches[1] ?? '';
        $this->assertNotEmpty($formInner);

        $this->assertStringContainsString('name="_token"', $formInner);
        $this->assertStringContainsString('name="full_name"', $formInner);
        $this->assertStringContainsString('name="business_email"', $formInner);
        $this->assertStringContainsString('name="company_name"', $formInner);
        $this->assertStringContainsString('name="enquiry_type"', $formInner);
        $this->assertStringContainsString('name="related_product"', $formInner);
        $this->assertStringContainsString('name="message"', $formInner);
        $this->assertStringContainsString('name="privacy_consent"', $formInner);
        $this->assertMatchesRegularExpression('/<button\b[^>]*\btype\s*=\s*["\']submit["\']/i', $formInner);
        $this->assertStringNotContainsString('mailto:', $html);
        $this->assertStringNotContainsString('tel:', $html);
    }

    public function test_draft_legal_pages_carry_draft_banner_and_unknown_legal_slug_returns_404(): void
    {
        $legalSlugs = [
            'privacy-policy',
            'terms-of-use',
            'cookie-policy',
        ];

        foreach ($legalSlugs as $slug) {
            $resp = $this->get("/legal/{$slug}");
            $resp->assertStatus(200);
            $resp->assertSee('Draft Preparation Document — Not Legally Reviewed or Finalized', false);
        }

        $this->get('/legal/unknown-legal-page')->assertStatus(404);
        $this->get('/legal/third-party-notices')->assertStatus(404);
    }

    public function test_noindex_protection_robots_txt_and_five_product_sitemap_xml_are_configured_cleanly(): void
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
        $sitemap->assertDontSee('/services', false);
        $sitemap->assertDontSee('/technologies', false);
        $sitemap->assertDontSee('crm-automation', false);
        $sitemap->assertSee('/about', false);
        $sitemap->assertSee('/contact', false);
        $sitemap->assertSee('/book-demo', false);
        $sitemap->assertSee('/products/whatsapp-automation', false);
        $sitemap->assertSee('/products/instagram-automation', false);
    }

    public function test_every_public_page_renders_200_with_valid_links_theme_switch_and_zero_tech_stack_leakage(): void
    {
        $companyService = app(CompanyContentService::class);
        $urls = $companyService->getSitemapUrls();
        $this->assertCount(13, $urls);

        $checkedPaths = [];
        $forbiddenStackTerms = ['Laravel', 'MySQL', 'Tailwind', 'Three.js', 'Docker', 'Playwright'];

        foreach ($urls as $fullUrl) {
            $path = parse_url($fullUrl, PHP_URL_PATH) ?: '/';
            $resp = $this->get($path);
            $resp->assertStatus(200);
            $checkedPaths[$path] = true;

            $html = $resp->getContent();
            $this->assertStringContainsString('data-theme="light"', $html);
            $this->assertStringContainsString('data-theme-toggle', $html);

            // Check visible text for internal website tech stack
            $visibleText = strip_tags((string) preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $html));
            foreach ($forbiddenStackTerms as $term) {
                $this->assertStringNotContainsStringIgnoringCase(
                    $term,
                    $visibleText,
                    "Forbidden internal stack term '{$term}' found on {$path}"
                );
            }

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
