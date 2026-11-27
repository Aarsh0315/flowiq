<?php

namespace Tests\Feature;

use Tests\TestCase;

class MilestoneDBatchD2Test extends TestCase
{
    public function test_batch_d2_operations_product_pages_render_complete_content_and_workflows(): void
    {
        $matrix = [
            'crm-automation' => [
                'headline' => 'Keep your sales pipeline moving without manual data entry.',
                'status' => 'In Development',
                'workflow' => ['New Lead', 'Data Validation', 'Qualification', 'CRM Update', 'Follow-Up Task'],
                'scenarios' => ['New Lead Capture', 'Lead Qualification', 'Sales Follow-Up'],
                'svgs' => [
                    '/images/products/crm-automation/hero-mockup.svg',
                    '/images/products/crm-automation/pipeline-sync-preview.svg',
                    '/images/products/crm-automation/followup-cadence-preview.svg',
                ],
            ],
            'document-ai' => [
                'headline' => 'Transform invoices, forms and PDFs into structured business data.',
                'status' => 'Concept Preview',
                'workflow' => ['Sample Document', 'Information Extraction', 'Validation', 'Structured Data', 'Business System Update'],
                'scenarios' => ['Invoice Processing', 'Receipt Extraction', 'Business Document Classification'],
                'svgs' => [
                    '/images/products/document-ai/hero-mockup.svg',
                    '/images/products/document-ai/extraction-validation-preview.svg',
                    '/images/products/document-ai/review-queue-preview.svg',
                ],
            ],
            'appointment-automation' => [
                'headline' => 'Effortless scheduling, confirmations and no-show reduction.',
                'status' => 'Coming Soon',
                'workflow' => ['Booking Request', 'Availability Check', 'Slot Selection', 'Confirmation', 'Reminder Scheduling'],
                'scenarios' => ['New Appointment', 'Appointment Rescheduling', 'Reminder Preparation'],
                'svgs' => [
                    '/images/products/appointment-automation/hero-mockup.svg',
                    '/images/products/appointment-automation/calendar-slots-preview.svg',
                    '/images/products/appointment-automation/reminder-reschedule-preview.svg',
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

            // Ensure no file upload input exists anywhere (especially on Document AI)
            $response->assertDontSee('type="file"', false);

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
    }
}
