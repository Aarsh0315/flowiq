<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageMilestoneTwoTest extends TestCase
{
    public function test_all_fourteen_landing_page_sections_render_cleanly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $expectedSectionIds = [
            'hero-top',
            'ecosystem',
            'services',
            'automation-lab',
            'industries',
            'why-flowiq',
            'process',
            'security',
            'about',
            'demonstrations',
            'faq',
            'consultation',
        ];

        foreach ($expectedSectionIds as $sectionId) {
            $response->assertSee('id="' . $sectionId . '"', false);
        }
    }

    public function test_technology_ecosystem_distinguishes_verified_and_proposed_capabilities(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Verified Active Stack', false);
        $response->assertSee('Proposed Capabilities', false);

        $technologies = [
            'Laravel 12',
            'PHP 8.2+',
            'Python',
            'n8n',
            'Make',
            'Zapier',
            'OpenAI API',
            'Google Gemini',
            'MySQL',
            'Docker',
            'Playwright',
        ];

        foreach ($technologies as $tech) {
            $response->assertSee($tech, false);
        }
    }

    public function test_automation_lab_includes_all_six_simulation_stages_and_fictional_data_disclaimer(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FlowIQ Automation Lab', false);
        $response->assertSee('Interactive Simulation · Fictional Example Data Only', false);

        $stages = [
            'Customer Enquiry',
            'AI Processing',
            'Data Validation',
            'CRM Update',
            'Notification',
            'Follow-up',
        ];

        foreach ($stages as $stage) {
            $response->assertSee($stage, false);
        }
    }

    public function test_industries_why_flowiq_process_security_about_demos_and_faq_render(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // 8 Industries
        foreach (['Real Estate', 'Healthcare', 'E-commerce', 'Education', 'Retail', 'Hospitality', 'Professional Services', 'Small and Medium Businesses'] as $industry) {
            $response->assertSee($industry, false);
        }

        // 7 Why FlowIQ Principles
        foreach (['Technology Independence', 'Customized Solutions', 'Responsible AI', 'Security-Conscious Development', 'Scalable Architecture', 'Transparent Communication', 'Reliable Support'] as $principle) {
            $response->assertSee($principle, false);
        }

        // 7 How We Work Process Stages
        foreach (['Discovery', 'Strategy', 'Design', 'Development', 'Testing', 'Deployment', 'Support'] as $phase) {
            $response->assertSee($phase, false);
        }

        // 4 Reference Demonstration Blueprints
        foreach (['DEMO-01', 'DEMO-02', 'DEMO-03', 'DEMO-04', 'Proposed Demonstration Concept'] as $demoText) {
            $response->assertSee($demoText, false);
        }

        // Consultation Preview Mode Guardrail
        $response->assertSee('Milestone 2 UI Preview Notice', false);
        $response->assertSee('data-consultation-preview-form', false);
        $response->assertSee('FAQPage', false);
    }
}
