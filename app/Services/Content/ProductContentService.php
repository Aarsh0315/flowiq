<?php

namespace App\Services\Content;

use App\Services\Content\Products\BatchD1CommunicationData;
use App\Services\Content\Products\BatchD2OperationsData;
use App\Services\Content\Products\BatchD3AdvancedData;

class ProductContentService
{
    /**
     * Returns all 10 proposed products in FlowIQ's product portfolio.
     * In Milestone C, `whatsapp-automation` has `has_dedicated_page => true`;
     * the remaining 9 products stay in their honest concept-preview states.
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
                'main_benefit' => 'Respond to customers instantly while routing high-intent leads and support cases directly to your team.',
                'category' => 'Communication & Sales',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'emerald',
                'accent_color' => '#10B981',
                'icon' => 'message-square',
                'image' => '/images/products/whatsapp-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ WhatsApp Automation showing a smartphone conversation mockup with simulated intent tag, booking confirmation, and CRM sync.',
                'is_featured' => true,
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Automated replies & AI-assisted customer conversations',
                    'Structured lead capture, appointment booking & order status updates',
                    'Seamless CRM synchronization & one-click human agent handover',
                ],
                'target_integrations' => ['Official WhatsApp Business Platform', 'CRM Platforms', 'Laravel', 'Calendar Systems'],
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
                'has_dedicated_page' => true,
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
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Grounded responses referencing your approved company documents',
                    'Built-in guardrails to prevent unsupported answers',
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
                'main_benefit' => 'Ensure every inbound inquiry is logged, qualified, assigned, and followed up on time.',
                'category' => 'Communication & Sales',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#0284C7',
                'icon' => 'trending-up',
                'image' => '/images/products/crm-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ CRM Automation displaying a multi-stage sales pipeline board with simulated qualification tier, owner assignment, and follow-up triggers.',
                'is_featured' => true,
                'has_dedicated_page' => true,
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
                'image_alt' => 'Product concept illustration of FlowIQ Document AI showing a split-screen invoice scanner with highlighted line items converted into validated records.',
                'is_featured' => true,
                'has_dedicated_page' => true,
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
                'has_dedicated_page' => true,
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
                'has_dedicated_page' => true,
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
                'has_dedicated_page' => true,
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
                'has_dedicated_page' => true,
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
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Vendor-agnostic architecture combining custom code and workflow engines',
                    'Role-based approval checkpoints, audit logging & retry queues',
                    'Designed for high reliability, security & long-term maintainability',
                ],
                'target_integrations' => ['Laravel 12', 'n8n / Make / Zapier', 'Custom REST Webhooks', 'MySQL'],
            ],
        ];
    }

    public function getFeaturedProducts(): array
    {
        return array_values(array_filter(
            $this->getAllProducts(),
            fn (array $product): bool => ! empty($product['is_featured'])
        ));
    }

    public function getProductBySlug(?string $slug): ?array
    {
        if (! is_string($slug) || ! preg_match('/^[a-z0-9-]+$/', $slug)) {
            return null;
        }

        foreach ($this->getAllProducts() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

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

    /**
     * Returns full configurable sales landing page data for published/enabled product routes.
     * Returns null for unknown or unpublished product routes so the controller responds with HTTP 404.
     */
    public function getPublishedProductDetail(string $slug): ?array
    {
        $baseProduct = $this->getProductBySlug($slug);
        if (! $baseProduct || empty($baseProduct['has_dedicated_page'])) {
            return null;
        }

        if ($slug === 'whatsapp-automation') {
            return $this->buildWhatsAppAutomationDetail($baseProduct);
        }

        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');
        $allProducts = $this->getAllProducts();

        if ($d1 = BatchD1CommunicationData::getProductDetail($slug, $baseProduct, $allProducts, $appUrl)) {
            return $d1;
        }

        if ($d2 = BatchD2OperationsData::getProductDetail($slug, $baseProduct, $allProducts, $appUrl)) {
            return $d2;
        }

        if ($d3 = BatchD3AdvancedData::getProductDetail($slug, $baseProduct, $allProducts, $appUrl)) {
            return $d3;
        }

        return null;
    }

    protected function buildWhatsAppAutomationDetail(array $base): array
    {
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        return array_merge($base, [
            'seo' => [
                'title' => 'WhatsApp Automation — Turn Conversations into Opportunities | FlowIQ Technologies',
                'description' => 'Discover intelligent WhatsApp automation designed to simplify customer communication, capture leads and connect conversations with business operations.',
                'canonical' => $appUrl . '/products/whatsapp-automation',
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'hero' => [
                'eyebrow' => 'WhatsApp Automation · In Development',
                'headline' => 'Turn conversations into opportunities.',
                'description' => 'Discover intelligent WhatsApp automation designed to simplify customer communication, capture leads and connect conversations with business operations.',
                'primary_cta_label' => 'Book a Demo',
                'primary_cta_url' => route('demo.show', ['product' => 'whatsapp-automation']),
                'secondary_cta_label' => 'See How It Works',
                'secondary_cta_url' => '#interactive-demo',
                'mockup_image' => '/images/products/whatsapp/hero-smartphone-mockup.svg',
                'mockup_alt' => 'Concept preview of FlowIQ WhatsApp Automation smartphone conversation capturing a multi-branch enquiry and confirming a consultation slot.',
                'highlights' => [
                    ['title' => 'Instant Replies', 'subtitle' => 'Respond around the clock'],
                    ['title' => 'System Connected', 'subtitle' => 'Syncs CRM, orders & calendars'],
                    ['title' => 'Human Handover', 'subtitle' => 'Smooth escalation with context'],
                ],
            ],
            'problem_solution' => [
                'section_label' => 'Why WhatsApp Automation',
                'headline' => 'Bridge the gap between customer chats and your business systems.',
                'summary' => 'Customers prefer messaging on WhatsApp, but manually managing inquiries across phones leads to delayed replies, unlogged leads, and repetitive copy-pasting.',
                'problems' => [
                    'High-intent inquiries wait hours for a reply outside office hours.',
                    'Valuable lead details stay trapped in chat threads instead of your CRM.',
                    'Staff spend hours answering the same order status, location, and booking questions.',
                    'When complex issues arise, customers have to repeat everything to a new team member.',
                ],
                'solutions' => [
                    'Greet customers immediately and answer common questions using approved business rules.',
                    'Capture structured contact and requirement details and sync them straight into your database.',
                    'Let customers check order progress or select available appointment slots right inside chat.',
                    'Route complex conversations to the right specialist with full chat history attached.',
                ],
            ],
            'editorial_spotlights' => [
                [
                    'badge' => 'Lead Capture & CRM Sync',
                    'title' => 'Qualify prospects naturally and update your CRM automatically.',
                    'description' => 'Instead of sending visitors to long static forms, guide them through a short, natural WhatsApp conversation that collects their name, organization, and requirements—then creates a clean CRM record automatically.',
                    'points' => [
                        'Conversational intake tailored to your products or services',
                        'Automatic deduplication and lead routing to sales teams',
                        'Full activity history attached to the customer record',
                    ],
                    'primary_image' => '/images/products/whatsapp/lead-capture-preview.svg',
                    'primary_alt' => 'Concept preview of conversational lead capture transforming WhatsApp messages into a structured lead record.',
                    'secondary_image' => '/images/products/whatsapp/crm-integration-preview.svg',
                    'secondary_alt' => 'Concept preview of CRM contact timeline synchronization from WhatsApp interactions.',
                ],
                [
                    'badge' => 'Scheduling & Reminders',
                    'title' => 'Book appointments and reduce no-shows right inside WhatsApp.',
                    'description' => 'Share real-time calendar availability directly in the conversation so customers can lock in consultations, site visits, or service slots in seconds—followed by automated reminders.',
                    'points' => [
                        'Interactive slot selection synced with your team calendars',
                        'Instant booking confirmations and automated reminder messages',
                        'Simple in-chat rescheduling without back-and-forth phone calls',
                    ],
                    'primary_image' => '/images/products/whatsapp/appointment-booking-preview.svg',
                    'primary_alt' => 'Concept preview of in-chat appointment slot selection paired with business calendar sync.',
                    'secondary_image' => null,
                    'secondary_alt' => null,
                ],
                [
                    'badge' => 'Order & Delivery Updates',
                    'title' => 'Keep buyers informed from order confirmation to doorstep delivery.',
                    'description' => 'Connect your storefront or order database to proactively notify customers when orders are packed or dispatched, and let them check shipment status anytime by sharing their order reference.',
                    'points' => [
                        'On-demand order status lookups without waiting for support agents',
                        'Proactive dispatch and delivery milestone notifications',
                        'Fewer routine "Where is my order?" calls and emails',
                    ],
                    'primary_image' => '/images/products/whatsapp/order-tracking-preview.svg',
                    'primary_alt' => 'Concept preview of automated order status lookup showing shipment milestones in chat.',
                    'secondary_image' => null,
                    'secondary_alt' => null,
                ],
                [
                    'badge' => 'Support & Human Handover',
                    'title' => 'Automate routine support while keeping human specialists in control.',
                    'description' => 'Answer everyday policy and FAQ questions from your approved documentation, and escalate sensitive or complex requests smoothly to a live team member with full context.',
                    'points' => [
                        'Policy-grounded answers for routine customer support queries',
                        'Clear escalation triggers for billing, exceptions, or VIP accounts',
                        'Automated bot pauses cleanly when a human specialist steps in',
                    ],
                    'primary_image' => '/images/products/whatsapp/human-handover-preview.svg',
                    'primary_alt' => 'Concept preview of complex support escalation handing over smoothly to a human specialist with full context.',
                    'secondary_image' => '/images/products/whatsapp/support-interface-preview.svg',
                    'secondary_alt' => 'Concept preview of policy-grounded 24/7 customer support response.',
                ],
            ],
            'features' => [
                [
                    'title' => 'Automated Customer Replies',
                    'description' => 'Acknowledge incoming messages immediately day or night with clear, brand-aligned responses.',
                    'icon' => 'zap',
                ],
                [
                    'title' => 'AI-Powered Conversations',
                    'description' => 'Understand customer intent and answer questions naturally using approved company knowledge.',
                    'icon' => 'sparkles',
                ],
                [
                    'title' => 'Lead Capture & Qualification',
                    'description' => 'Collect structured contact details and project needs through conversational prompts.',
                    'icon' => 'trending-up',
                ],
                [
                    'title' => 'Customer Support',
                    'description' => 'Resolve recurring policy, renewal, and service questions without making customers wait.',
                    'icon' => 'headphones',
                ],
                [
                    'title' => 'Appointment Booking',
                    'description' => 'Present open calendar slots in chat and confirm bookings with automated reminders.',
                    'icon' => 'calendar',
                ],
                [
                    'title' => 'Order Status Notifications',
                    'description' => 'Deliver real-time order confirmation, dispatch, and tracking updates automatically.',
                    'icon' => 'shopping-bag',
                ],
                [
                    'title' => 'CRM Integration',
                    'description' => 'Sync contacts, conversation summaries, and pipeline updates directly with your CRM.',
                    'icon' => 'database',
                ],
                [
                    'title' => 'Human Agent Handover',
                    'description' => 'Transfer nuanced conversations to your team seamlessly with complete chat context.',
                    'icon' => 'user-check',
                ],
            ],
            'workflow' => [
                'steps' => [
                    [
                        'step' => 1,
                        'title' => 'Incoming WhatsApp Message',
                        'subtitle' => 'Customer starts or replies in chat',
                        'icon' => 'message-square',
                    ],
                    [
                        'step' => 2,
                        'title' => 'Intelligent Processing',
                        'subtitle' => 'Identifies intent & extracts details',
                        'icon' => 'sparkles',
                    ],
                    [
                        'step' => 3,
                        'title' => 'Relevant Business Action',
                        'subtitle' => 'Branches to Lead, Booking, Order or Support',
                        'icon' => 'git-branch',
                    ],
                    [
                        'step' => 4,
                        'title' => 'Automated Response',
                        'subtitle' => 'Sends clear, helpful reply in chat',
                        'icon' => 'send',
                    ],
                    [
                        'step' => 5,
                        'title' => 'Business System Update',
                        'subtitle' => 'Updates CRM, calendar, or support desk',
                        'icon' => 'check-circle-2',
                    ],
                ],
                'branches' => [
                    ['key' => 'enquiry', 'label' => 'Lead Capture'],
                    ['key' => 'booking', 'label' => 'Appointment Booking'],
                    ['key' => 'order', 'label' => 'Order Tracking'],
                    ['key' => 'handover', 'label' => 'Customer Support & Handover'],
                ],
            ],
            'demo_scenarios' => [
                [
                    'key' => 'enquiry',
                    'label' => 'Customer Enquiry',
                    'branch_badge' => 'Branch: Lead Capture & Qualification',
                    'customer_name' => 'Rohan Deshmukh (Fictional)',
                    'customer_org' => 'Crestline Interiors',
                    'incoming_message' => 'Hi! We want to automate client quote requests across our 3 showrooms. Can someone share details?',
                    'processing_note' => 'Intent classified as Commercial Sales Enquiry · Extracted entity: 3 showrooms.',
                    'business_action' => 'Created qualified lead record for Crestline Interiors and assigned to Solutions Team.',
                    'automated_response' => 'Thanks for reaching out, Rohan! I have shared your 3-showroom requirement with our solutions team. Would you like to pick a time for a quick walkthrough, or share your work email for an overview?',
                    'system_update' => 'CRM Lead Created · Sales Channel Notified',
                    'final_outcome' => 'High-intent prospect engaged immediately and logged in CRM without manual entry.',
                ],
                [
                    'key' => 'booking',
                    'label' => 'Appointment Booking',
                    'branch_badge' => 'Branch: Calendar Availability & Booking',
                    'customer_name' => 'Dr. Meera Nair (Fictional)',
                    'customer_org' => 'Verve Dental Care',
                    'incoming_message' => 'Hello, I would like to book a product consultation for Thursday afternoon if available.',
                    'processing_note' => 'Intent classified as Appointment Request · Checked Thursday afternoon availability.',
                    'business_action' => 'Verified open calendar slot (Thursday, 3:30 PM IST) and placed a provisional hold.',
                    'automated_response' => 'Thursday at 3:30 PM IST is available and reserved for you, Dr. Meera! A calendar invitation and reminder have been queued.',
                    'system_update' => 'Calendar Slot Reserved · 24h Reminder Scheduled',
                    'final_outcome' => 'Consultation booked in seconds without back-and-forth scheduling calls.',
                ],
                [
                    'key' => 'order',
                    'label' => 'Order Tracking',
                    'branch_badge' => 'Branch: Order & Shipment Lookup',
                    'customer_name' => 'Vikram Sethi (Fictional)',
                    'customer_org' => 'Northstar Retail Buyer',
                    'incoming_message' => 'Can you check the delivery status for order #ORD-7410?',
                    'processing_note' => 'Intent classified as Order Status Lookup · Extracted reference: #ORD-7410.',
                    'business_action' => 'Queried simulated order database: Dispatched from Bengaluru Hub, arriving tomorrow.',
                    'automated_response' => 'Your order #ORD-7410 is currently In Transit from Bengaluru Hub and is scheduled for delivery tomorrow by 6:00 PM.',
                    'system_update' => 'Lookup Logged · Zero Support Ticket Needed',
                    'final_outcome' => 'Customer received instant shipment visibility while reducing routine support workload.',
                ],
                [
                    'key' => 'handover',
                    'label' => 'Support & Handover',
                    'branch_badge' => 'Branch: Support Triage & Human Handover',
                    'customer_name' => 'Neha Kulkarni (Fictional)',
                    'customer_org' => 'Apex Industrial',
                    'incoming_message' => 'We need a custom split-billing revision on enterprise invoice #INV-910 before Friday.',
                    'processing_note' => 'Detected custom billing exception requiring human finance specialist approval.',
                    'business_action' => 'Paused automated bot replies, attached invoice #INV-910 context, and routed thread to Finance Desk.',
                    'automated_response' => 'I have noted invoice #INV-910 and connected you directly with Ananya from our billing team. She has your full message context and will reply shortly.',
                    'system_update' => 'Bot Paused · Escalated to Human Specialist with Context',
                    'final_outcome' => 'Nuanced request routed cleanly to a human specialist without making the customer repeat details.',
                ],
            ],
            'use_cases' => [
                [
                    'sector' => 'Retail and E-commerce',
                    'icon' => 'shopping-bag',
                    'description' => 'Send order confirmations, share dispatch tracking updates, answer return policy questions, and notify buyers when out-of-stock items return.',
                ],
                [
                    'sector' => 'Real Estate',
                    'icon' => 'building-2',
                    'description' => 'Capture property inquiries from ads or portals, share project brochures, qualify budget preferences, and schedule site visits with agents.',
                ],
                [
                    'sector' => 'Hospitality',
                    'icon' => 'globe',
                    'description' => 'Coordinate booking inquiries, share pre-arrival check-in details, answer guest amenity questions, and route special requests to front-desk staff.',
                ],
                [
                    'sector' => 'Professional Services',
                    'icon' => 'file-spreadsheet',
                    'description' => 'Streamline initial client consultations, collect onboarding checklists, send milestone updates, and route urgent client questions to advisors.',
                ],
                [
                    'sector' => 'Education',
                    'icon' => 'layers',
                    'description' => 'Handle admissions and course inquiries, share fee and syllabus overviews, schedule counseling calls, and send batch calendar reminders.',
                ],
                [
                    'sector' => 'Appointment-Based Businesses',
                    'icon' => 'clock',
                    'description' => 'Enable clinics, salons, and service centers to confirm bookings, send automated no-show reminders, and let clients reschedule effortlessly.',
                ],
            ],
            'integrations' => [
                ['name' => 'Official WhatsApp Business Platform', 'role' => 'Policy-Compliant Messaging API', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Laravel', 'role' => 'Core Application & Webhook Backend', 'status' => 'Verified Core Stack', 'verified' => true],
                ['name' => 'MySQL', 'role' => 'Structured State & Audit Storage', 'status' => 'Verified Architecture', 'verified' => true],
                ['name' => 'OpenAI', 'role' => 'Conversational Intent & Drafting', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Google Gemini', 'role' => 'Context & Multimodal Processing', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Python', 'role' => 'Data & Knowledge Processing', 'status' => 'Proposed Capability', 'verified' => false],
                ['name' => 'n8n', 'role' => 'Client-Hosted Workflow Routing', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Make', 'role' => 'Cloud Scenario Connectivity', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'CRM Platforms', 'role' => 'Lead, Contact & Deal Sync', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Calendar Systems', 'role' => 'Slot Availability & Reminders', 'status' => 'Proposed Integration', 'verified' => false],
            ],
            'faqs' => [
                [
                    'id' => 'wa-faq-official-api',
                    'question' => 'Does FlowIQ use the official WhatsApp Business Platform?',
                    'answer' => 'Yes. Our WhatsApp Automation architecture is designed exclusively around the official WhatsApp Business Platform APIs to ensure reliability, security, and full compliance with platform messaging policies. We never use unofficial browser-scraping or policy-violating automation methods.',
                ],
                [
                    'id' => 'wa-faq-availability',
                    'question' => 'Is WhatsApp Automation commercially available out of the box today?',
                    'answer' => 'WhatsApp Automation is currently in active development as part of FlowIQ’s product roadmap. Today, you can explore our interactive concept simulation and book a consultation to discuss an early-access or custom-tailored implementation for your business.',
                ],
                [
                    'id' => 'wa-faq-human-handover',
                    'question' => 'Can our human team take over a conversation at any time?',
                    'answer' => 'Absolutely. Human agent handover is a core design pillar. Whenever a customer asks a complex question, requests a person, or triggers an escalation rule, automated replies pause cleanly and your team receives the conversation with full context.',
                ],
                [
                    'id' => 'wa-faq-crm-sync',
                    'question' => 'Can it connect with our existing CRM, store, or booking system?',
                    'answer' => 'Yes. Because FlowIQ is technology-independent, we design webhook and API connectors that sync leads, order statuses, and appointment bookings with your existing CRM, database, or custom Laravel software.',
                ],
                [
                    'id' => 'wa-faq-languages',
                    'question' => 'Can conversations be tailored to our brand tone and customer languages?',
                    'answer' => 'Yes. Conversation flows, greeting templates, escalation rules, and approved knowledge sources are configured around your brand guidelines and target audience.',
                ],
            ],
            'related_products' => array_values(array_filter(
                $this->getAllProducts(),
                fn (array $p): bool => in_array($p['slug'], ['ai-chatbots-and-assistants', 'ai-voice-agents', 'crm-automation'], true)
            )),
        ]);
    }

    /**
     * Returns structured data for the dedicated `/book-demo` page with validated product pre-selection.
     */
    public function getBookDemoPageData(?string $requestedSlug): array
    {
        $selectedProduct = $this->getProductBySlug($requestedSlug);
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        $defaultTopics = [
            'Walk through how FlowIQ products fit your current operations',
            'Review integration options with your existing CRM, ERP, or website',
            'Discuss custom workflow rules, security, and human-in-the-loop controls',
            'Outline a practical implementation roadmap tailored to your business',
        ];

        $productTopics = $selectedProduct ? [
            'Guided walkthrough of ' . $selectedProduct['name'] . ': ' . ($selectedProduct['preview_highlights'][0] ?? 'core workflow simulation'),
            'Exploring ' . strtolower($selectedProduct['preview_highlights'][1] ?? 'business logic and routing rules'),
            'Architecture review for ' . implode(', ', array_slice($selectedProduct['target_integrations'] ?? ['your current software stack'], 0, 3)),
            'Human-in-the-loop governance, security controls, and custom pilot scoping',
        ] : $defaultTopics;

        $publishedDetail = $selectedProduct && ! empty($selectedProduct['has_dedicated_page'])
            ? $this->getPublishedProductDetail($selectedProduct['slug'])
            : null;

        $visualImage = $publishedDetail['hero']['mockup_image']
            ?? ($selectedProduct['image'] ?? '/images/products/whatsapp/hero-smartphone-mockup.svg');
        $visualAlt = $publishedDetail['hero']['mockup_alt']
            ?? ($selectedProduct['image_alt'] ?? 'FlowIQ product concept preview illustration.');

        return [
            'seo' => [
                'title' => ($selectedProduct ? 'Book a ' . $selectedProduct['name'] . ' Demo' : 'Book a Product Demo') . ' | FlowIQ Technologies',
                'description' => 'Request a personalized walkthrough of FlowIQ’s intelligent automation and AI product concepts or discuss your custom business requirements.',
                'canonical' => $appUrl . '/book-demo',
                'og_type' => 'website',
                'site_name' => 'FlowIQ Technologies',
            ],
            'selectedProduct' => $selectedProduct,
            'headline' => $selectedProduct
                ? 'See how ' . $selectedProduct['name'] . ' can work for your business.'
                : 'Explore FlowIQ products tailored around your operations.',
            'subheadline' => $selectedProduct
                ? $selectedProduct['short_description']
                : 'Share your workflow goals and discover how our intelligent automation products and custom engineering can simplify how your team works.',
            'visual_image' => $visualImage,
            'visual_alt' => $visualAlt,
            'topics' => $productTopics,
            'products' => $this->getAllProducts(),
            'dial_codes' => [
                '+91 (India)',
                '+1 (US / Canada)',
                '+44 (United Kingdom)',
                '+971 (UAE)',
                '+65 (Singapore)',
                '+61 (Australia)',
                '+49 (Germany)',
                'Other International',
            ],
            'countries' => [
                'India',
                'United States',
                'United Kingdom',
                'United Arab Emirates',
                'Singapore',
                'Australia',
                'Canada',
                'Germany',
                'Other Country',
            ],
            'languages' => [
                'English',
                'Hindi',
                'English & Hindi',
                'Other Preferred Language',
            ],
        ];
    }
}
