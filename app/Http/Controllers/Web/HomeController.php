<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the FlowIQ Technologies landing page (Milestone 1: Foundation, Navigation & Hero).
     */
    public function index(): View
    {
        $seo = [
            'title' => 'FlowIQ Technologies — Intelligence in Motion | AI, Automation & Custom Software',
            'description' => 'FlowIQ designs intelligent automation systems, AI-powered solutions and custom digital technologies that help businesses simplify operations, connect systems and scale efficiently.',
            'canonical' => config('app.url', 'https://flowiq.test'),
            'og_type' => 'website',
            'site_name' => 'FlowIQ Technologies',
        ];

        // All 10 proposed service categories preserved in architecture with explicit preview status
        $proposedServices = [
            [
                'slug' => 'ai-agents-intelligent-assistants',
                'title' => 'AI Agents and Intelligent Assistants',
                'short_description' => 'Context-aware autonomous agents and reasoning workflows tailored to enterprise knowledge.',
                'icon' => 'bot',
                'status' => 'preview',
            ],
            [
                'slug' => 'business-process-automation',
                'title' => 'Business Process Automation',
                'short_description' => 'End-to-end orchestration of multi-department operations to eliminate manual bottlenecks.',
                'icon' => 'workflow',
                'status' => 'preview',
            ],
            [
                'slug' => 'workflow-automation',
                'title' => 'Workflow Automation',
                'short_description' => 'Event-driven pipelines connecting triggers, approvals, and cross-application actions.',
                'icon' => 'git-branch',
                'status' => 'preview',
            ],
            [
                'slug' => 'robotic-process-automation',
                'title' => 'Robotic Process Automation',
                'short_description' => 'Deterministic task automation for legacy interfaces and high-volume rule-based routines.',
                'icon' => 'cpu',
                'status' => 'preview',
            ],
            [
                'slug' => 'marketing-sales-automation',
                'title' => 'Marketing and Sales Automation',
                'short_description' => 'Intelligent lead routing, CRM lifecycle synchronization, and pipeline enrichment.',
                'icon' => 'trending-up',
                'status' => 'preview',
            ],
            [
                'slug' => 'whatsapp-communication-automation',
                'title' => 'WhatsApp and Communication Automation',
                'short_description' => 'Omnichannel conversational routing, automated notifications, and customer response flows.',
                'icon' => 'message-square',
                'status' => 'preview',
            ],
            [
                'slug' => 'document-data-automation',
                'title' => 'Document and Data Automation',
                'short_description' => 'Structured data extraction, validation pipelines, and automated document generation.',
                'icon' => 'file-spreadsheet',
                'status' => 'preview',
            ],
            [
                'slug' => 'api-software-integrations',
                'title' => 'API and Software Integrations',
                'short_description' => 'Resilient REST, GraphQL, and webhook middleware unifying fragmented software ecosystems.',
                'icon' => 'network',
                'status' => 'preview',
            ],
            [
                'slug' => 'custom-software-development',
                'title' => 'Custom Software Development',
                'short_description' => 'Full-stack web applications, internal portals, and proprietary SaaS platforms built on Laravel.',
                'icon' => 'code-2',
                'status' => 'preview',
            ],
            [
                'slug' => 'cloud-it-automation',
                'title' => 'Cloud and IT Automation',
                'short_description' => 'Containerized deployments, infrastructure workflows, and automated system monitoring.',
                'icon' => 'cloud',
                'status' => 'preview',
            ],
        ];

        $solutionPillars = [
            [
                'title' => 'Intelligent Operations Architecture',
                'summary' => 'Unify disparate software stacks into a single event-driven operational fabric.',
                'icon' => 'layers',
            ],
            [
                'title' => 'Vendor-Agnostic Workflow Engineering',
                'summary' => 'Select the right orchestration engine—custom code, APIs, or workflow platforms—without lock-in.',
                'icon' => 'sliders',
            ],
            [
                'title' => 'Applied AI & Decision Pipelines',
                'summary' => 'Embed responsible LLM reasoning, classification, and validation into real business processes.',
                'icon' => 'sparkles',
            ],
            [
                'title' => 'Custom Digital Platforms & Portals',
                'summary' => 'Bespoke Laravel applications engineered for performance, security, and long-term scale.',
                'icon' => 'server',
            ],
        ];

        $navigation = [
            ['label' => 'Home', 'href' => '#hero-top', 'focus' => null, 'type' => 'link'],
            ['label' => 'Services', 'href' => '#services-preview', 'focus' => 'services', 'type' => 'dropdown-services'],
            ['label' => 'Solutions', 'href' => '#solutions-preview', 'focus' => 'solutions', 'type' => 'dropdown-solutions'],
            ['label' => 'Industries', 'href' => '#industries-preview', 'focus' => 'industries', 'type' => 'link'],
            ['label' => 'About', 'href' => '#about-preview', 'focus' => 'about', 'type' => 'link'],
            ['label' => 'Resources', 'href' => '#resources-preview', 'focus' => 'resources', 'type' => 'link'],
            ['label' => 'Contact', 'href' => '#contact-preview', 'focus' => 'consultation', 'type' => 'link'],
        ];

        return view('pages.home', [
            'seo' => $seo,
            'navigation' => $navigation,
            'proposedServices' => $proposedServices,
            'solutionPillars' => $solutionPillars,
        ]);
    }
}
