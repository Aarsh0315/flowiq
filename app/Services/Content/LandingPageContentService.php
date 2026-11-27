<?php

namespace App\Services\Content;

class LandingPageContentService
{
    public function __construct(
        protected ProductContentService $productService
    ) {}

    /**
     * Returns structured data for the FlowIQ Product Showcase & Sales Homepage.
     */
    public function getLandingPageData(): array
    {
        return [
            'seo' => $this->getSeoMetadata(),
            'navigation' => $this->getNavigation(),
            'featuredProducts' => $this->productService->getFeaturedProducts(),
            'allProducts' => $this->productService->getAllProducts(),
            'customServices' => $this->getCustomServices(),
            'primaryServices' => $this->getCustomServices(),
            'proposedServices' => $this->getDetailedServiceSubcategories(),
            'ecosystem' => $this->getTechnologyEcosystem(),
            'whyFlowiq' => $this->getWhyFlowiqPrinciples(),
            'securityTrust' => $this->getSecurityAndTrust(),
            'aboutFlowiq' => $this->getAboutFlowiq(),
            'faqs' => $this->getFaqs(),
            'consultation' => $this->getConsultationOptions(),
            'footer' => $this->getFooterData(),
        ];
    }

    public function getSeoMetadata(): array
    {
        return [
            'title' => 'FlowIQ Technologies — Intelligence in Motion | Less Manual Work. More Possibilities.',
            'description' => 'Discover intelligent automation, AI-powered products and custom technology designed to transform the way businesses operate.',
            'canonical' => config('app.url', 'https://flowiq.test'),
            'og_type' => 'website',
            'site_name' => 'FlowIQ Technologies',
        ];
    }

    /**
     * Milestone B Navigation Structure:
     * Home, Products, Services, Technologies, About, Contact + Let's Talk CTA.
     */
    public function getNavigation(): array
    {
        return [
            ['label' => 'Home', 'href' => '/', 'type' => 'link'],
            ['label' => 'Products', 'href' => '/products', 'type' => 'dropdown-products'],
            ['label' => 'Services', 'href' => '/#services', 'type' => 'link'],
            ['label' => 'Technologies', 'href' => '/#technologies', 'type' => 'link'],
            ['label' => 'About', 'href' => '/#about', 'type' => 'link'],
            ['label' => 'Contact', 'href' => '#consultation', 'type' => 'link'],
        ];
    }

    /**
     * Compact Technology Ecosystem Showcase (Distinguishes Verified Capabilities from Explored Technologies).
     */
    public function getTechnologyEcosystem(): array
    {
        return [
            'showcase' => [
                ['name' => 'Laravel', 'category' => 'Application Architecture', 'status' => 'Verified Capability', 'is_verified' => true],
                ['name' => 'PHP', 'category' => 'Backend Engineering', 'status' => 'Verified Capability', 'is_verified' => true],
                ['name' => 'MySQL', 'category' => 'Relational Data Modeling', 'status' => 'Verified Capability', 'is_verified' => true],
                ['name' => 'REST & Webhook APIs', 'category' => 'System Connectivity', 'status' => 'Verified Capability', 'is_verified' => true],
                ['name' => 'OpenAI', 'category' => 'AI Reasoning & Assistants', 'status' => 'Explored Integration', 'is_verified' => false],
                ['name' => 'Google Gemini', 'category' => 'Multimodal AI Workflows', 'status' => 'Explored Integration', 'is_verified' => false],
                ['name' => 'Python', 'category' => 'AI & Document Pipelines', 'status' => 'Explored Capability', 'is_verified' => false],
                ['name' => 'n8n', 'category' => 'Workflow Orchestration', 'status' => 'Explored Capability', 'is_verified' => false],
                ['name' => 'Make', 'category' => 'Cloud Process Automation', 'status' => 'Explored Capability', 'is_verified' => false],
                ['name' => 'Zapier', 'category' => 'SaaS App Connectivity', 'status' => 'Explored Capability', 'is_verified' => false],
                ['name' => 'Docker', 'category' => 'Container Infrastructure', 'status' => 'Explored Capability', 'is_verified' => false],
                ['name' => 'Playwright', 'category' => 'Browser & UI Automation', 'status' => 'Explored Capability', 'is_verified' => false],
            ],
        ];
    }

    /**
     * Five Custom Technology Services for the Homepage.
     */
    public function getCustomServices(): array
    {
        return [
            [
                'slug' => 'ai-development',
                'title' => 'AI Development',
                'description' => 'Practical AI assistants, document extraction workflows, and intelligent triage tools grounded in your business rules and company data.',
                'outcome' => 'Faster decisions with human-in-the-loop control',
                'icon' => 'sparkles',
            ],
            [
                'slug' => 'business-automation',
                'title' => 'Business Automation',
                'description' => 'End-to-end automation of repetitive office operations, customer follow-ups, approvals, and cross-team handoffs.',
                'outcome' => 'Hours of manual administrative work saved weekly',
                'icon' => 'workflow',
            ],
            [
                'slug' => 'custom-software-development',
                'title' => 'Custom Software Development',
                'description' => 'Tailored web applications, client portals, and internal management platforms built on Laravel when off-the-shelf tools fall short.',
                'outcome' => 'Full ownership of software built around your process',
                'icon' => 'code-2',
            ],
            [
                'slug' => 'api-integrations',
                'title' => 'API Integrations',
                'description' => 'Reliable middleware connecting your CRM, accounting software, e-commerce store, and communication channels into one unified system.',
                'outcome' => 'One accurate source of truth across all applications',
                'icon' => 'network',
            ],
            [
                'slug' => 'technology-consulting',
                'title' => 'Technology Consulting',
                'description' => 'Vendor-independent architectural audits to help you select the right combination of custom code, AI models, and automation tools.',
                'outcome' => 'Clear technical roadmap without vendor lock-in',
                'icon' => 'layers',
            ],
        ];
    }

    /**
     * Preserved 10 Detailed Service Subcategories for future dedicated service pages & Phase 4 DB seeding.
     */
    public function getDetailedServiceSubcategories(): array
    {
        return [
            ['id' => 'SRV-01', 'title' => 'AI Agents and Intelligent Assistants', 'status' => 'Development Preview'],
            ['id' => 'SRV-02', 'title' => 'Business Process Automation', 'status' => 'Development Preview'],
            ['id' => 'SRV-03', 'title' => 'Workflow Automation', 'status' => 'Development Preview'],
            ['id' => 'SRV-04', 'title' => 'Robotic Process Automation', 'status' => 'Development Preview'],
            ['id' => 'SRV-05', 'title' => 'Marketing and Sales Automation', 'status' => 'Development Preview'],
            ['id' => 'SRV-06', 'title' => 'WhatsApp and Communication Automation', 'status' => 'Development Preview'],
            ['id' => 'SRV-07', 'title' => 'Document and Data Automation', 'status' => 'Development Preview'],
            ['id' => 'SRV-08', 'title' => 'API and Software Integrations', 'status' => 'Development Preview'],
            ['id' => 'SRV-09', 'title' => 'Custom Software Development', 'status' => 'Core Capability'],
            ['id' => 'SRV-10', 'title' => 'Cloud and IT Automation', 'status' => 'Development Preview'],
        ];
    }

    /**
     * Why FlowIQ Principles.
     */
    public function getWhyFlowiqPrinciples(): array
    {
        return [
            [
                'title' => 'Intelligent, Purpose-Built Technology',
                'description' => 'We apply AI and automation where they create real operational value—combining smart reasoning with deterministic business rules and human review checkpoints.',
                'icon' => 'sparkles',
            ],
            [
                'title' => 'True Technology Independence',
                'description' => 'We are not locked into any single vendor or platform. Whether your challenge calls for a FlowIQ product, custom Laravel software, or tools like n8n, Make, or Zapier, we choose what fits best.',
                'icon' => 'layers',
            ],
            [
                'title' => 'Tailored Around Your Operations',
                'description' => 'Every business runs differently. We adapt our product architectures and custom integrations to match your existing workflows rather than forcing rigid templates.',
                'icon' => 'sliders',
            ],
            [
                'title' => 'Security-Conscious & Scalable by Design',
                'description' => 'From server-isolated credentials and encrypted connections to modular databases and audited software licensing, we engineer systems built for long-term trust and growth.',
                'icon' => 'shield-check',
            ],
        ];
    }

    public function getSecurityAndTrust(): array
    {
        return [
            [
                'title' => 'Data Privacy & Protection',
                'status' => 'Implemented Control',
                'description' => 'Self-hosted typography, HTTPS encryption, and zero unauthorized data collection.',
            ],
            [
                'title' => 'Server-Side Secret Isolation',
                'status' => 'Implemented Control',
                'description' => 'API keys and integration credentials never appear in browser code.',
            ],
            [
                'title' => 'Audited Software Licensing',
                'status' => 'Verified Inventory',
                'description' => 'Full compliance with open-source and fair-code licenses, including n8n commercial terms.',
            ],
            [
                'title' => 'Client Confidentiality',
                'status' => 'Operational Standard',
                'description' => 'Isolated environments where clients retain full ownership of their systems and data.',
            ],
        ];
    }

    public function getAboutFlowiq(): array
    {
        return [
            'headline' => 'Building the next generation of intelligent business products.',
            'lead' => 'FlowIQ Technologies is an AI, business automation, and custom software company developing intelligent products and tailored digital systems for Indian and international businesses.',
            'name_meaning' => [
                'flow' => 'Flow represents seamless workflows, connected applications, and continuous progress without manual friction.',
                'iq' => 'IQ represents practical intelligence, contextual reasoning, and disciplined engineering problem-solving.',
            ],
        ];
    }

    public function getFaqs(): array
    {
        return [
            [
                'id' => 'faq-products-status',
                'question' => 'Are FlowIQ products available for immediate purchase or custom deployment?',
                'answer' => 'Our product portfolio—including WhatsApp Automation, AI Voice Agents, AI Chatbots, CRM Automation, Document AI, and Email Automation—is currently in active development and concept preview. We work directly with early-adopter businesses to tailor and deploy custom implementations around their workflows.',
            ],
            [
                'id' => 'faq-technology-independence',
                'question' => 'Is FlowIQ tied to a single automation platform?',
                'answer' => 'No. FlowIQ is strictly technology-independent. Depending on your needs and licensing requirements, we engineer solutions using Laravel, PHP, Python, MySQL, direct APIs, OpenAI, Google Gemini, or workflow platforms such as n8n, Make, and Zapier.',
            ],
            [
                'id' => 'faq-custom-vs-product',
                'question' => 'Can you customize a product concept for our existing software stack?',
                'answer' => 'Yes. Every product in our catalogue is designed with modular connectors so it can integrate with your existing CRM, ERP, accounting tools, or custom databases.',
            ],
        ];
    }

    public function getConsultationOptions(): array
    {
        return [
            'interests' => [
                'WhatsApp Automation (Product Preview)',
                'AI Voice Agents (Product Preview)',
                'AI Chatbots and Assistants (Product Preview)',
                'CRM Automation (Product Preview)',
                'Document AI (Product Preview)',
                'Email Automation (Product Preview)',
                'Appointment / E-commerce / BI Automation',
                'Custom Software Development & API Integrations',
                'General Technology Consultation',
            ],
            'industries' => [
                'Real Estate',
                'Healthcare',
                'E-commerce & Retail',
                'Education',
                'Hospitality',
                'Professional Services',
                'Small and Medium Business (SMB)',
                'Enterprise / Other',
            ],
        ];
    }

    public function getFooterData(): array
    {
        return [
            'legal_links' => [
                ['label' => 'Privacy Policy', 'href' => '/#why-flowiq'],
                ['label' => 'Terms of Service', 'href' => '/#why-flowiq'],
                ['label' => 'Cookie Policy', 'href' => '/#why-flowiq'],
                ['label' => 'Software Licensing', 'href' => '/#why-flowiq'],
                ['label' => 'Security & Data Privacy', 'href' => '/#why-flowiq'],
            ],
        ];
    }
}
