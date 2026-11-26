<?php

namespace App\Services\Content;

class LandingPageContentService
{
    /**
     * Returns structured, database-ready landing page content for Sections 01 through 14.
     * In Phase 4, this service will query Eloquent models with fallback to these defaults.
     */
    public function getLandingPageData(): array
    {
        return [
            'seo' => $this->getSeoMetadata(),
            'navigation' => $this->getNavigation(),
            'solutionPillars' => $this->getSolutionPillars(),
            'ecosystem' => $this->getTechnologyEcosystem(),
            'proposedServices' => $this->getProposedServices(),
            'automationLab' => $this->getAutomationLabConfig(),
            'industries' => $this->getIndustries(),
            'whyFlowiq' => $this->getWhyFlowiqPrinciples(),
            'processSteps' => $this->getProcessTimeline(),
            'securityTrust' => $this->getSecurityAndTrust(),
            'aboutFlowiq' => $this->getAboutFlowiq(),
            'demonstrations' => $this->getDemonstrations(),
            'faqs' => $this->getFaqs(),
            'consultation' => $this->getConsultationOptions(),
            'footer' => $this->getFooterData(),
        ];
    }

    public function getSeoMetadata(): array
    {
        return [
            'title' => 'FlowIQ Technologies — Intelligence in Motion | AI, Automation & Custom Software',
            'description' => 'FlowIQ designs intelligent automation systems, AI-powered solutions and custom digital technologies that help businesses simplify operations, connect systems and scale efficiently.',
            'canonical' => config('app.url', 'https://flowiq.test'),
            'og_type' => 'website',
            'site_name' => 'FlowIQ Technologies',
        ];
    }

    public function getNavigation(): array
    {
        return [
            ['label' => 'Home', 'href' => '#hero-top', 'focus' => null, 'type' => 'link'],
            ['label' => 'Services', 'href' => '#services', 'focus' => 'services', 'type' => 'dropdown-services'],
            ['label' => 'Solutions', 'href' => '#automation-lab', 'focus' => 'solutions', 'type' => 'dropdown-solutions'],
            ['label' => 'Industries', 'href' => '#industries', 'focus' => 'industries', 'type' => 'link'],
            ['label' => 'About', 'href' => '#about', 'focus' => 'about', 'type' => 'link'],
            ['label' => 'Resources', 'href' => '#demonstrations', 'focus' => 'resources', 'type' => 'link'],
            ['label' => 'Contact', 'href' => '#consultation', 'focus' => 'consultation', 'type' => 'link'],
        ];
    }

    public function getSolutionPillars(): array
    {
        return [
            [
                'title' => 'Intelligent Operations Architecture',
                'summary' => 'Unify disparate software stacks into a single event-driven operational fabric.',
                'icon' => 'layers',
                'href' => '#ecosystem',
            ],
            [
                'title' => 'Vendor-Agnostic Workflow Engineering',
                'summary' => 'Select the right orchestration engine—custom code, APIs, or workflow platforms—without lock-in.',
                'icon' => 'sliders',
                'href' => '#services',
            ],
            [
                'title' => 'FlowIQ Automation Lab (Interactive Simulator)',
                'summary' => 'Test an end-to-end simulated enquiry pipeline from AI classification to CRM sync.',
                'icon' => 'sparkles',
                'href' => '#automation-lab',
            ],
            [
                'title' => 'Security-First Custom Platforms',
                'summary' => 'Bespoke Laravel applications engineered for performance, governance, and long-term scale.',
                'icon' => 'shield-check',
                'href' => '#security',
            ],
        ];
    }

    /**
     * Section 03 — Technology Ecosystem
     * Explicitly distinguishes verified active stack capabilities from proposed integration targets.
     */
    public function getTechnologyEcosystem(): array
    {
        return [
            'domains' => [
                [
                    'key' => 'backend',
                    'name' => 'Backend Development',
                    'description' => 'Server-side application engineering, modular APIs, and domain services.',
                    'icon' => 'code-2',
                    'status_label' => 'Verified Active Stack',
                    'is_verified' => true,
                    'technologies' => [
                        ['name' => 'Laravel 12', 'role' => 'Core Application Framework', 'status' => 'Verified Active'],
                        ['name' => 'PHP 8.2+', 'role' => 'Server-Side Runtime', 'status' => 'Verified Active'],
                        ['name' => 'Python', 'role' => 'Data & AI Microservices', 'status' => 'Proposed Capability'],
                    ],
                ],
                [
                    'key' => 'ai',
                    'name' => 'Artificial Intelligence',
                    'description' => 'Structured LLM reasoning, classification, extraction, and human-in-the-loop agents.',
                    'icon' => 'sparkles',
                    'status_label' => 'Proposed Integration Layer',
                    'is_verified' => false,
                    'technologies' => [
                        ['name' => 'OpenAI API', 'role' => 'Reasoning & Structured Outputs', 'status' => 'Proposed Integration'],
                        ['name' => 'Google Gemini', 'role' => 'Multimodal & Context Processing', 'status' => 'Proposed Integration'],
                    ],
                ],
                [
                    'key' => 'workflow',
                    'name' => 'Workflow Automation',
                    'description' => 'Event-driven orchestration across internal microservices and third-party business tools.',
                    'icon' => 'workflow',
                    'status_label' => 'Proposed Integration Layer',
                    'is_verified' => false,
                    'technologies' => [
                        ['name' => 'n8n', 'role' => 'Client-Hosted Workflow Orchestration', 'status' => 'Proposed Capability'],
                        ['name' => 'Make', 'role' => 'Cloud Scenario Automation', 'status' => 'Proposed Capability'],
                        ['name' => 'Zapier', 'role' => 'SaaS Trigger & Action Connectors', 'status' => 'Proposed Capability'],
                    ],
                ],
                [
                    'key' => 'api',
                    'name' => 'API Integrations',
                    'description' => 'Contract-first REST, webhook, and message queue bridges with idempotency and retries.',
                    'icon' => 'network',
                    'status_label' => 'Verified Active Stack',
                    'is_verified' => true,
                    'technologies' => [
                        ['name' => 'REST & Webhooks', 'role' => 'Signed Event Payloads', 'status' => 'Verified Active'],
                        ['name' => 'Axios / HTTP Client', 'role' => 'Service-to-Service Transport', 'status' => 'Verified Active'],
                    ],
                ],
                [
                    'key' => 'rpa',
                    'name' => 'Robotic Process Automation',
                    'description' => 'Headless browser automation and deterministic UI workflows for systems without APIs.',
                    'icon' => 'cpu',
                    'status_label' => 'Proposed Capability',
                    'is_verified' => false,
                    'technologies' => [
                        ['name' => 'Playwright', 'role' => 'Headless Browser & UI Automation', 'status' => 'Proposed Capability'],
                    ],
                ],
                [
                    'key' => 'database',
                    'name' => 'Database Technologies',
                    'description' => 'Relational data modeling, transactional integrity, and structured audit trails.',
                    'icon' => 'database',
                    'status_label' => 'Verified Architecture',
                    'is_verified' => true,
                    'technologies' => [
                        ['name' => 'MySQL', 'role' => 'Primary Relational Database (Phase 4 Target)', 'status' => 'Planned Target'],
                        ['name' => 'SQLite', 'role' => 'Local Development & Test Engine', 'status' => 'Verified Active'],
                    ],
                ],
                [
                    'key' => 'cloud',
                    'name' => 'Cloud Infrastructure',
                    'description' => 'Reproducible container environments, CI/CD pipelines, and observability.',
                    'icon' => 'cloud',
                    'status_label' => 'Proposed Infrastructure',
                    'is_verified' => false,
                    'technologies' => [
                        ['name' => 'Docker', 'role' => 'Containerized Runtime Packaging', 'status' => 'Proposed Capability'],
                        ['name' => 'Linux Cloud VPS', 'role' => 'Production Application Hosting', 'status' => 'Proposed Capability'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Section 04 — Our Services (10 Proposed Service Categories in Bento Layout)
     */
    public function getProposedServices(): array
    {
        return [
            [
                'id' => 'SRV-01',
                'slug' => 'ai-agents-intelligent-assistants',
                'title' => 'AI Agents and Intelligent Assistants',
                'short_description' => 'Context-aware assistants and reasoning pipelines that triage requests, draft responses, and assist internal teams.',
                'detailed_description' => 'Designed with strict validation guardrails and human-in-the-loop checkpoints so AI outputs remain accurate, auditable, and aligned with business policy.',
                'icon' => 'bot',
                'bento_span' => 'lg:col-span-7',
                'accent' => 'cyan',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Reduce first-response triage time on high-volume enquiries',
                    'Standardize knowledge retrieval across internal documentation',
                    'Keep final decision authority with human operators via approval gates',
                ],
                'use_cases' => [
                    'Customer enquiry classification & intent routing',
                    'Internal SOP and policy knowledge assistant',
                    'Automated summary generation for service tickets',
                ],
                'integrations' => ['OpenAI API', 'Google Gemini', 'Laravel Queues', 'Custom Webhooks'],
            ],
            [
                'id' => 'SRV-02',
                'slug' => 'business-process-automation',
                'title' => 'Business Process Automation',
                'short_description' => 'End-to-end orchestration of multi-department operations to replace manual handoffs and spreadsheet tracking.',
                'detailed_description' => 'Maps complex operational workflows into structured state machines with clear SLAs, role-based approvals, and exception alerts.',
                'icon' => 'workflow',
                'bento_span' => 'lg:col-span-5',
                'accent' => 'violet',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Eliminate repetitive copy-paste tasks between departments',
                    'Gain real-time visibility into operational bottlenecks',
                    'Enforce consistent validation rules at every process step',
                ],
                'use_cases' => [
                    'Client onboarding & document collection workflows',
                    'Multi-stage purchase and vendor approval pipelines',
                    'Cross-team task handoff and escalation tracking',
                ],
                'integrations' => ['Custom Laravel Workflows', 'n8n', 'REST APIs', 'MySQL'],
            ],
            [
                'id' => 'SRV-03',
                'slug' => 'workflow-automation',
                'title' => 'Workflow Automation',
                'short_description' => 'Event-driven pipelines connecting application triggers, data transformations, and cross-platform actions.',
                'detailed_description' => 'Connects your everyday SaaS tools and internal databases so events in one system automatically update downstream applications.',
                'icon' => 'git-branch',
                'bento_span' => 'lg:col-span-4',
                'accent' => 'cyan',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Instant synchronization when records change across tools',
                    'Automated error retries and dead-letter logging',
                    'Vendor-agnostic choice of code or visual workflow engines',
                ],
                'use_cases' => [
                    'Form submission to CRM and project board provisioning',
                    'Order status change triggers and team alerts',
                    'Scheduled data cleanup and synchronization jobs',
                ],
                'integrations' => ['n8n', 'Make', 'Zapier', 'Laravel Events'],
            ],
            [
                'id' => 'SRV-04',
                'slug' => 'robotic-process-automation',
                'title' => 'Robotic Process Automation',
                'short_description' => 'Deterministic browser and interface automation for legacy portals that lack modern API endpoints.',
                'detailed_description' => 'Bridges older web portals and administrative interfaces with modern applications through scripted, monitored headless browser routines.',
                'icon' => 'cpu',
                'bento_span' => 'lg:col-span-4',
                'accent' => 'violet',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Automate data entry into legacy web portals without APIs',
                    'Schedule recurring report downloads and data extraction',
                    'Reduce human fatigue on repetitive form submissions',
                ],
                'use_cases' => [
                    'Automated portal report extraction and archiving',
                    'Legacy system record verification routines',
                    'Scheduled compliance or status lookups',
                ],
                'integrations' => ['Playwright', 'Python', 'Scheduled Workers'],
            ],
            [
                'id' => 'SRV-05',
                'slug' => 'marketing-sales-automation',
                'title' => 'Marketing and Sales Automation',
                'short_description' => 'Intelligent lead capture, qualification, CRM synchronization, and structured follow-up sequences.',
                'detailed_description' => 'Ensures no incoming business inquiry goes unanswered by validating lead data, scoring intent, and alerting sales teams immediately.',
                'icon' => 'trending-up',
                'bento_span' => 'lg:col-span-4',
                'accent' => 'cyan',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Consistent lead qualification and deduplication',
                    'Immediate assignment to the right sales representative',
                    'Structured follow-up tracking across touchpoints',
                ],
                'use_cases' => [
                    'Inbound consultation enrichment and CRM deal creation',
                    'Automated prospect follow-up reminders',
                    'Campaign attribution and pipeline reporting',
                ],
                'integrations' => ['CRM Webhooks', 'Email APIs', 'n8n / Make'],
            ],
            [
                'id' => 'SRV-06',
                'slug' => 'whatsapp-communication-automation',
                'title' => 'WhatsApp and Communication Automation',
                'short_description' => 'Structured messaging workflows, appointment reminders, and omnichannel customer notifications.',
                'detailed_description' => 'Integrates official messaging APIs with your core business database to deliver timely transactional updates and interactive routing.',
                'icon' => 'message-square',
                'bento_span' => 'lg:col-span-6',
                'accent' => 'cyan',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Deliver instant transactional updates on channels customers read',
                    'Capture structured customer replies into your backend system',
                    'Seamlessly escalate complex conversations to human agents',
                ],
                'use_cases' => [
                    'Booking confirmation and schedule reminder flows',
                    'Order dispatch and delivery status notifications',
                    'Interactive FAQ and support ticket intake',
                ],
                'integrations' => ['WhatsApp Business API', 'Transactional Email', 'Webhook Routers'],
            ],
            [
                'id' => 'SRV-07',
                'slug' => 'document-data-automation',
                'title' => 'Document and Data Automation',
                'short_description' => 'Automated parsing, schema validation, and generation of invoices, contracts, and operational reports.',
                'detailed_description' => 'Transforms unstructured PDFs, forms, and spreadsheets into validated relational records while automating templated document output.',
                'icon' => 'file-spreadsheet',
                'bento_span' => 'lg:col-span-6',
                'accent' => 'violet',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Eliminate manual re-keying of invoice and form fields',
                    'Catch formatting and calculation discrepancies early',
                    'Generate branded PDFs and proposals from verified data',
                ],
                'use_cases' => [
                    'Inbound invoice extraction and anomaly flagging',
                    'Automated proposal and contract PDF assembly',
                    'Multi-source spreadsheet consolidation and validation',
                ],
                'integrations' => ['Python Data Pipelines', 'LLM Extraction', 'MySQL'],
            ],
            [
                'id' => 'SRV-08',
                'slug' => 'api-software-integrations',
                'title' => 'API and Software Integrations',
                'short_description' => 'Custom middleware and webhook bridges unifying ERPs, accounting tools, CRMs, and proprietary apps.',
                'detailed_description' => 'Engineered with authentication security, payload schema validation, rate-limit handling, and comprehensive execution logs.',
                'icon' => 'network',
                'bento_span' => 'lg:col-span-4',
                'accent' => 'violet',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Eliminate data silos between core software platforms',
                    'Protect downstream APIs with queuing and rate limiting',
                    'Maintain clear audit logs of every cross-system sync',
                ],
                'use_cases' => [
                    'Two-way CRM and accounting invoice synchronization',
                    'E-commerce inventory and fulfillment bridge',
                    'Custom webhook relay with HMAC signature verification',
                ],
                'integrations' => ['Laravel HTTP / Queues', 'REST / GraphQL', 'Webhook Bridges'],
            ],
            [
                'id' => 'SRV-09',
                'slug' => 'custom-software-development',
                'title' => 'Custom Software Development',
                'short_description' => 'Bespoke web applications, client portals, operational dashboards, and SaaS platforms built on Laravel.',
                'detailed_description' => 'When off-the-shelf tools do not fit your operations, we architect clean, maintainable full-stack applications tailored to your exact domain.',
                'icon' => 'code-2',
                'bento_span' => 'lg:col-span-4',
                'accent' => 'cyan',
                'status' => 'Verified Core Capability',
                'is_verified' => true,
                'benefits' => [
                    'Full ownership of business logic and data architecture',
                    'Built on Laravel and MySQL for long-term maintainability',
                    'Responsive, accessible UI tailored to your team and customers',
                ],
                'use_cases' => [
                    'Custom B2B client portals and service dashboards',
                    'Internal operations and resource management systems',
                    'Proprietary SaaS product engineering from MVP to scale',
                ],
                'integrations' => ['Laravel 12', 'PHP 8.2+', 'Tailwind CSS', 'MySQL'],
            ],
            [
                'id' => 'SRV-10',
                'slug' => 'cloud-it-automation',
                'title' => 'Cloud and IT Automation',
                'short_description' => 'Automated environment provisioning, deployment workflows, backup verification, and health checks.',
                'detailed_description' => 'Standardizes development and production environments so software updates deploy reliably with minimal manual intervention.',
                'icon' => 'cloud',
                'bento_span' => 'lg:col-span-4',
                'accent' => 'violet',
                'status' => 'Development Preview',
                'is_verified' => false,
                'benefits' => [
                    'Repeatable, documented deployment pipelines',
                    'Automated database backup and health monitoring alerts',
                    'Consistent environments across development and production',
                ],
                'use_cases' => [
                    'Zero-downtime Laravel deployment workflows',
                    'Automated queue worker and service health checks',
                    'Scheduled backup verification and alert routing',
                ],
                'integrations' => ['Docker', 'Git Workflows', 'Linux Server Automation'],
            ],
        ];
    }

    /**
     * Section 05 — FlowIQ Automation Lab (Interactive Frontend Simulation Config)
     */
    public function getAutomationLabConfig(): array
    {
        return [
            'disclaimer' => 'Interactive Frontend Simulation · Uses Fictional Example Data Only · No External APIs Connected',
            'scenarios' => [
                'success' => [
                    'label' => 'Standard Qualified Enquiry (Success Path)',
                    'description' => 'Simulates a valid B2B automation enquiry flowing cleanly through all 6 pipeline stages.',
                ],
                'failure' => [
                    'label' => 'Schema Validation Guardrail (Simulated Failure State)',
                    'description' => 'Simulates an incomplete payload halted safely at Stage 03 (Data Validation) before polluting the CRM.',
                ],
            ],
            'nodes' => [
                [
                    'step' => 1,
                    'key' => 'customer_enquiry',
                    'title' => 'Customer Enquiry',
                    'subtitle' => 'Inbound Webhook Capture',
                    'icon' => 'globe',
                    'latency' => '45 ms',
                    'summary' => 'Captures a structured consultation request from the web portal and assigns an idempotency key.',
                    'input_payload' => [
                        'source' => 'flowiq.test/consultation-preview',
                        'company' => 'Aether Logistics Pvt. Ltd. (Fictional)',
                        'contact' => 'arjun.mehta@aether-example.invalid',
                        'requirement' => 'Automate dispatch manifest extraction and ERP sync.',
                    ],
                    'output_payload' => [
                        'event_id' => 'evt_sim_9042',
                        'received_at' => '2026-11-26T10:30:00Z',
                        'idempotency_key' => 'idem_8f3a19c2',
                        'status' => 'CAPTURED',
                    ],
                ],
                [
                    'step' => 2,
                    'key' => 'ai_processing',
                    'title' => 'AI Processing',
                    'subtitle' => 'Intent & Category Classification',
                    'icon' => 'sparkles',
                    'latency' => '380 ms',
                    'summary' => 'Classifies service domain, extracts structured entities, and assigns an architectural complexity tier.',
                    'input_payload' => [
                        'event_id' => 'evt_sim_9042',
                        'raw_text' => 'Automate dispatch manifest extraction and ERP sync.',
                    ],
                    'output_payload' => [
                        'primary_domain' => 'Document & Data Automation',
                        'secondary_domain' => 'API & Software Integrations',
                        'intent_confidence' => 0.96,
                        'human_review_required' => false,
                    ],
                ],
                [
                    'step' => 3,
                    'key' => 'data_validation',
                    'title' => 'Data Validation',
                    'subtitle' => 'Schema & Policy Gate',
                    'icon' => 'shield-check',
                    'latency' => '28 ms',
                    'summary' => 'Verifies required business fields, email domain formatting, and explicit privacy consent before persistence.',
                    'input_payload' => [
                        'contact_email' => 'arjun.mehta@aether-example.invalid',
                        'privacy_consent' => true,
                        'schema_version' => 'v1.4',
                    ],
                    'output_payload' => [
                        'validation_passed' => true,
                        'sanitized_fields' => ['company', 'contact', 'requirement'],
                        'policy_gate' => 'APPROVED',
                    ],
                    'failure_output_payload' => [
                        'validation_passed' => false,
                        'error_code' => 'ERR_SCHEMA_CONSENT_MISSING',
                        'halted_reason' => 'Simulated failure: Required business domain or consent token missing. Downstream CRM write blocked.',
                        'action_taken' => 'QUARANTINED_FOR_REVIEW',
                    ],
                ],
                [
                    'step' => 4,
                    'key' => 'crm_update',
                    'title' => 'CRM Update',
                    'subtitle' => 'Relational Record Sync',
                    'icon' => 'database',
                    'latency' => '115 ms',
                    'summary' => 'Upserts the organization and inquiry record with tagged service associations in the central database.',
                    'input_payload' => [
                        'operation' => 'UPSERT_LEAD_RECORD',
                        'organization' => 'Aether Logistics Pvt. Ltd. (Fictional)',
                        'tags' => ['document-automation', 'api-integration'],
                    ],
                    'output_payload' => [
                        'crm_record_id' => 'lead_sim_4410',
                        'pipeline_stage' => 'Discovery Queue',
                        'sync_status' => 'COMMITTED',
                    ],
                ],
                [
                    'step' => 5,
                    'key' => 'notification',
                    'title' => 'Notification',
                    'subtitle' => 'Solutions Architect Alert',
                    'icon' => 'message-square',
                    'latency' => '62 ms',
                    'summary' => 'Dispatches a structured briefing card to the assigned solutions engineering channel.',
                    'input_payload' => [
                        'channel' => '#solutions-architecture-alerts',
                        'lead_ref' => 'lead_sim_4410',
                        'priority' => 'STANDARD_B2B',
                    ],
                    'output_payload' => [
                        'notification_id' => 'ntf_sim_7721',
                        'assigned_role' => 'Solutions Architect',
                        'delivery_state' => 'DISPATCHED',
                    ],
                ],
                [
                    'step' => 6,
                    'key' => 'follow_up',
                    'title' => 'Follow-up',
                    'subtitle' => 'Discovery Briefing Scheduled',
                    'icon' => 'calendar',
                    'latency' => '54 ms',
                    'summary' => 'Queues an acknowledgment with a discovery agenda tailored to the prospect’s technical requirements.',
                    'input_payload' => [
                        'recipient' => 'arjun.mehta@aether-example.invalid',
                        'template' => 'discovery_architecture_brief_v2',
                    ],
                    'output_payload' => [
                        'workflow_state' => 'COMPLETED',
                        'total_pipeline_time' => '684 ms (Simulated)',
                        'next_action' => 'Human Architect Review',
                    ],
                ],
            ],
        ];
    }

    /**
     * Section 06 — Industries (8 Target Sectors without unsupported compliance claims)
     */
    public function getIndustries(): array
    {
        return [
            [
                'name' => 'Real Estate',
                'slug' => 'real-estate',
                'icon' => 'layers',
                'summary' => 'Centralize property inquiries, automate site-visit scheduling, and keep listing portals synchronized.',
                'opportunities' => [
                    'Multi-channel property inquiry capture and agent routing',
                    'Automated site-visit confirmation and follow-up sequences',
                    'Document checklist tracking for lease and sale agreements',
                ],
            ],
            [
                'name' => 'Healthcare',
                'slug' => 'healthcare',
                'icon' => 'activity',
                'summary' => 'Streamline administrative appointment coordination, patient intake forms, and internal operational alerts.',
                'opportunities' => [
                    'Appointment booking confirmations and schedule reminders',
                    'Digital intake form pre-validation for administrative teams',
                    'Internal laboratory or department status notifications',
                ],
            ],
            [
                'name' => 'E-commerce',
                'slug' => 'e-commerce',
                'icon' => 'boxes',
                'summary' => 'Connect storefronts, inventory databases, fulfillment partners, and customer order notifications.',
                'opportunities' => [
                    'Real-time inventory sync across storefront and warehouse',
                    'Automated order status and return-request triage workflows',
                    'Supplier restock alerts and purchase order drafting',
                ],
            ],
            [
                'name' => 'Education',
                'slug' => 'education',
                'icon' => 'globe',
                'summary' => 'Simplify admissions inquiry handling, student onboarding workflows, and academic calendar communications.',
                'opportunities' => [
                    'Admissions inquiry routing and application document checklists',
                    'Automated batch enrollment and welcome communication flows',
                    'Attendance and administrative report consolidation',
                ],
            ],
            [
                'name' => 'Retail',
                'slug' => 'retail',
                'icon' => 'trending-up',
                'summary' => 'Unify point-of-sale data, supplier invoicing, and multi-branch sales reporting.',
                'opportunities' => [
                    'Automated daily branch sales aggregation and dashboards',
                    'Vendor invoice extraction and stock discrepancy alerts',
                    'Customer feedback and loyalty inquiry routing',
                ],
            ],
            [
                'name' => 'Hospitality',
                'slug' => 'hospitality',
                'icon' => 'calendar',
                'summary' => 'Coordinate guest pre-arrival communications, service requests, and internal housekeeping handoffs.',
                'opportunities' => [
                    'Pre-arrival check-in instructions and guest FAQ responses',
                    'Internal maintenance and room-readiness status workflows',
                    'Post-stay feedback collection and review routing',
                ],
            ],
            [
                'name' => 'Professional Services',
                'slug' => 'professional-services',
                'icon' => 'file-spreadsheet',
                'summary' => 'Automate client onboarding, engagement letter assembly, milestone reminders, and time-to-invoice flows.',
                'opportunities' => [
                    'Client intake questionnaire and document collection flows',
                    'Automated proposal and engagement document assembly',
                    'Project milestone alerts and recurring billing preparation',
                ],
            ],
            [
                'name' => 'Small and Medium Businesses',
                'slug' => 'small-medium-businesses',
                'icon' => 'zap',
                'summary' => 'Pragmatic, high-impact automations that free growing teams from repetitive manual administration.',
                'opportunities' => [
                    'Connect spreadsheets, email, and accounting into one flow',
                    'Automated lead capture and instant WhatsApp/email replies',
                    'Custom lightweight Laravel portals replacing scattered trackers',
                ],
            ],
        ];
    }

    /**
     * Section 07 — Why FlowIQ (7 Core Brand Principles, Zero Fabricated Metrics)
     */
    public function getWhyFlowiqPrinciples(): array
    {
        return [
            [
                'number' => '01',
                'title' => 'Technology Independence',
                'description' => 'We are not locked into a single automation platform. Whether your problem calls for custom Laravel code, Python services, direct APIs, or workflow tools like n8n, Make, or Zapier, we recommend the architecture that best fits your business.',
                'icon' => 'layers',
                'span' => 'lg:col-span-6',
                'tag' => 'Vendor-Agnostic Philosophy',
            ],
            [
                'number' => '02',
                'title' => 'Customized Solutions',
                'description' => 'Every business operates differently. We engineer workflows and software around your actual operational processes rather than forcing rigid, generic templates.',
                'icon' => 'sliders',
                'span' => 'lg:col-span-6',
                'tag' => 'Tailored Engineering',
            ],
            [
                'number' => '03',
                'title' => 'Responsible AI',
                'description' => 'We treat AI as a bounded reasoning component—paired with deterministic validation schemas, human-in-the-loop review gates, and clear fallback logic.',
                'icon' => 'sparkles',
                'span' => 'lg:col-span-4',
                'tag' => 'Controlled Intelligence',
            ],
            [
                'number' => '04',
                'title' => 'Security-Conscious Development',
                'description' => 'From environment-based secret management and CSRF/XSS protection to least-privilege API scopes, security is built into the foundation of every deliverable.',
                'icon' => 'shield-check',
                'span' => 'lg:col-span-4',
                'tag' => 'Defense in Depth',
            ],
            [
                'number' => '05',
                'title' => 'Scalable Architecture',
                'description' => 'Clean, modular codebases, relational data integrity, and asynchronous job queues ensure your systems grow smoothly alongside your transaction volume.',
                'icon' => 'server',
                'span' => 'lg:col-span-4',
                'tag' => 'Built for Growth',
            ],
            [
                'number' => '06',
                'title' => 'Transparent Communication',
                'description' => 'Clear technical documentation, honest feasibility assessments, and realistic milestones—with zero inflated claims or hidden platform dependencies.',
                'icon' => 'message-square',
                'span' => 'lg:col-span-6',
                'tag' => 'Engineering Clarity',
            ],
            [
                'number' => '07',
                'title' => 'Reliable Support',
                'description' => 'Structured post-deployment handover, system documentation, and ongoing maintenance options to keep your integrations resilient as third-party APIs evolve.',
                'icon' => 'refresh-cw',
                'span' => 'lg:col-span-6',
                'tag' => 'Long-Term Continuity',
            ],
        ];
    }

    /**
     * Section 08 — How We Work (7-Stage Delivery Timeline)
     */
    public function getProcessTimeline(): array
    {
        return [
            [
                'step' => '01',
                'phase' => 'Discovery',
                'title' => 'Operational Audit & Bottleneck Mapping',
                'description' => 'We analyze your current manual workflows, existing software stack, data formats, and operational pain points.',
                'deliverable' => 'Process Discovery Brief',
                'icon' => 'terminal',
            ],
            [
                'step' => '02',
                'phase' => 'Strategy',
                'title' => 'Technology-Independent Stack Selection',
                'description' => 'We evaluate whether custom code, direct API integration, or a workflow engine offers the cleanest, most licensing-compliant path.',
                'deliverable' => 'Architecture & Licensing Blueprint',
                'icon' => 'git-branch',
            ],
            [
                'step' => '03',
                'phase' => 'Design',
                'title' => 'Data Schema, UI & Failure-State Design',
                'description' => 'We define database schemas, API contracts, validation gates, fallback paths, and intuitive user interfaces.',
                'deliverable' => 'Technical Specification',
                'icon' => 'layers',
            ],
            [
                'step' => '04',
                'phase' => 'Development',
                'title' => 'Modular Engineering & Integration',
                'description' => 'We build the automation pipelines, middleware APIs, AI prompts, and custom Laravel modules in version-controlled increments.',
                'deliverable' => 'Versioned Codebase & Workflows',
                'icon' => 'code-2',
            ],
            [
                'step' => '05',
                'phase' => 'Testing',
                'title' => 'Validation, Edge-Case & Security QA',
                'description' => 'We test malformed payloads, API rate limits, timeout recovery, access controls, and responsive user interfaces.',
                'deliverable' => 'Verified QA Test Suite',
                'icon' => 'shield-check',
            ],
            [
                'step' => '06',
                'phase' => 'Deployment',
                'title' => 'Controlled Rollout & Cutover',
                'description' => 'We deploy to your production environment with environment secret isolation, logging, and team walkthroughs.',
                'deliverable' => 'Production Release & Runbook',
                'icon' => 'cloud',
            ],
            [
                'step' => '07',
                'phase' => 'Support',
                'title' => 'Monitoring, Iteration & Continuity',
                'description' => 'We provide ongoing support options to adapt workflows as your business scales and external APIs update.',
                'deliverable' => 'Ongoing Engineering Support',
                'icon' => 'refresh-cw',
            ],
        ];
    }

    /**
     * Section 09 — Security and Trust (Implemented Controls vs. Architectural Commitments)
     */
    public function getSecurityAndTrust(): array
    {
        return [
            [
                'title' => 'Data Privacy',
                'icon' => 'lock',
                'status_badge' => 'Implemented Control',
                'is_implemented' => true,
                'summary' => 'Strict data minimization and self-hosted assets.',
                'details' => 'Typography and core UI assets are self-hosted locally to avoid third-party tracking requests. The Milestone 2 consultation preview form intentionally does not transmit or persist personal data until backend consent and storage workflows are activated.',
            ],
            [
                'title' => 'Secure Integrations',
                'icon' => 'network',
                'status_badge' => 'Implemented Architecture',
                'is_implemented' => true,
                'summary' => 'Zero frontend API keys or exposed webhook secrets.',
                'details' => 'All application secrets and environment configurations reside strictly in server-side .env files excluded from version control. External webhook and API dispatches are architected exclusively as backend services.',
            ],
            [
                'title' => 'Access Control',
                'icon' => 'shield-check',
                'status_badge' => 'Implemented & Phase 6 Planned',
                'is_implemented' => true,
                'summary' => 'HTTPS enforcement, CSRF protection, and upcoming RBAC.',
                'details' => 'Served over HTTPS with Laravel CSRF token protection, HTTP-only secure session cookies, and Blade XSS auto-escaping active today. Role-based administrative access control (RBAC) is scheduled for Phase 6.',
            ],
            [
                'title' => 'Responsible AI',
                'icon' => 'sparkles',
                'status_badge' => 'Architectural Commitment',
                'is_implemented' => false,
                'summary' => 'Schema validation gates and human-in-the-loop review.',
                'details' => 'When integrating AI models into client workflows, we enforce structured output validation, prompt data minimization, and deterministic fallback paths so critical business operations never rely on unverified model outputs.',
            ],
            [
                'title' => 'Client Confidentiality',
                'icon' => 'file-spreadsheet',
                'status_badge' => 'Operational Standard',
                'is_implemented' => false,
                'summary' => 'Isolated environments and clear data ownership.',
                'details' => 'Client credentials, business logic, and proprietary workflows are scoped to isolated environments. Clients retain full ownership of their data and hosted accounts.',
            ],
            [
                'title' => 'Software Licensing',
                'icon' => 'check-circle-2',
                'status_badge' => 'Verified Inventory Active',
                'is_implemented' => true,
                'summary' => 'Audited third-party licenses and fair-code compliance.',
                'details' => 'We maintain a live dependency licensing inventory (MIT, ISC, OFL-1.1, GSAP Standard License) and strictly respect fair-code commercial boundaries such as the n8n Sustainable Use License.',
            ],
        ];
    }

    /**
     * Section 10 — About FlowIQ (No Fabricated Founders, Locations, or Registration Numbers)
     */
    public function getAboutFlowiq(): array
    {
        return [
            'headline' => 'Engineering Intelligence into Everyday Operations.',
            'lead' => 'FlowIQ Technologies is an AI, automation, and custom software company built to help Indian and international businesses eliminate repetitive manual work, connect fragmented software ecosystems, and scale with confidence.',
            'name_meaning' => [
                'flow' => 'Flow represents seamless workflows, connected systems, and continuous operational movement without friction.',
                'iq' => 'IQ represents structured intelligence, contextual reasoning, and disciplined engineering problem-solving.',
            ],
            'mission' => 'To design reliable, technology-independent automation systems and custom software that turn complex operational bottlenecks into clear, maintainable digital workflows.',
            'vision' => 'To grow into a trusted global technology partner delivering automation consulting, bespoke full-stack software, applied AI systems, and proprietary SaaS products.',
            'core_values' => [
                ['title' => 'Architectural Honesty', 'desc' => 'We recommend what works best for your system—not what locks you into a single tool.'],
                ['title' => 'Quality Over Shortcuts', 'desc' => 'Clean Laravel and modular code, documented APIs, and tested failure recovery.'],
                ['title' => 'Pragmatic Innovation', 'desc' => 'Applying AI and automation only where they deliver measurable operational clarity.'],
            ],
        ];
    }

    /**
     * Section 11 — Projects and Demonstrations (Clearly Labelled Proposed Demonstration Blueprints)
     */
    public function getDemonstrations(): array
    {
        return [
            [
                'code' => 'DEMO-01',
                'status_label' => 'Proposed Demonstration Concept',
                'title' => 'Intelligent Lead Management & Routing',
                'category' => 'Sales & CRM Automation',
                'icon' => 'trending-up',
                'problem' => 'Inbound enquiries arriving across web forms and email often sit in shared inboxes without structured qualification or timely assignment.',
                'architecture' => 'Webhook intake → AI intent & service classification → Schema validation gate → Relational CRM record creation → Instant architect notification.',
                'pipeline_steps' => ['Enquiry Capture', 'AI Triage', 'Validation Gate', 'CRM Sync', 'Team Alert'],
                'stack' => ['Laravel', 'REST Webhooks', 'LLM Classification', 'MySQL'],
            ],
            [
                'code' => 'DEMO-02',
                'status_label' => 'Proposed Demonstration Concept',
                'title' => 'Automated Invoice & Document Processing',
                'category' => 'Document & Data Automation',
                'icon' => 'file-spreadsheet',
                'problem' => 'Finance and operations teams spend hours manually keying line items from vendor PDF invoices into accounting spreadsheets and ERP tools.',
                'architecture' => 'Document upload queue → Structured field extraction → Mathematical total & tax cross-check → Exception quarantine or ERP draft creation.',
                'pipeline_steps' => ['PDF Intake', 'Field Extraction', 'Math Verification', 'Human Approval', 'Accounting Sync'],
                'stack' => ['Laravel Queues', 'Python / Extraction API', 'MySQL'],
            ],
            [
                'code' => 'DEMO-03',
                'status_label' => 'Proposed Demonstration Concept',
                'title' => 'AI Customer Support Triage Assistant',
                'category' => 'AI Agents & Communication',
                'icon' => 'bot',
                'problem' => 'Support teams repeatedly answer recurring status and policy questions while urgent technical escalations wait in the same queue.',
                'architecture' => 'Support ticket intake → Knowledge-base context lookup → Draft response assembly with confidence score → Agent approval or direct escalation.',
                'pipeline_steps' => ['Ticket Ingress', 'Context Retrieval', 'Draft Generation', 'Confidence Check', 'Agent Hand-off'],
                'stack' => ['Laravel', 'OpenAI / Gemini API', 'Webhook Router'],
            ],
            [
                'code' => 'DEMO-04',
                'status_label' => 'Proposed Demonstration Concept',
                'title' => 'Multi-Source Business Reporting Automation',
                'category' => 'Business Process & Data',
                'icon' => 'activity',
                'problem' => 'Weekly executive reporting requires exporting CSVs from multiple platforms, cleaning columns manually, and emailing static spreadsheets.',
                'architecture' => 'Scheduled collector jobs → Schema normalization → Relational aggregation → Automated dashboard refresh and summary dispatch.',
                'pipeline_steps' => ['Scheduled Fetch', 'Data Normalization', 'KPI Aggregation', 'Dashboard Update', 'Digest Dispatch'],
                'stack' => ['Laravel Scheduler', 'REST APIs', 'MySQL'],
            ],
        ];
    }

    /**
     * Section 12 — Frequently Asked Questions (No Fixed Pricing or Delivery Guarantees)
     */
    public function getFaqs(): array
    {
        return [
            [
                'id' => 'faq-what-is-automation',
                'category' => 'Fundamentals',
                'question' => 'What is business automation and how does FlowIQ approach it?',
                'answer' => 'Business automation uses software, APIs, workflow engines, and rule-based or AI-assisted logic to execute repetitive operational tasks automatically. FlowIQ approaches automation from a software architecture perspective—designing reliable data flows between your applications with validation checks, error handling, and audit visibility.',
            ],
            [
                'id' => 'faq-services-provided',
                'category' => 'Services',
                'question' => 'What services does FlowIQ Technologies provide?',
                'answer' => 'Our architecture supports end-to-end automation and software capabilities including custom Laravel software development, API and software integrations, business process and workflow automation, AI agents and assistants, document and data automation, communication workflows, RPA, and cloud/IT automation. Each engagement is scoped to your verified technical requirements.',
            ],
            [
                'id' => 'faq-technologies-used',
                'category' => 'Technology Selection',
                'question' => 'Which technologies does FlowIQ use—are you exclusively an n8n agency?',
                'answer' => 'No. FlowIQ is strictly technology-independent. While we can design workflows using platforms such as n8n (respecting its Sustainable Use License for client-hosted deployments), Make, or Zapier when appropriate, we are full-stack software engineers first—building custom solutions with Laravel, PHP, Python, MySQL, REST APIs, and modern AI models based on what best fits your architecture.',
            ],
            [
                'id' => 'faq-automation-cost',
                'category' => 'Pricing',
                'question' => 'How much does a custom automation or software solution cost?',
                'answer' => 'Because every organization has different systems, integration complexity, security requirements, and volume needs, we do not offer one-size-fits-all fixed pricing packages. Following an initial discovery consultation and technical audit, we provide a transparent, itemized proposal aligned with your specific scope.',
            ],
            [
                'id' => 'faq-implementation-time',
                'category' => 'Implementation',
                'question' => 'How long does implementation typically take?',
                'answer' => 'Implementation timelines depend on the number of external systems involved, API readiness, data cleanliness, and custom UI requirements. A focused two-system workflow integration takes significantly less time than a multi-module custom web application. We break projects into clear, testable milestones during the strategy phase rather than making generic timeline guarantees.',
            ],
            [
                'id' => 'faq-customer-data',
                'category' => 'Data Privacy & Security',
                'question' => 'How is our business and customer data handled?',
                'answer' => 'We follow security-conscious engineering practices including environment-isolated credentials, least-privilege API tokens, encrypted transport (HTTPS), and strict input validation. When third-party AI or automation tools are part of a proposed solution, we review data flow boundaries with you upfront so you remain in control of where your data resides.',
            ],
            [
                'id' => 'faq-ongoing-support',
                'category' => 'Support',
                'question' => 'Is documentation and ongoing support available after deployment?',
                'answer' => 'Yes. Every project includes technical handover documentation covering workflow architecture and environment configuration. We also offer structured post-deployment support and maintenance arrangements to keep your integrations running smoothly as your business evolves or external APIs change.',
            ],
        ];
    }

    /**
     * Section 13 — Consultation Form Preview Options
     */
    public function getConsultationOptions(): array
    {
        return [
            'industries' => [
                'Real Estate',
                'Healthcare',
                'E-commerce',
                'Education',
                'Retail',
                'Hospitality',
                'Professional Services',
                'Small and Medium Business (SMB)',
                'Technology / SaaS',
                'Other Industry',
            ],
            'services' => [
                'AI Agents & Intelligent Assistants',
                'Business Process Automation',
                'Workflow Automation',
                'Robotic Process Automation (RPA)',
                'Marketing & Sales Automation',
                'WhatsApp & Communication Automation',
                'Document & Data Automation',
                'API & Software Integrations',
                'Custom Software Development (Laravel)',
                'Cloud & IT Automation',
            ],
            'budget_ranges' => [
                'Exploring Feasibility / To Be Scoped',
                'Focused Workflow Pilot',
                'Multi-System Integration Project',
                'Custom Software / Platform Build',
            ],
        ];
    }

    /**
     * Section 14 — Footer Structure (Zero Broken Links, Zero Fake Contact/Social Details)
     */
    public function getFooterData(): array
    {
        return [
            'legal_links' => [
                ['label' => 'Privacy Policy', 'status' => 'Draft in Review', 'href' => '#security'],
                ['label' => 'Terms of Service', 'status' => 'Draft in Review', 'href' => '#security'],
                ['label' => 'Cookie Policy', 'status' => 'Draft in Review', 'href' => '#security'],
                ['label' => 'Software Licensing', 'status' => 'Verified Inventory', 'href' => '#security'],
                ['label' => 'Security & Data Privacy', 'status' => 'Active Controls', 'href' => '#security'],
            ],
        ];
    }
}
