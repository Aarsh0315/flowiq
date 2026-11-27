<?php

namespace App\Services\Content;

class CompanyContentService
{
    public function __construct(
        protected ProductContentService $productService,
        protected LandingPageContentService $landingService
    ) {}

    public function getServicesPageData(): array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        return [
            'seo' => [
                'title' => 'Services — Custom AI, Automation & Software Engineering | FlowIQ Technologies',
                'description' => 'Explore FlowIQ’s custom technology services: business process automation, AI development, custom Laravel software, API integrations, consulting, RPA, and data solutions.',
                'canonical' => $appUrl . '/services',
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'services' => [
                [
                    'slug' => 'business-process-automation',
                    'title' => 'Business Process Automation',
                    'status' => 'Tailored Engagement',
                    'verified' => false,
                    'icon' => 'workflow',
                    'summary' => 'Eliminate repetitive manual handoffs across sales, operations, finance, and customer onboarding with structured, auditable workflows.',
                    'applications' => [
                        'Cross-department approval chains with role-based checkpoints',
                        'Automated client & vendor onboarding sequences',
                        'Queue-backed task routing and SLA escalation alerts',
                    ],
                    'outcome' => 'Reduces administrative delays while preserving human oversight on exceptions.',
                ],
                [
                    'slug' => 'ai-development',
                    'title' => 'AI Development',
                    'status' => 'Proposed Capability',
                    'verified' => false,
                    'icon' => 'sparkles',
                    'summary' => 'Design practical, policy-grounded AI workflows—from document extraction and inbox triage to conversational knowledge assistants.',
                    'applications' => [
                        'Retrieval-grounded customer and internal knowledge assistants',
                        'Multimodal document extraction paired with deterministic validation',
                        'Intent classification and human-approved response drafting',
                    ],
                    'outcome' => 'Applies AI where it delivers clear operational value without unguarded guesswork.',
                ],
                [
                    'slug' => 'custom-software-development',
                    'title' => 'Custom Software Development',
                    'status' => 'Core Engineering Stack',
                    'verified' => true,
                    'icon' => 'code-2',
                    'summary' => 'Architect clean, maintainable web applications, business portals, and internal operational systems on modern Laravel and PHP.',
                    'applications' => [
                        'Custom client portals, partner hubs, and operational consoles',
                        'Bespoke business logic engines when off-the-shelf SaaS falls short',
                        'Clean relational database modeling and responsive web interfaces',
                    ],
                    'outcome' => 'Full alignment with how your business operates—without rigid template limits.',
                ],
                [
                    'slug' => 'api-integrations',
                    'title' => 'API Integrations',
                    'status' => 'Core Engineering Stack',
                    'verified' => true,
                    'icon' => 'network',
                    'summary' => 'Connect CRMs, accounting ledgers, storefronts, calendars, and databases through reliable REST APIs and webhook middleware.',
                    'applications' => [
                        'Bi-directional CRM, ERP, and billing data synchronization',
                        'Idempotent webhook ingestion with retry queues and error alerts',
                        'Legacy SQL database bridges to modern cloud applications',
                    ],
                    'outcome' => 'Eliminates duplicate data entry and keeps connected business systems consistent.',
                ],
                [
                    'slug' => 'technology-consulting',
                    'title' => 'Technology Consulting',
                    'status' => 'Advisory Engagement',
                    'verified' => false,
                    'icon' => 'layers',
                    'summary' => 'Vendor-independent architectural planning to help leadership choose the right mix of custom software, AI, and workflow platforms.',
                    'applications' => [
                        'Operational workflow audits and automation opportunity mapping',
                        'Build-vs-integrate evaluations including software licensing review',
                        'Security, data-ownership, and phased implementation roadmaps',
                    ],
                    'outcome' => 'Clear technical decisions grounded in maintainability and zero vendor lock-in.',
                ],
                [
                    'slug' => 'robotic-process-automation',
                    'title' => 'Robotic Process Automation',
                    'status' => 'Explored Capability',
                    'verified' => false,
                    'icon' => 'Cpu' === 'Cpu' ? 'cpu' : 'bot',
                    'summary' => 'Automate structured, rule-based interactions with legacy portals or web interfaces that do not yet expose modern APIs.',
                    'applications' => [
                        'Scheduled data collection and form handling on legacy portals',
                        'Automated browser verification and structured report downloads',
                        'Exception logging and human review checkpoints on UI changes',
                    ],
                    'outcome' => 'Bridges operational gaps in legacy systems until direct APIs become available.',
                ],
                [
                    'slug' => 'data-and-reporting-solutions',
                    'title' => 'Data and Reporting Solutions',
                    'status' => 'Proposed Capability',
                    'verified' => false,
                    'icon' => 'bar-chart-3',
                    'summary' => 'Consolidate scattered operational, commercial, and financial records into normalized data models and scheduled management digests.',
                    'applications' => [
                        'Automated multi-source data aggregation replacing weekly CSV work',
                        'Consistent KPI definitions and anomaly validation rules',
                        'Clean executive web views and scheduled summary briefings',
                    ],
                    'outcome' => 'Gives decision-makers timely operational clarity without manual spreadsheet assembly.',
                ],
            ],
            'engagement_steps' => [
                ['step' => '01', 'title' => 'Operational Discovery', 'description' => 'We map your current process bottlenecks, team touchpoints, and existing software stack before proposing any tool.'],
                ['step' => '02', 'title' => 'Vendor-Independent Architecture', 'description' => 'We design a clear blueprint—combining FlowIQ product concepts, custom Laravel code, or workflow integrations as appropriate.'],
                ['step' => '03', 'title' => 'Guardrailed Implementation', 'description' => 'Every system is engineered around validation checks, human-in-the-loop controls, and clean licensing compliance.'],
            ],
        ];
    }

    public function getTechnologiesPageData(): array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        return [
            'seo' => [
                'title' => 'Technologies — Vendor-Independent AI, Software & Automation Stack | FlowIQ Technologies',
                'description' => 'Explore FlowIQ’s technology-independent ecosystem across AI, Workflow Automation, Software Development, APIs, Databases, RPA, and Cloud infrastructure.',
                'canonical' => $appUrl . '/technologies',
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'categories' => [
                [
                    'title' => 'Software Development',
                    'icon' => 'code-2',
                    'summary' => 'Clean, maintainable backend and web application engineering for custom products, portals, and orchestration layers.',
                    'items' => [
                        ['name' => 'Laravel', 'status' => 'Currently Used · Verified', 'verified' => true, 'detail' => 'Primary web application framework, routing, queues, and service architecture.'],
                        ['name' => 'PHP', 'status' => 'Currently Used · Verified', 'verified' => true, 'detail' => 'Modern typed server-side execution powering FlowIQ’s core platform.'],
                        ['name' => 'Python', 'status' => 'Proposed / Explored', 'verified' => false, 'detail' => 'Explored for specialized data transformation, OCR, and AI processing workers.'],
                    ],
                ],
                [
                    'title' => 'API Integrations',
                    'icon' => 'network',
                    'summary' => 'Standards-based connectivity linking communication channels, CRMs, ERPs, and custom business databases.',
                    'items' => [
                        ['name' => 'REST APIs', 'status' => 'Currently Used · Verified', 'verified' => true, 'detail' => 'Structured JSON HTTP integrations with authentication, validation, and retries.'],
                        ['name' => 'Webhooks', 'status' => 'Currently Used · Verified', 'verified' => true, 'detail' => 'Event-driven real-time triggers connecting external platforms cleanly.'],
                    ],
                ],
                [
                    'title' => 'Databases',
                    'icon' => 'database',
                    'summary' => 'Structured relational data modeling designed for transactional integrity, auditability, and long-term clarity.',
                    'items' => [
                        ['name' => 'MySQL', 'status' => 'Verified Target Architecture', 'verified' => true, 'detail' => 'Relational schema design for operational state, audit trails, and reporting marts.'],
                    ],
                ],
                [
                    'title' => 'Artificial Intelligence',
                    'icon' => 'sparkles',
                    'summary' => 'Commercial foundation models applied selectively with retrieval grounding, deterministic checks, and human review.',
                    'items' => [
                        ['name' => 'OpenAI', 'status' => 'Proposed Integration', 'verified' => false, 'detail' => 'Explored for intent classification, structured drafting, and conversational assistants.'],
                        ['name' => 'Google Gemini', 'status' => 'Proposed Integration', 'verified' => false, 'detail' => 'Explored for long-context document understanding and multimodal workflows.'],
                    ],
                ],
                [
                    'title' => 'Workflow Automation',
                    'icon' => 'workflow',
                    'summary' => 'Flexible orchestration platforms evaluated alongside custom Laravel queues—selected around client hosting and licensing needs.',
                    'items' => [
                        ['name' => 'n8n', 'status' => 'Explored Platform', 'verified' => false, 'detail' => 'Evaluated for client-hosted internal workflows under Sustainable Use License rules.'],
                        ['name' => 'Make', 'status' => 'Explored Platform', 'verified' => false, 'detail' => 'Evaluated for cloud-hosted multi-app scenario routing where appropriate.'],
                        ['name' => 'Zapier', 'status' => 'Explored Platform', 'verified' => false, 'detail' => 'Evaluated for lightweight SaaS connector triggers in existing client stacks.'],
                    ],
                ],
                [
                    'title' => 'Robotic Process Automation',
                    'icon' => 'cpu',
                    'summary' => 'Deterministic browser automation for structured tasks and legacy systems lacking modern API endpoints.',
                    'items' => [
                        ['name' => 'Playwright', 'status' => 'Explored Capability', 'verified' => false, 'detail' => 'Evaluated for reliable headless browser verification and structured portal automation.'],
                    ],
                ],
                [
                    'title' => 'Cloud and DevOps',
                    'icon' => 'cloud',
                    'summary' => 'Reproducible, isolated environments focused on secret separation, stability, and straightforward maintenance.',
                    'items' => [
                        ['name' => 'Docker', 'status' => 'Explored Capability', 'verified' => false, 'detail' => 'Explored for containerized service isolation and consistent deployment environments.'],
                    ],
                ],
            ],
        ];
    }

    public function getAboutPageData(): array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        return [
            'seo' => [
                'title' => 'About FlowIQ — Vision, Mission & Engineering Philosophy | FlowIQ Technologies',
                'description' => 'Learn about FlowIQ Technologies: our vision, mission, product development philosophy, technology independence, and security-conscious engineering.',
                'canonical' => $appUrl . '/about',
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'pillars' => [
                [
                    'title' => 'Practical Intelligence Over Hype',
                    'icon' => 'sparkles',
                    'description' => 'We pair AI capabilities with deterministic business validation and human review checkpoints—so automation stays predictable, explainable, and safe for real business operations.',
                ],
                [
                    'title' => 'Product Vision + Custom Fit',
                    'icon' => 'layers',
                    'description' => 'We are developing a focused portfolio of 10 intelligent automation products while engineering custom solutions around the exact software and rules each business relies on.',
                ],
                [
                    'title' => 'True Technology Independence',
                    'icon' => 'sliders',
                    'description' => 'FlowIQ is never tied to a single automation vendor. We combine clean Laravel software, direct APIs, and workflow tools objectively around long-term maintainability and licensing clarity.',
                ],
                [
                    'title' => 'Security-Conscious by Default',
                    'icon' => 'shield-check',
                    'description' => 'From server-side credential isolation and self-hosted assets to transparent software licensing and privacy-first previews, trust is built into our architecture from day one.',
                ],
            ],
        ];
    }

    public function getContactPageData(): array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        return [
            'seo' => [
                'title' => 'Contact FlowIQ — Product & Custom Solution Enquiries | FlowIQ Technologies',
                'description' => 'Discuss FlowIQ product concepts, request a walkthrough, or explore custom AI, automation, and software development for your business.',
                'canonical' => $appUrl . '/contact',
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'enquiry_types' => [
                'Product Walkthrough & Early-Access Discussion',
                'Custom Business Process Automation',
                'AI Assistant or Document Extraction Project',
                'Custom Laravel Software & Portal Development',
                'API & CRM / ERP Integration Architecture',
                'Technology Consulting & Architecture Review',
            ],
            'products' => $this->productService->getAllProducts(),
        ];
    }

    public function getLegalPageData(string $slug): ?array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        $pages = [
            'privacy-policy' => [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy (Draft Preparation)',
                'seo_title' => 'Draft Privacy Policy | FlowIQ Technologies',
                'seo_description' => 'Draft pre-launch privacy policy structure for FlowIQ Technologies outlining current non-transmitting preview safeguards and planned data practices.',
                'summary' => 'This draft document outlines FlowIQ Technologies’ privacy-first design principles during the current website development phase and prepares the structure for formal legal review prior to commercial launch.',
                'sections' => [
                    [
                        'heading' => '1. Current Development Preview Status (Zero Form Transmission)',
                        'body' => 'During the current milestone of the FlowIQ website, all consultation, contact, and demo request forms operate strictly as local, non-transmitting user-interface previews. Form inputs intentionally omit submission field names and backend endpoints so zero personal information is transmitted, stored, or shared when interacting with preview forms.',
                    ],
                    [
                        'heading' => '2. Self-Hosted Assets & Zero Third-Party Trackers',
                        'body' => 'Typography (Space Grotesk and Inter), vector icons, and product illustrations are self-hosted directly within the application to avoid exposing visitor IP addresses to external font CDNs or third-party advertising trackers.',
                    ],
                    [
                        'heading' => '3. Planned Commercial Launch Disclosures (Pending Legal Review)',
                        'body' => 'Before enabling live enquiry submissions or commercial customer onboarding, this draft will be finalized with legal counsel to specify controller contact details, lawful processing bases, retention schedules, encrypted storage controls, and data-subject access/deletion rights under applicable Indian (DPDP Act) and international privacy regulations.',
                    ],
                ],
            ],
            'terms-of-use' => [
                'slug' => 'terms-of-use',
                'title' => 'Terms of Use (Draft Preparation)',
                'seo_title' => 'Draft Terms of Use | FlowIQ Technologies',
                'seo_description' => 'Draft pre-launch website terms of use structure for FlowIQ Technologies.',
                'summary' => 'This draft sets out the proposed terms governing public visitors’ use of the FlowIQ Technologies informational and product-preview website, subject to formal legal review before commercial release.',
                'sections' => [
                    [
                        'heading' => '1. Informational & Concept-Preview Purpose',
                        'body' => 'Content, interactive demonstrations, and interface illustrations on this website present FlowIQ’s technology capabilities and product concepts currently in development (`In Development`, `Concept Preview`, and `Coming Soon`). Interactive demos use fictional sample datasets and do not constitute binding commercial software warranties or live service commitments.',
                    ],
                    [
                        'heading' => '2. First-Party Intellectual Property',
                        'body' => 'Original FlowIQ branding, custom vector illustrations, Three.js visual compositions, and written copy are proprietary to FlowIQ Technologies, excluding open-source software components licensed under their respective terms.',
                    ],
                    [
                        'heading' => '3. Acceptable Use & Pre-Launch Scope',
                        'body' => 'Visitors may browse and interact with public simulations lawfully and may not attempt unauthorized security probing or automated scraping. Formal commercial service agreements, SLAs, and governing-law clauses will be finalized prior to commercial contracting.',
                    ],
                ],
            ],
            'cookie-policy' => [
                'slug' => 'cookie-policy',
                'title' => 'Cookie & Local Storage Policy (Draft Preparation)',
                'seo_title' => 'Draft Cookie Policy | FlowIQ Technologies',
                'seo_description' => 'Draft pre-launch cookie and browser storage notice for FlowIQ Technologies.',
                'summary' => 'This draft documents technical browser storage used by the FlowIQ website today and establishes our policy structure ahead of formal pre-launch legal review.',
                'sections' => [
                    [
                        'heading' => '1. Zero Advertising or Analytics Tracking Cookies',
                        'body' => 'The FlowIQ website does not load third-party advertising pixels, cross-site tracking cookies, or behavioral analytics scripts.',
                    ],
                    [
                        'heading' => '2. Strictly Necessary Technical Storage',
                        'body' => 'The website uses standard Laravel session/CSRF cookies solely for framework security hygiene and stores a single local browser preference key (`flowiq-theme`: `light` or `dark`) in `localStorage` when you toggle the visual theme.',
                    ],
                    [
                        'heading' => '3. Future Consent Controls',
                        'body' => 'If optional analytics or external scheduling widgets are ever introduced in a future phase, explicit opt-in consent controls and updated disclosures will be published prior to activation.',
                    ],
                ],
            ],
            'third-party-notices' => [
                'slug' => 'third-party-notices',
                'title' => 'Third-Party Technology & Licensing Notices',
                'seo_title' => 'Third-Party Technology & Font Notices | FlowIQ Technologies',
                'seo_description' => 'Open-source software licenses, SIL OFL-1.1 font attributions, and trademark independence disclosures for FlowIQ Technologies.',
                'summary' => 'FlowIQ Technologies maintains a transparent software and asset inventory. Below are our open-source attributions, self-hosted font licenses, fair-code boundaries, and trademark independence notices.',
                'sections' => [
                    [
                        'heading' => '1. Open-Source & Frontend Runtime Dependencies',
                        'body' => '• Laravel Framework — MIT License.\n• Three.js — MIT License.\n• Tailwind CSS — MIT License.\n• Lucide Icons — ISC License.\n• GSAP (GreenSock Animation Platform) — GSAP Standard "No Charge" Web License (commercial website usage permitted; not redistributed inside a competing visual builder).',
                    ],
                    [
                        'heading' => '2. Self-Hosted Typography (SIL Open Font License 1.1)',
                        'body' => 'Space Grotesk (Copyright 2020 The Space Grotesk Project Authors) and Inter (Copyright 2016 The Inter Project Authors) are self-hosted under the SIL Open Font License 1.1. The complete license text is publicly accessible at /fonts/OFL-LICENSES.txt.',
                    ],
                    [
                        'heading' => '3. External Platform Licensing & Trademark Independence',
                        'body' => 'FlowIQ Technologies is an independent technology company and is not affiliated with, endorsed by, or sponsored by Meta Platforms, Inc. (WhatsApp), OpenAI, Google, n8n GmbH, Make, Zapier, Docker, or Microsoft (Playwright). Where n8n is evaluated in client architectures, FlowIQ strictly respects the n8n Sustainable Use License (client self-hosted internal use vs. separate commercial licensing required for any embedded multi-tenant product).',
                    ],
                ],
            ],
        ];

        if (! isset($pages[$slug])) {
            return null;
        }

        $page = $pages[$slug];

        return [
            'seo' => [
                'title' => $page['seo_title'],
                'description' => $page['seo_description'],
                'canonical' => $appUrl . '/legal/' . $page['slug'],
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'legal' => $page,
            'allLegalPages' => array_map(
                fn (array $item) => ['slug' => $item['slug'], 'title' => $item['title']],
                array_values($pages)
            ),
        ];
    }

    public function getSitemapUrls(): array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        $urls = [
            $appUrl . '/',
            $appUrl . '/products',
            $appUrl . '/services',
            $appUrl . '/technologies',
            $appUrl . '/about',
            $appUrl . '/contact',
            $appUrl . '/book-demo',
        ];

        foreach ($this->productService->getAllProducts() as $product) {
            if (! empty($product['has_dedicated_page'])) {
                $urls[] = $appUrl . '/products/' . $product['slug'];
            }
        }

        foreach (['privacy-policy', 'terms-of-use', 'cookie-policy', 'third-party-notices'] as $legalSlug) {
            $urls[] = $appUrl . '/legal/' . $legalSlug;
        }

        return $urls;
    }
}
