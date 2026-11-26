<?php

namespace App\Services\Content;

class LandingPageContentService
{
    /**
     * Returns structured, database-ready landing page content.
     * Combines simplified business-facing homepage structures with preserved detailed
     * architectural data for future dedicated pages and Phase 4 MySQL seeders.
     */
    public function getLandingPageData(): array
    {
        return [
            'seo' => $this->getSeoMetadata(),
            'navigation' => $this->getNavigation(),
            'primaryServices' => $this->getPrimaryServiceCategories(),
            'proposedServices' => $this->getDetailedServiceSubcategories(),
            'solutionPillars' => $this->getSolutionPillars(),
            'ecosystem' => $this->getTechnologyEcosystem(),
            'automationLab' => $this->getAutomationLabConfig(),
            'industries' => $this->getIndustries(),
            'demonstrations' => $this->getDemonstrations(),
            'whyFlowiq' => $this->getWhyFlowiqPrinciples(),
            'securityTrust' => $this->getSecurityAndTrust(),
            'publicProcessSteps' => $this->getPublicProcessSteps(),
            'processSteps' => $this->getProcessTimeline(),
            'aboutFlowiq' => $this->getAboutFlowiq(),
            'faqs' => $this->getFaqs(),
            'consultation' => $this->getConsultationOptions(),
            'footer' => $this->getFooterData(),
        ];
    }

    public function getSeoMetadata(): array
    {
        return [
            'title' => 'FlowIQ Technologies — Intelligence in Motion | AI, Automation & Custom Software',
            'description' => 'We build intelligent automation, AI solutions and custom technology that simplify operations and help businesses grow.',
            'canonical' => config('app.url', 'https://flowiq.test'),
            'og_type' => 'website',
            'site_name' => 'FlowIQ Technologies',
        ];
    }

    /**
     * Simplified 5-item primary navigation structure.
     */
    public function getNavigation(): array
    {
        return [
            ['label' => 'Home', 'href' => '#hero-top', 'type' => 'link'],
            ['label' => 'Services', 'href' => '#services', 'type' => 'dropdown-services'],
            ['label' => 'Solutions', 'href' => '#solutions', 'type' => 'dropdown-solutions'],
            ['label' => 'About', 'href' => '#about', 'type' => 'link'],
            ['label' => 'Contact', 'href' => '#consultation', 'type' => 'link'],
        ];
    }

    public function getSolutionPillars(): array
    {
        return [
            [
                'title' => 'Interactive Workflow Demo',
                'summary' => 'See how a customer enquiry flows automatically from intake to business result.',
                'icon' => 'play',
                'href' => '#automation-lab',
            ],
            [
                'title' => 'Business & Industry Solutions',
                'summary' => 'Practical automation blueprints for operations, finance, support, and sales.',
                'icon' => 'layers',
                'href' => '#solutions',
            ],
            [
                'title' => 'Why FlowIQ & Our Process',
                'summary' => 'Technology-independent engineering, security-first design, and a 4-step delivery model.',
                'icon' => 'shield-check',
                'href' => '#why-flowiq',
            ],
        ];
    }

    /**
     * Compact Technology Ecosystem Showcase (Preserves domain structure for Phase 4).
     */
    public function getTechnologyEcosystem(): array
    {
        return [
            'showcase' => [
                ['name' => 'Laravel', 'category' => 'Custom Software & APIs', 'status' => 'Core Stack'],
                ['name' => 'PHP', 'category' => 'Backend Engineering', 'status' => 'Core Stack'],
                ['name' => 'Python', 'category' => 'AI & Data Processing', 'status' => 'Proposed Capability'],
                ['name' => 'OpenAI', 'category' => 'AI Reasoning & Assistants', 'status' => 'Proposed Integration'],
                ['name' => 'Google Gemini', 'category' => 'Multimodal AI Workflows', 'status' => 'Proposed Integration'],
                ['name' => 'n8n', 'category' => 'Workflow Orchestration', 'status' => 'Proposed Capability'],
                ['name' => 'Make', 'category' => 'Cloud Process Automation', 'status' => 'Proposed Capability'],
                ['name' => 'Zapier', 'category' => 'App Connectivity', 'status' => 'Proposed Capability'],
                ['name' => 'MySQL', 'category' => 'Relational Data Architecture', 'status' => 'Core Architecture'],
                ['name' => 'Docker', 'category' => 'Cloud & Container Infrastructure', 'status' => 'Proposed Capability'],
                ['name' => 'Playwright', 'category' => 'Browser & Process Automation', 'status' => 'Proposed Capability'],
            ],
            'domains' => [
                [
                    'key' => 'backend',
                    'name' => 'Backend Development',
                    'status_label' => 'Verified Active Stack',
                    'is_verified' => true,
                    'technologies' => ['Laravel 12', 'PHP 8.2+', 'Python'],
                ],
                [
                    'key' => 'ai',
                    'name' => 'Artificial Intelligence',
                    'status_label' => 'Proposed Capabilities',
                    'is_verified' => false,
                    'technologies' => ['OpenAI API', 'Google Gemini'],
                ],
                [
                    'key' => 'workflow',
                    'name' => 'Workflow & Process Automation',
                    'status_label' => 'Proposed Capabilities',
                    'is_verified' => false,
                    'technologies' => ['n8n', 'Make', 'Zapier', 'Playwright'],
                ],
                [
                    'key' => 'infrastructure',
                    'name' => 'Database & Cloud Infrastructure',
                    'status_label' => 'Core Architecture',
                    'is_verified' => true,
                    'technologies' => ['MySQL', 'Docker'],
                ],
            ],
        ];
    }

    /**
     * Six Primary Business-Focused Service Categories for the Homepage.
     */
    public function getPrimaryServiceCategories(): array
    {
        return [
            [
                'slug' => 'ai-solutions-and-agents',
                'title' => 'AI Solutions and Agents',
                'description' => 'Practical AI assistants and intelligent workflows that classify requests, summarize documents, and help your team respond faster.',
                'icon' => 'sparkles',
                'benefits' => [
                    'Faster response times on customer and internal requests',
                    'Instant answers from your company documents and policies',
                    'Built-in review controls so your team stays in charge',
                ],
                'subcategories' => ['AI Agents and Intelligent Assistants'],
                'status' => 'Proposed Service',
            ],
            [
                'slug' => 'business-and-workflow-automation',
                'title' => 'Business and Workflow Automation',
                'description' => 'Streamline repetitive daily tasks across operations, approvals, and legacy portals so your staff can focus on high-value work.',
                'icon' => 'workflow',
                'benefits' => [
                    'Eliminate manual copy-paste work between spreadsheets and tools',
                    'Automate routine approvals, handoffs, and browser tasks',
                    'Consistent execution with fewer human errors',
                ],
                'subcategories' => [
                    'Business Process Automation',
                    'Workflow Automation',
                    'Robotic Process Automation',
                ],
                'status' => 'Proposed Service',
            ],
            [
                'slug' => 'software-and-api-integrations',
                'title' => 'Software and API Integrations',
                'description' => 'Connect your CRM, ERP, accounting software, and internal databases so information updates automatically everywhere.',
                'icon' => 'network',
                'benefits' => [
                    'One accurate source of truth across all your business apps',
                    'Real-time synchronization when orders or records change',
                    'Secure, reliable connections engineered for your stack',
                ],
                'subcategories' => ['API and Software Integrations'],
                'status' => 'Proposed Service',
            ],
            [
                'slug' => 'custom-software-development',
                'title' => 'Custom Software Development',
                'description' => 'Tailored web applications, client portals, and internal management systems built with Laravel when off-the-shelf software falls short.',
                'icon' => 'code-2',
                'benefits' => [
                    'Software designed around the exact way your business runs',
                    'Clean, fast, and easy-to-use interfaces for staff and clients',
                    'Full ownership of your platform without per-seat SaaS bloat',
                ],
                'subcategories' => ['Custom Software Development'],
                'status' => 'Core Capability',
            ],
            [
                'slug' => 'sales-and-communication-automation',
                'title' => 'Sales and Communication Automation',
                'description' => 'Capture every lead, send timely WhatsApp and email updates, and keep your sales pipeline moving without manual chasing.',
                'icon' => 'message-square',
                'benefits' => [
                    'Instant lead capture and routing to the right team member',
                    'Automated appointment reminders and status updates',
                    'Consistent follow-ups that improve conversion rates',
                ],
                'subcategories' => [
                    'Marketing and Sales Automation',
                    'WhatsApp and Communication Automation',
                ],
                'status' => 'Proposed Service',
            ],
            [
                'slug' => 'data-and-cloud-solutions',
                'title' => 'Data and Cloud Solutions',
                'description' => 'Automate invoice and document processing, consolidate business reports, and keep your cloud applications running reliably.',
                'icon' => 'cloud',
                'benefits' => [
                    'Extract structured data from invoices, forms, and PDFs',
                    'Automated weekly and monthly management reporting',
                    'Dependable cloud deployment and system monitoring',
                ],
                'subcategories' => [
                    'Document and Data Automation',
                    'Cloud and IT Automation',
                ],
                'status' => 'Proposed Service',
            ],
        ];
    }

    /**
     * Preserved 10 Detailed Service Subcategories for future dedicated service pages & Phase 4 DB seeding.
     */
    public function getDetailedServiceSubcategories(): array
    {
        return [
            [
                'id' => 'SRV-01',
                'slug' => 'ai-agents-intelligent-assistants',
                'title' => 'AI Agents and Intelligent Assistants',
                'short_description' => 'Context-aware assistants and reasoning workflows tailored to enterprise knowledge.',
                'icon' => 'bot',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-02',
                'slug' => 'business-process-automation',
                'title' => 'Business Process Automation',
                'short_description' => 'End-to-end orchestration of multi-department operations to eliminate manual bottlenecks.',
                'icon' => 'workflow',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-03',
                'slug' => 'workflow-automation',
                'title' => 'Workflow Automation',
                'short_description' => 'Event-driven pipelines connecting triggers, approvals, and cross-application actions.',
                'icon' => 'git-branch',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-04',
                'slug' => 'robotic-process-automation',
                'title' => 'Robotic Process Automation',
                'short_description' => 'Deterministic task automation for legacy interfaces and high-volume rule-based routines.',
                'icon' => 'cpu',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-05',
                'slug' => 'marketing-sales-automation',
                'title' => 'Marketing and Sales Automation',
                'short_description' => 'Intelligent lead routing, CRM lifecycle synchronization, and pipeline enrichment.',
                'icon' => 'trending-up',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-06',
                'slug' => 'whatsapp-communication-automation',
                'title' => 'WhatsApp and Communication Automation',
                'short_description' => 'Omnichannel conversational routing, automated notifications, and customer response flows.',
                'icon' => 'message-square',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-07',
                'slug' => 'document-data-automation',
                'title' => 'Document and Data Automation',
                'short_description' => 'Structured data extraction, validation pipelines, and automated document generation.',
                'icon' => 'file-spreadsheet',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-08',
                'slug' => 'api-software-integrations',
                'title' => 'API and Software Integrations',
                'short_description' => 'Resilient REST, GraphQL, and webhook middleware unifying fragmented software ecosystems.',
                'icon' => 'network',
                'status' => 'Development Preview',
            ],
            [
                'id' => 'SRV-09',
                'slug' => 'custom-software-development',
                'title' => 'Custom Software Development',
                'short_description' => 'Full-stack web applications, internal portals, and proprietary SaaS platforms built on Laravel.',
                'icon' => 'code-2',
                'status' => 'Core Capability',
            ],
            [
                'id' => 'SRV-10',
                'slug' => 'cloud-it-automation',
                'title' => 'Cloud and IT Automation',
                'short_description' => 'Containerized deployments, infrastructure workflows, and automated system monitoring.',
                'icon' => 'cloud',
                'status' => 'Development Preview',
            ],
        ];
    }

    /**
     * Interactive Automation Demonstration:
     * Public-facing 4-step business flow + preserved 6-node technical simulation in Advanced View.
     */
    public function getAutomationLabConfig(): array
    {
        return [
            'disclaimer' => 'Interactive Simulation · Fictional Example Data Only',
            'business_steps' => [
                [
                    'step' => 1,
                    'title' => 'Customer Enquiry',
                    'subtitle' => 'Request Received',
                    'description' => 'A prospective client submits an inquiry on your website asking to automate invoice and dispatch tracking.',
                    'outcome' => 'Captured instantly without manual inbox checking',
                    'icon' => 'globe',
                    'mapped_nodes' => [1],
                ],
                [
                    'step' => 2,
                    'title' => 'Intelligent Processing',
                    'subtitle' => 'AI Triage & Verification',
                    'description' => 'The system identifies the needed service, extracts key company details, and verifies that contact information is complete.',
                    'outcome' => ' Categorized & verified in under a second',
                    'icon' => 'sparkles',
                    'mapped_nodes' => [2, 3],
                ],
                [
                    'step' => 3,
                    'title' => 'Automated Action',
                    'subtitle' => 'CRM Update & Team Alert',
                    'description' => 'A clean lead record is created in your CRM and the right specialist receives an organized summary automatically.',
                    'outcome' => 'Zero manual copy-pasting across tools',
                    'icon' => 'workflow',
                    'mapped_nodes' => [4, 5],
                ],
                [
                    'step' => 4,
                    'title' => 'Business Result',
                    'subtitle' => 'Fast Follow-up Scheduled',
                    'description' => 'The customer receives a tailored confirmation and your team begins the conversation with full context ready.',
                    'outcome' => 'Faster response & higher conversion confidence',
                    'icon' => 'check-circle-2',
                    'mapped_nodes' => [6],
                ],
            ],
            'nodes' => [
                [
                    'step' => 1,
                    'key' => 'customer_enquiry',
                    'title' => 'Customer Enquiry',
                    'subtitle' => 'Inbound Request Capture',
                    'icon' => 'globe',
                    'latency' => '45 ms',
                    'summary' => 'Captures a consultation request from the web form and assigns a unique reference ID.',
                    'input_payload' => [
                        'source' => 'flowiq.test/consultation-preview',
                        'company' => 'Aether Logistics Pvt. Ltd. (Fictional)',
                        'contact' => 'arjun.mehta@aether-example.invalid',
                        'requirement' => 'Automate dispatch manifest extraction and ERP sync.',
                    ],
                    'output_payload' => [
                        'event_id' => 'evt_sim_9042',
                        'status' => 'CAPTURED',
                    ],
                ],
                [
                    'step' => 2,
                    'key' => 'ai_processing',
                    'title' => 'AI Processing',
                    'subtitle' => 'Intent Classification',
                    'icon' => 'sparkles',
                    'latency' => '380 ms',
                    'summary' => 'Identifies the primary service domain and summarizes key requirements for the team.',
                    'input_payload' => [
                        'event_id' => 'evt_sim_9042',
                        'raw_text' => 'Automate dispatch manifest extraction and ERP sync.',
                    ],
                    'output_payload' => [
                        'primary_domain' => 'Data and Cloud Solutions',
                        'secondary_domain' => 'Software and API Integrations',
                        'confidence' => 0.96,
                    ],
                ],
                [
                    'step' => 3,
                    'key' => 'data_validation',
                    'title' => 'Data Validation',
                    'subtitle' => 'Completeness & Policy Check',
                    'icon' => 'shield-check',
                    'latency' => '28 ms',
                    'summary' => 'Verifies required business contact fields and consent before updating downstream systems.',
                    'input_payload' => [
                        'contact_email' => 'arjun.mehta@aether-example.invalid',
                        'privacy_consent' => true,
                    ],
                    'output_payload' => [
                        'validation_passed' => true,
                        'policy_gate' => 'APPROVED',
                    ],
                    'failure_output_payload' => [
                        'validation_passed' => false,
                        'error_code' => 'ERR_SCHEMA_CONSENT_MISSING',
                        'halted_reason' => 'Simulated failure: Incomplete fields halted safely before updating CRM.',
                    ],
                ],
                [
                    'step' => 4,
                    'key' => 'crm_update',
                    'title' => 'CRM Update',
                    'subtitle' => 'Record Synchronization',
                    'icon' => 'database',
                    'latency' => '115 ms',
                    'summary' => 'Creates or updates the company and inquiry record in the central database.',
                    'input_payload' => [
                        'organization' => 'Aether Logistics Pvt. Ltd. (Fictional)',
                        'tags' => ['data-automation', 'api-integration'],
                    ],
                    'output_payload' => [
                        'crm_record_id' => 'lead_sim_4410',
                        'sync_status' => 'COMMITTED',
                    ],
                ],
                [
                    'step' => 5,
                    'key' => 'notification',
                    'title' => 'Notification',
                    'subtitle' => 'Team Briefing Alert',
                    'icon' => 'message-square',
                    'latency' => '62 ms',
                    'summary' => 'Sends an organized summary to the assigned specialist.',
                    'input_payload' => [
                        'lead_ref' => 'lead_sim_4410',
                        'assigned_team' => 'Solutions Engineering',
                    ],
                    'output_payload' => [
                        'notification_id' => 'ntf_sim_7721',
                        'delivery_state' => 'DISPATCHED',
                    ],
                ],
                [
                    'step' => 6,
                    'key' => 'follow_up',
                    'title' => 'Follow-up',
                    'subtitle' => 'Customer Confirmation',
                    'icon' => 'calendar',
                    'latency' => '54 ms',
                    'summary' => 'Queues an instant acknowledgment and next-steps overview for the prospective client.',
                    'input_payload' => [
                        'recipient' => 'arjun.mehta@aether-example.invalid',
                    ],
                    'output_payload' => [
                        'workflow_state' => 'COMPLETED',
                        'total_pipeline_time' => '684 ms (Simulated)',
                    ],
                ],
            ],
        ];
    }

    /**
     * Industries supported (Combined into Business Solutions on the homepage).
     */
    public function getIndustries(): array
    {
        return [
            ['name' => 'Real Estate', 'icon' => 'layers', 'use_case' => 'Lead capture, site-visit scheduling, and listing sync'],
            ['name' => 'Healthcare', 'icon' => 'activity', 'use_case' => 'Appointment coordination, intake forms, and admin alerts'],
            ['name' => 'E-commerce', 'icon' => 'boxes', 'use_case' => 'Order routing, inventory sync, and customer notifications'],
            ['name' => 'Education', 'icon' => 'globe', 'use_case' => 'Admissions inquiries, student onboarding, and schedules'],
            ['name' => 'Retail', 'icon' => 'trending-up', 'use_case' => 'Multi-branch sales reporting and supplier invoice extraction'],
            ['name' => 'Hospitality', 'icon' => 'calendar', 'use_case' => 'Guest pre-arrival messages and service request routing'],
            ['name' => 'Professional Services', 'icon' => 'file-spreadsheet', 'use_case' => 'Client onboarding, document collection, and billing flows'],
            ['name' => 'Small and Medium Businesses', 'icon' => 'zap', 'use_case' => 'Connecting spreadsheets, email, CRM, and accounting'],
        ];
    }

    /**
     * Proposed Solution Blueprints (Clearly labeled as proposed demonstrations).
     */
    public function getDemonstrations(): array
    {
        return [
            [
                'code' => 'DEMO-01',
                'status_label' => 'Proposed Solution Blueprint',
                'title' => 'Intelligent Lead Management',
                'category' => 'Sales & CRM',
                'icon' => 'trending-up',
                'problem' => 'Website and email inquiries get delayed in shared inboxes before reaching the right salesperson.',
                'solution' => 'Automatically capture inquiries, organize requirements, update your CRM, and notify your team immediately.',
                'outcome' => 'Faster lead response without manual data entry.',
            ],
            [
                'code' => 'DEMO-02',
                'status_label' => 'Proposed Solution Blueprint',
                'title' => 'Automated Invoice Processing',
                'category' => 'Finance & Operations',
                'icon' => 'file-spreadsheet',
                'problem' => 'Staff spend hours typing vendor invoice numbers, totals, and dates into spreadsheets or accounting tools.',
                'solution' => 'Extract key fields from incoming PDFs automatically, check totals for discrepancies, and prepare draft records for approval.',
                'outcome' => 'Fewer data entry errors and faster month-end closing.',
            ],
            [
                'code' => 'DEMO-03',
                'status_label' => 'Proposed Solution Blueprint',
                'title' => 'AI Customer Support Assistant',
                'category' => 'Customer Experience',
                'icon' => 'bot',
                'problem' => 'Support teams answer the same routine questions repeatedly while urgent customer issues wait in line.',
                'solution' => 'Draft accurate answers from your approved help guides and route complex issues directly to a human specialist.',
                'outcome' => 'Quicker answers for customers and less repetitive workload.',
            ],
            [
                'code' => 'DEMO-04',
                'status_label' => 'Proposed Solution Blueprint',
                'title' => 'Business Reporting Automation',
                'category' => 'Management & Analytics',
                'icon' => 'activity',
                'problem' => 'Creating weekly performance reports requires downloading CSV files from multiple tools and fixing formulas by hand.',
                'solution' => 'Collect data automatically on a schedule and deliver clean, up-to-date summaries to decision-makers.',
                'outcome' => 'Clear operational visibility without manual spreadsheet work.',
            ],
        ];
    }

    /**
     * Why FlowIQ Principles (Concise business value + preserved 7 principles).
     */
    public function getWhyFlowiqPrinciples(): array
    {
        return [
            [
                'title' => 'Technology Independence',
                'description' => 'We are not tied to one automation tool. Whether your business needs custom Laravel software, direct API integrations, or workflow platforms like n8n, Make, or Zapier, we choose what fits you best.',
                'icon' => 'layers',
            ],
            [
                'title' => 'Customized Solutions',
                'description' => 'We design software and workflows around how your team actually works rather than forcing you into rigid templates.',
                'icon' => 'sliders',
            ],
            [
                'title' => 'Responsible AI',
                'description' => 'We combine AI capabilities with clear validation checks and human approval steps so your business stays in control.',
                'icon' => 'sparkles',
            ],
            [
                'title' => 'Security-Conscious Development',
                'description' => 'We protect credentials on the server, enforce encrypted connections, and build with strict access controls from day one.',
                'icon' => 'shield-check',
            ],
            [
                'title' => 'Scalable Architecture',
                'description' => 'Modular code and structured databases ensure your systems remain fast and maintainable as your business grows.',
                'icon' => 'server',
            ],
            [
                'title' => 'Transparent Communication & Reliable Support',
                'description' => 'Clear documentation, realistic project milestones, and dependable post-launch support to keep your systems running smoothly.',
                'icon' => 'refresh-cw',
            ],
        ];
    }

    /**
     * Security & Trust summary points integrated into Why FlowIQ.
     */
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
                'title' => 'Client Confidentiality & Governance',
                'status' => 'Operational Standard',
                'description' => 'Isolated environments where clients retain ownership of their systems and data.',
            ],
        ];
    }

    /**
     * Simplified 4-Step Public Process for the Homepage.
     */
    public function getPublicProcessSteps(): array
    {
        return [
            [
                'step' => '01',
                'title' => 'Discover',
                'description' => 'We review your current workflows, existing software tools, and biggest operational bottlenecks.',
                'icon' => 'terminal',
            ],
            [
                'step' => '02',
                'title' => 'Design',
                'description' => 'We map a clear, technology-independent blueprint selecting the right mix of automation, AI, or custom code.',
                'icon' => 'layers',
            ],
            [
                'step' => '03',
                'title' => 'Build',
                'description' => 'We develop, connect, and thoroughly test your solution in structured milestones with zero disruption to daily work.',
                'icon' => 'code-2',
            ],
            [
                'step' => '04',
                'title' => 'Optimize',
                'description' => 'We launch your system, train your team, and refine performance as your business continues to grow.',
                'icon' => 'trending-up',
            ],
        ];
    }

    /**
     * Preserved 7-Stage Internal Delivery Process for Phase 4 DB architecture & dedicated process page.
     */
    public function getProcessTimeline(): array
    {
        return [
            ['step' => '01', 'phase' => 'Discovery', 'title' => 'Operational Audit'],
            ['step' => '02', 'phase' => 'Strategy', 'title' => 'Stack Selection'],
            ['step' => '03', 'phase' => 'Design', 'title' => 'Architecture & UI Design'],
            ['step' => '04', 'phase' => 'Development', 'title' => 'Modular Engineering'],
            ['step' => '05', 'phase' => 'Testing', 'title' => 'Validation & Security QA'],
            ['step' => '06', 'phase' => 'Deployment', 'title' => 'Controlled Rollout'],
            ['step' => '07', 'phase' => 'Support', 'title' => 'Monitoring & Continuity'],
        ];
    }

    /**
     * Concise About FlowIQ Section.
     */
    public function getAboutFlowiq(): array
    {
        return [
            'headline' => 'Technology That Moves With Your Business.',
            'lead' => 'FlowIQ Technologies helps Indian and international businesses reduce repetitive manual work, connect everyday applications, and scale through intelligent automation and custom software.',
            'name_meaning' => [
                'flow' => 'Flow stands for seamless workflows, connected systems, and continuous progress across your operations.',
                'iq' => 'IQ stands for practical intelligence, thoughtful reasoning, and smart engineering problem-solving.',
            ],
            'mission' => 'To replace disconnected manual processes with dependable, easy-to-use digital systems tailored to how real businesses operate.',
            'vision' => 'To be a trusted long-term technology partner delivering automation consulting, custom software development, applied AI solutions, and proprietary SaaS products.',
        ];
    }

    /**
     * Clean, Concise Frequently Asked Questions.
     */
    public function getFaqs(): array
    {
        return [
            [
                'id' => 'faq-what-is-automation',
                'question' => 'What is business automation and how can it help my company?',
                'answer' => 'Business automation connects your software apps and uses smart rules or AI to handle repetitive tasks—like data entry, lead routing, invoice processing, and status updates—so your team saves time and avoids manual errors.',
            ],
            [
                'id' => 'faq-services-provided',
                'question' => 'What services does FlowIQ provide?',
                'answer' => 'We design and build AI solutions and assistants, business and workflow automation, software and API integrations, custom web applications (built on Laravel), sales and communication automation, and data and cloud solutions.',
            ],
            [
                'id' => 'faq-technologies-used',
                'question' => 'Which technologies does FlowIQ use?',
                'answer' => 'FlowIQ is technology-independent. Depending on your needs, we build with Laravel, PHP, Python, MySQL, and direct APIs, or configure workflow platforms like n8n, Make, Zapier, and modern AI models such as OpenAI and Google Gemini.',
            ],
            [
                'id' => 'faq-automation-cost',
                'question' => 'How much does a custom solution cost?',
                'answer' => 'Every project is scoped to the systems you use and the complexity of your workflows. After a short discovery conversation, we provide a clear proposal outlining the recommended approach and investment before any work begins.',
            ],
            [
                'id' => 'faq-implementation-time',
                'question' => 'How long does implementation take?',
                'answer' => 'A focused workflow connecting two applications can be built much faster than a full custom web platform. We break every project into clear milestones during our Design phase so you always know what to expect.',
            ],
            [
                'id' => 'faq-customer-data',
                'question' => 'How is our business data protected?',
                'answer' => 'We follow strict security practices: encrypted connections, server-side credential protection, and least-privilege access. You maintain full ownership and control over your data and connected accounts.',
            ],
            [
                'id' => 'faq-ongoing-support',
                'question' => 'Do you provide documentation and ongoing support?',
                'answer' => 'Yes. Every delivery includes clear documentation and handover guidance, with optional ongoing support to keep your integrations and software running smoothly as your business grows.',
            ],
        ];
    }

    public function getConsultationOptions(): array
    {
        return [
            'services' => [
                'AI Solutions and Agents',
                'Business and Workflow Automation',
                'Software and API Integrations',
                'Custom Software Development',
                'Sales and Communication Automation',
                'Data and Cloud Solutions',
                'Not sure yet — need architectural guidance',
            ],
            'industries' => [
                'Real Estate',
                'Healthcare',
                'E-commerce',
                'Education',
                'Retail',
                'Hospitality',
                'Professional Services',
                'Small and Medium Business (SMB)',
                'Other Industry',
            ],
            'budget_ranges' => [
                'Exploring feasibility / need guidance',
                'Focused workflow automation project',
                'Multi-system integration',
                'Custom web application / platform',
            ],
        ];
    }

    public function getFooterData(): array
    {
        return [
            'legal_links' => [
                ['label' => 'Privacy Policy', 'href' => '#why-flowiq'],
                ['label' => 'Terms of Service', 'href' => '#why-flowiq'],
                ['label' => 'Cookie Policy', 'href' => '#why-flowiq'],
                ['label' => 'Software Licensing', 'href' => '#why-flowiq'],
                ['label' => 'Security & Data Privacy', 'href' => '#why-flowiq'],
            ],
        ];
    }
}
