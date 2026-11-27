<?php

namespace App\Services\Content;

class ProductContentService
{
    /**
     * Returns all 10 proposed products in FlowIQ's product portfolio.
     * None are marked "Available" until verified by the business owner.
     */
    public function getAllProducts(): array
    {
        return [
            [
                'number' => '01',
                'slug' => 'whatsapp-automation',
                'name' => 'WhatsApp Automation',
                'headline' => 'Turn conversations into opportunities.',
                'short_description' => 'Intelligent WhatsApp workflows that answer customer questions, capture qualified leads, confirm bookings, and sync conversations with your business systems.',
                'main_benefit' => 'Respond to customers instantly 24/7 while routing high-intent leads directly to your team.',
                'category' => 'Communication & Sales',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#10B981',
                'icon' => 'message-square',
                'image' => '/images/products/whatsapp-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ WhatsApp Automation showing a smartphone conversation mockup with automated lead capture, booking confirmation, and CRM sync.',
                'is_featured' => true,
                'preview_highlights' => [
                    'Automated replies & AI-assisted customer conversations',
                    'Structured lead capture, appointment booking & order status updates',
                    'Seamless CRM synchronization & one-click human agent handover',
                ],
                'target_integrations' => ['WhatsApp Business API', 'CRM Webhooks', 'Laravel Backend', 'Calendar APIs'],
            ],
            [
                'number' => '02',
                'slug' => 'ai-voice-agents',
                'name' => 'AI Voice Agents',
                'headline' => 'Intelligent voice receptionists that never miss a call.',
                'short_description' => 'Natural-sounding voice assistants designed to handle inbound customer calls, recognize caller intent, schedule appointments, and log call summaries.',
                'main_benefit' => 'Eliminate missed calls and hold times with structured voice triage and instant call summaries.',
                'category' => 'AI & Voice',
                'category_key' => 'ai-voice',
                'status' => 'Concept Preview',
                'status_tone' => 'indigo',
                'accent_color' => '#4F46E5',
                'icon' => 'activity',
                'image' => '/images/products/ai-voice-agents.svg',
                'image_alt' => 'Product concept illustration of FlowIQ AI Voice Agents showing an active call interface, real-time audio waveform, caller intent recognition, and automated booking confirmation.',
                'is_featured' => true,
                'preview_highlights' => [
                    'Real-time caller intent recognition & structured dialogue handling',
                    'Automated appointment scheduling & status lookups during calls',
                    'Instant post-call transcript, summary & escalation to human staff',
                ],
                'target_integrations' => ['Telephony SIP / Voice APIs', 'Speech-to-Text', 'OpenAI / Gemini', 'CRM Sync'],
            ],
            [
                'number' => '03',
                'slug' => 'ai-chatbots-and-assistants',
                'name' => 'AI Chatbots and Assistants',
                'headline' => 'Instant, accurate answers grounded in your business knowledge.',
                'short_description' => 'Custom AI assistants for your website and internal teams that answer questions using your approved documents, policies, and product catalogues.',
                'main_benefit' => 'Resolve routine customer and staff questions in seconds with policy-grounded accuracy.',
                'category' => 'AI & Voice',
                'category_key' => 'ai-voice',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#2563EB',
                'icon' => 'bot',
                'image' => '/images/products/ai-chatbots-and-assistants.svg',
                'image_alt' => 'Product concept illustration of FlowIQ AI Chatbots and Assistants showing a conversational assistant window with verified knowledge-base source citations and human handover.',
                'is_featured' => true,
                'preview_highlights' => [
                    'Grounded responses referencing your approved company documents',
                    'Built-in confidence guardrails to prevent unsupported answers',
                    'Smooth handover to live support specialists with full chat context',
                ],
                'target_integrations' => ['OpenAI API', 'Google Gemini', 'Knowledge Base Indexing', 'Support Desks'],
            ],
            [
                'number' => '04',
                'slug' => 'crm-automation',
                'name' => 'CRM Automation',
                'headline' => 'Keep your sales pipeline moving without manual data entry.',
                'short_description' => 'Automated lead capture, qualification, deal stage progression, and follow-up reminders that keep your sales team focused on closing deals.',
                'main_benefit' => 'Ensure every inbound inquiry is logged, scored, assigned, and followed up on time.',
                'category' => 'Communication & Sales',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#0284C7',
                'icon' => 'trending-up',
                'image' => '/images/products/crm-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ CRM Automation displaying a multi-stage sales pipeline board with automated lead scoring, owner assignment, and follow-up triggers.',
                'is_featured' => true,
                'preview_highlights' => [
                    'Multi-channel lead capture & automatic duplicate detection',
                    'Rule-based and AI-assisted lead qualification & territory routing',
                    'Automated deal stage tasks & stagnation alerts for sales reps',
                ],
                'target_integrations' => ['REST CRM APIs', 'Webhooks', 'Email & WhatsApp Triggers', 'MySQL'],
            ],
            [
                'number' => '05',
                'slug' => 'document-ai',
                'name' => 'Document AI',
                'headline' => 'Transform invoices, forms and PDFs into structured business data.',
                'short_description' => 'Intelligent document extraction and validation pipelines that read incoming PDFs, verify totals and fields, and prepare clean records for your systems.',
                'main_benefit' => 'Eliminate hours of manual typing and catch document discrepancies before they enter your database.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Concept Preview',
                'status_tone' => 'indigo',
                'accent_color' => '#D97706',
                'icon' => 'file-spreadsheet',
                'image' => '/images/products/document-ai.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Document AI showing a split-screen invoice scanner with highlighted line items converted into validated JSON and accounting records.',
                'is_featured' => true,
                'preview_highlights' => [
                    'Automated extraction of headers, line items, taxes & dates from PDFs',
                    'Deterministic math and schema validation gates for anomaly detection',
                    'Human-in-the-loop review queue before exporting to ERP or accounting',
                ],
                'target_integrations' => ['Python Extraction Pipelines', 'Multimodal AI', 'Laravel Queues', 'ERP / Accounting APIs'],
            ],
            [
                'number' => '06',
                'slug' => 'email-automation',
                'name' => 'Email Automation',
                'headline' => 'Smart inbox triage and timely follow-ups at scale.',
                'short_description' => 'Classify incoming business emails by intent, extract attachments, prepare context-aware draft replies, and trigger structured follow-up sequences.',
                'main_benefit' => 'Turn cluttered shared inboxes into organized, trackable action queues.',
                'category' => 'Communication & Sales',
                'category_key' => 'communication',
                'status' => 'Concept Preview',
                'status_tone' => 'indigo',
                'accent_color' => '#2563EB',
                'icon' => 'globe',
                'image' => '/images/products/email-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Email Automation showing an intelligent inbox interface with intent classification tags, AI draft generation, and follow-up tracking.',
                'is_featured' => true,
                'preview_highlights' => [
                    'Automatic intent classification (Enquiry, Support, Billing, Urgent)',
                    'Context-aware reply drafting for fast human review and dispatch',
                    'Scheduled follow-up sequences when prospects or vendors do not reply',
                ],
                'target_integrations' => ['IMAP / SMTP / Email APIs', 'AI Classification', 'CRM Webhooks'],
            ],
            [
                'number' => '07',
                'slug' => 'appointment-automation',
                'name' => 'Appointment Automation',
                'headline' => 'Effortless scheduling, confirmations and no-show reduction.',
                'short_description' => 'Connect your team calendars with automated booking links, instant confirmations, multi-channel reminders, and one-click rescheduling workflows.',
                'main_benefit' => 'Reduce missed appointments and eliminate back-and-forth scheduling messages.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Coming Soon',
                'status_tone' => 'slate',
                'accent_color' => '#0D9488',
                'icon' => 'calendar',
                'image' => '/images/products/appointment-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Appointment Automation showing a smart booking calendar with time-slot availability and automated reminder notifications.',
                'is_featured' => false,
                'preview_highlights' => [
                    'Real-time calendar availability sync & buffer-time enforcement',
                    'Automated confirmation & reminder flows via Email and WhatsApp',
                    'Self-service rescheduling & pre-meeting intake form collection',
                ],
                'target_integrations' => ['Calendar APIs', 'WhatsApp & Email Notifications', 'CRM Records'],
            ],
            [
                'number' => '08',
                'slug' => 'ecommerce-automation',
                'name' => 'E-commerce Automation',
                'headline' => 'Synchronize orders, inventory and customer updates seamlessly.',
                'short_description' => 'Connect online storefronts with warehouse inventory, accounting software, fulfillment alerts, and proactive customer order notifications.',
                'main_benefit' => 'Prevent overselling and keep customers informed from checkout to delivery.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Coming Soon',
                'status_tone' => 'slate',
                'accent_color' => '#7C3AED',
                'icon' => 'boxes',
                'image' => '/images/products/ecommerce-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ E-commerce Automation showing order capture, real-time inventory synchronization, and automated shipment status alerts.',
                'is_featured' => false,
                'preview_highlights' => [
                    'Real-time stock synchronization across storefronts and warehouses',
                    'Automated order confirmation, dispatch & delivery notifications',
                    'Low-stock supplier alerts and return-request triage workflows',
                ],
                'target_integrations' => ['Storefront Webhooks', 'Inventory Databases', 'Courier & Messaging APIs'],
            ],
            [
                'number' => '09',
                'slug' => 'business-intelligence-and-reporting',
                'name' => 'Business Intelligence and Reporting',
                'headline' => 'Automated executive dashboards without manual spreadsheet work.',
                'short_description' => 'Consolidate data from sales, finance, and operations on a schedule to generate clean KPI dashboards and automated management digests.',
                'main_benefit' => 'Replace hours of weekly CSV exports with accurate, ready-to-read performance insights.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Coming Soon',
                'status_tone' => 'slate',
                'accent_color' => '#2563EB',
                'icon' => 'layers',
                'image' => '/images/products/business-intelligence-and-reporting.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Business Intelligence and Reporting showing an executive KPI dashboard with multi-source data trends and scheduled summary reports.',
                'is_featured' => false,
                'preview_highlights' => [
                    'Scheduled data collection across CRM, accounting & operational DBs',
                    'Automated schema normalization, anomaly checks & KPI calculation',
                    'Scheduled daily or weekly executive summary reports',
                ],
                'target_integrations' => ['MySQL', 'REST Data Connectors', 'Laravel Scheduler', 'PDF / Email Digests'],
            ],
            [
                'number' => '10',
                'slug' => 'custom-workflow-automation',
                'name' => 'Custom Workflow Automation',
                'headline' => 'Tailored orchestration built around your unique business rules.',
                'short_description' => 'Bespoke multi-step automation pipelines combining custom Laravel services, API middleware, approval gates, and workflow engines.',
                'main_benefit' => 'Automate complex, cross-department processes that standard off-the-shelf tools cannot handle.',
                'category' => 'Communication & Sales',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#2563EB',
                'icon' => 'workflow',
                'image' => '/images/products/custom-workflow-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Custom Workflow Automation showing a multi-stage enterprise workflow connecting triggers, approval gates, and custom API integrations.',
                'is_featured' => false,
                'preview_highlights' => [
                    'Vendor-agnostic architecture combining custom code and workflow engines',
                    'Role-based approval checkpoints, audit logging & retry queues',
                    'Designed for high reliability, security & long-term maintainability',
                ],
                'target_integrations' => ['Laravel 12', 'n8n / Make / Zapier', 'Custom REST Webhooks', 'MySQL'],
            ],
        ];
    }

    /**
     * Returns the 6 featured products displayed on the homepage.
     */
    public function getFeaturedProducts(): array
    {
        return array_values(array_filter(
            $this->getAllProducts(),
            fn (array $product): bool => ! empty($product['is_featured'])
        ));
    }

    /**
     * Returns category filter definitions for the /products catalogue page.
     */
    public function getProductCategories(): array
    {
        $all = $this->getAllProducts();

        return [
            [
                'key' => 'all',
                'label' => 'All Products',
                'count' => count($all),
            ],
            [
                'key' => 'communication',
                'label' => 'Communication & Sales',
                'count' => count(array_filter($all, fn ($p) => $p['category_key'] === 'communication')),
            ],
            [
                'key' => 'ai-voice',
                'label' => 'AI & Voice',
                'count' => count(array_filter($all, fn ($p) => $p['category_key'] === 'ai-voice')),
            ],
            [
                'key' => 'data-operations',
                'label' => 'Data & Operations',
                'count' => count(array_filter($all, fn ($p) => $p['category_key'] === 'data-operations')),
            ],
        ];
    }
}
