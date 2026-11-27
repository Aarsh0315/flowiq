<?php

namespace Tests\Feature;

use Tests\TestCase;

class MilestoneDBatchD1Test extends TestCase
{
    public function test_batch_d1_communication_product_pages_render_complete_content_and_workflows(): void
    {
        $matrix = [
            'ai-voice-agents' => [
                'headline' => 'Intelligent voice receptionists that never miss a call.',
                'status' => 'Concept Preview',
                'workflow' => ['Incoming Call', 'Speech Processing', 'Intent Recognition', 'Business Action', 'Call Summary'],
                'scenarios' => ['Incoming Customer Enquiry', 'Appointment Scheduling', 'Customer Support Escalation'],
                'svgs' => [
                    '/images/products/ai-voice-agents/hero-mockup.svg',
                    '/images/products/ai-voice-agents/call-transcript-preview.svg',
                    '/images/products/ai-voice-agents/voice-routing-preview.svg',
                ],
            ],
            'ai-chatbots-and-assistants' => [
                'headline' => 'Instant, accurate answers grounded in your business knowledge.',
                'status' => 'In Development',
                'workflow' => ['Customer Question', 'Knowledge Retrieval', 'Response Preparation', 'Customer Reply', 'Conversation Update'],
                'scenarios' => ['Product Enquiry', 'Knowledge-Base Question', 'Human Support Handover'],
                'svgs' => [
                    '/images/products/ai-chatbots-and-assistants/hero-mockup.svg',
                    '/images/products/ai-chatbots-and-assistants/knowledge-grounding-preview.svg',
                    '/images/products/ai-chatbots-and-assistants/support-handover-preview.svg',
                ],
            ],
            'email-automation' => [
                'headline' => 'Smart inbox triage and timely follow-ups at scale.',
                'status' => 'Concept Preview',
                'workflow' => ['Incoming Email', 'Classification', 'Response Draft', 'Human Approval', 'Simulated Follow-Up'],
                'scenarios' => ['Incoming Sales Enquiry', 'Customer Support Email', 'Follow-Up Preparation'],
                'svgs' => [
                    '/images/products/email-automation/hero-mockup.svg',
                    '/images/products/email-automation/inbox-triage-preview.svg',
                    '/images/products/email-automation/draft-approval-preview.svg',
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

            // Verify anchor integrity
            $html = $response->getContent();
            preg_match_all('/href="#([a-zA-Z0-9_-]+)"/', $html, $hrefMatches);
            foreach (array_unique($hrefMatches[1] ?? []) as $targetId) {
                $this->assertMatchesRegularExpression('/id="' . preg_quote($targetId, '/') . '"/', $html);
            }

            // Verify Book a Demo preselection & dynamic product hero visual
            $demoResp = $this->get("/book-demo?product={$slug}");
            $demoResp->assertStatus(200);
            $demoResp->assertSee($expected['svgs'][0], false);
            $this->assertMatchesRegularExpression('/<option\s+value="' . preg_quote($slug, '/') . '"\s+selected\b/i', $demoResp->getContent());
        }
    }
}
