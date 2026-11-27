<?php

namespace App\Services\Content;

use App\Services\Content\Products\BatchD1CommunicationData;
use App\Services\Content\Products\BatchD2OperationsData;
use App\Services\Content\Products\BatchD3AdvancedData;
use App\Services\Content\Products\InstagramAutomationData;

class ProductContentService
{
    /**
     * Returns the centrally configured list of publicly visible product slugs.
     */
    public function getPublicSlugs(): array
    {
        return config('products.public_slugs', []);
    }

    /**
     * Complete internal product catalogue (all 11 configurations preserved for future phases).
     */
    public function getInternalProducts(): array
    {
        return [
            [
                'number' => '01',
                'slug' => 'whatsapp-automation',
                'name' => 'WhatsApp Automation',
                'headline' => 'Turn conversations into opportunities.',
                'short_description' => 'Intelligent WhatsApp automation designed to simplify customer communication and everyday business enquiries.',
                'main_benefit' => 'Respond promptly to enquiries, capture qualified leads, and hand over complex chats to your team.',
                'category' => 'Customer Messaging',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'emerald',
                'accent_color' => '#10B981',
                'icon' => 'message-square',
                'image' => '/images/products/dark/whatsapp-automation.svg',
                'image_alt' => 'Smartphone interface mockup of FlowIQ WhatsApp Automation handling a customer enquiry, capturing lead details, and confirming a consultation.',
                'is_featured' => true,
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Automated customer replies around the clock',
                    'Conversational lead capture & appointment enquiries',
                    'Seamless human support handover with full context',
                ],
                'target_integrations' => ['Official WhatsApp Business Platform', 'CRM Platforms', 'Calendar Systems'],
            ],
            [
                'number' => '02',
                'slug' => 'instagram-automation',
                'name' => 'Instagram Automation',
                'headline' => 'Turn engagement into opportunities.',
                'short_description' => 'Intelligent Instagram automation designed to help businesses and creators manage conversations and capture customer interest.',
                'main_benefit' => 'Convert post comments and direct messages into organized customer conversations and leads.',
                'category' => 'Social Messaging',
                'category_key' => 'communication',
                'status' => 'Concept Preview',
                'status_tone' => 'coral',
                'accent_color' => '#FF6D5A',
                'icon' => 'message-circle',
                'image' => '/images/products/dark/instagram-automation.svg',
                'image_alt' => 'Smartphone interface mockup of FlowIQ Instagram Automation showing a post comment triggering a private direct message reply and lead capture.',
                'is_featured' => true,
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Policy-compliant comment-to-DM automation',
                    'Prompt responses to everyday product & service enquiries',
                    'Structured lead collection & conversation management',
                ],
                'target_integrations' => ['Official Meta Messaging APIs', 'CRM Platforms', 'Support Inbox'],
            ],
            [
                'number' => '03',
                'slug' => 'ai-chatbots-and-assistants',
                'name' => 'AI Chatbots',
                'headline' => 'Intelligent assistance, always within reach.',
                'short_description' => 'AI-powered website assistants designed to answer questions, support customers and capture business enquiries.',
                'main_benefit' => 'Give website visitors clear answers grounded in your approved business knowledge at any hour.',
                'category' => 'Website Assistance',
                'category_key' => 'ai-voice',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#60A5FA',
                'icon' => 'bot',
                'image' => '/images/products/dark/ai-chatbots.svg',
                'image_alt' => 'Desktop interface mockup of FlowIQ AI Chatbots answering a customer question on a business website using approved company knowledge.',
                'is_featured' => true,
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Instant customer assistance grounded in approved business knowledge',
                    'Structured lead & enquiry capture inside the chat widget',
                    'Smooth handover to human support specialists when needed',
                ],
                'target_integrations' => ['Website Embed', 'Approved Knowledge Docs', 'Support Desks'],
            ],
            [
                'number' => '04',
                'slug' => 'email-automation',
                'name' => 'Email Automation',
                'headline' => 'Make every email count.',
                'short_description' => 'Intelligent email automation designed to simplify inbox management, response preparation and customer follow-ups.',
                'main_benefit' => 'Keep shared business inboxes organized with smart classification, ready-to-review drafts, and timely follow-ups.',
                'category' => 'Smart Inbox',
                'category_key' => 'communication',
                'status' => 'Concept Preview',
                'status_tone' => 'amber',
                'accent_color' => '#F59E0B',
                'icon' => 'mail',
                'image' => '/images/products/dark/email-automation.svg',
                'image_alt' => 'Desktop smart-inbox mockup of FlowIQ Email Automation classifying an incoming business email and preparing a response draft for human approval.',
                'is_featured' => true,
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Automatic email classification across sales, support & billing',
                    'Context-aware response drafting for quick human review',
                    'Timely customer follow-up preparation',
                ],
                'target_integrations' => ['Business Mailboxes', 'CRM Records', 'Helpdesk Queues'],
            ],
            [
                'number' => '05',
                'slug' => 'ai-voice-agents',
                'name' => 'AI Voice Agents',
                'headline' => 'Give your business an intelligent voice.',
                'short_description' => 'Intelligent voice assistants designed to support customer conversations and simplify routine phone enquiries.',
                'main_benefit' => 'Support inbound callers without hold queues—handling routine enquiries, scheduling, and call summaries.',
                'category' => 'Voice Assistance',
                'category_key' => 'ai-voice',
                'status' => 'Concept Preview',
                'status_tone' => 'indigo',
                'accent_color' => '#818CF8',
                'icon' => 'phone-call',
                'image' => '/images/products/dark/ai-voice-agents.svg',
                'image_alt' => 'Call console mockup of FlowIQ AI Voice Agents displaying an active audio waveform, spoken appointment request, and automated call summary.',
                'is_featured' => true,
                'has_dedicated_page' => true,
                'preview_highlights' => [
                    'Prompt incoming call assistance & request understanding',
                    'Routine customer enquiries & appointment scheduling',
                    'Concise post-call summaries for your team',
                ],
                'target_integrations' => ['Business Telephony', 'Calendar Systems', 'CRM Activity Logs'],
            ],
            // Preserved internal product configurations (hidden from public website via config/products.php)
            [
                'number' => '06',
                'slug' => 'crm-automation',
                'name' => 'CRM Automation',
                'headline' => 'Keep your sales pipeline moving without manual data entry.',
                'short_description' => 'Automated lead capture, qualification, deal stage progression, and follow-up reminders.',
                'main_benefit' => 'Ensure every inbound inquiry is logged, qualified, assigned, and followed up on time.',
                'category' => 'Sales Operations',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#0284C7',
                'icon' => 'trending-up',
                'image' => '/images/products/crm-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ CRM Automation.',
                'is_featured' => false,
                'has_dedicated_page' => true,
                'preview_highlights' => ['Multi-channel lead capture', 'Automated qualification', 'Follow-up tasks'],
                'target_integrations' => ['CRM Platforms', 'Calendar Systems'],
            ],
            [
                'number' => '07',
                'slug' => 'document-ai',
                'name' => 'Document AI',
                'headline' => 'Transform invoices, forms and PDFs into structured business data.',
                'short_description' => 'Intelligent document extraction and validation pipelines for incoming business documents.',
                'main_benefit' => 'Eliminate manual typing and catch document discrepancies early.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Concept Preview',
                'status_tone' => 'indigo',
                'accent_color' => '#D97706',
                'icon' => 'file-spreadsheet',
                'image' => '/images/products/document-ai.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Document AI.',
                'is_featured' => false,
                'has_dedicated_page' => true,
                'preview_highlights' => ['Document field extraction', 'Validation gates', 'Human review queue'],
                'target_integrations' => ['Accounting Systems', 'ERP Platforms'],
            ],
            [
                'number' => '08',
                'slug' => 'appointment-automation',
                'name' => 'Appointment Automation',
                'headline' => 'Effortless scheduling, confirmations and no-show reduction.',
                'short_description' => 'Connect team calendars with automated booking links, confirmations, and reminders.',
                'main_benefit' => 'Reduce missed appointments and scheduling back-and-forth.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Coming Soon',
                'status_tone' => 'slate',
                'accent_color' => '#0D9488',
                'icon' => 'calendar',
                'image' => '/images/products/appointment-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Appointment Automation.',
                'is_featured' => false,
                'has_dedicated_page' => true,
                'preview_highlights' => ['Calendar sync', 'Automated reminders', 'Self-service rescheduling'],
                'target_integrations' => ['Calendar Systems', 'CRM Records'],
            ],
            [
                'number' => '09',
                'slug' => 'ecommerce-automation',
                'name' => 'E-commerce Automation',
                'headline' => 'Synchronize orders, inventory and customer updates seamlessly.',
                'short_description' => 'Connect online storefronts with inventory, fulfillment alerts, and buyer updates.',
                'main_benefit' => 'Prevent overselling and keep buyers informed from checkout to delivery.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Coming Soon',
                'status_tone' => 'slate',
                'accent_color' => '#7C3AED',
                'icon' => 'boxes',
                'image' => '/images/products/ecommerce-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ E-commerce Automation.',
                'is_featured' => false,
                'has_dedicated_page' => true,
                'preview_highlights' => ['Stock synchronization', 'Order notifications', 'Low-stock alerts'],
                'target_integrations' => ['Online Storefronts', 'Courier Tracking'],
            ],
            [
                'number' => '10',
                'slug' => 'business-intelligence-and-reporting',
                'name' => 'Business Intelligence and Reporting',
                'headline' => 'Automated executive dashboards without manual spreadsheet work.',
                'short_description' => 'Consolidate business data on a schedule to generate clean KPI digests.',
                'main_benefit' => 'Replace manual CSV exports with clear management summaries.',
                'category' => 'Data & Operations',
                'category_key' => 'data-operations',
                'status' => 'Coming Soon',
                'status_tone' => 'slate',
                'accent_color' => '#2563EB',
                'icon' => 'layers',
                'image' => '/images/products/business-intelligence-and-reporting.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Business Intelligence and Reporting.',
                'is_featured' => false,
                'has_dedicated_page' => true,
                'preview_highlights' => ['Scheduled consolidation', 'KPI normalization', 'Executive digests'],
                'target_integrations' => ['CRM Systems', 'Accounting Platforms'],
            ],
            [
                'number' => '11',
                'slug' => 'custom-workflow-automation',
                'name' => 'Custom Workflow Automation',
                'headline' => 'Tailored orchestration built around your unique business rules.',
                'short_description' => 'Bespoke multi-step automation pipelines with approval checkpoints.',
                'main_benefit' => 'Automate cross-department processes cleanly.',
                'category' => 'Operations',
                'category_key' => 'communication',
                'status' => 'In Development',
                'status_tone' => 'blue',
                'accent_color' => '#2563EB',
                'icon' => 'workflow',
                'image' => '/images/products/custom-workflow-automation.svg',
                'image_alt' => 'Product concept illustration of FlowIQ Custom Workflow Automation.',
                'is_featured' => false,
                'has_dedicated_page' => true,
                'preview_highlights' => ['Approval checkpoints', 'Cross-app sync', 'Audit trail'],
                'target_integrations' => ['CRM Systems', 'Business Portals'],
            ],
        ];
    }

    /**
     * Returns ONLY the publicly enabled products in the exact order defined in `config/products.php`.
     */
    public function getAllProducts(): array
    {
        $publicSlugs = $this->getPublicSlugs();
        $bySlug = [];
        foreach ($this->getInternalProducts() as $product) {
            $bySlug[$product['slug']] = $product;
        }

        $ordered = [];
        foreach ($publicSlugs as $idx => $slug) {
            if (isset($bySlug[$slug])) {
                $item = $bySlug[$slug];
                $item['number'] = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                $ordered[] = $item;
            }
        }

        return $ordered;
    }

    public function getFeaturedProducts(): array
    {
        return $this->getAllProducts();
    }

    public function getProductBySlug(?string $slug, bool $publicOnly = true): ?array
    {
        if (! is_string($slug) || ! preg_match('/^[a-z0-9-]+$/', $slug)) {
            return null;
        }

        $pool = $publicOnly ? $this->getAllProducts() : $this->getInternalProducts();
        foreach ($pool as $product) {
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
        ];
    }

    /**
     * Returns full sales landing page data ONLY for publicly enabled products.
     * Hidden or unknown product routes return null so the controller responds with HTTP 404.
     */
    public function getPublishedProductDetail(string $slug): ?array
    {
        if (! in_array($slug, $this->getPublicSlugs(), true)) {
            return null;
        }

        $baseProduct = $this->getProductBySlug($slug, true);
        if (! $baseProduct || empty($baseProduct['has_dedicated_page'])) {
            return null;
        }

        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');
        $publicProducts = $this->getAllProducts();

        $detail = null;
        if ($slug === 'whatsapp-automation') {
            $detail = $this->buildWhatsAppAutomationDetail($baseProduct, $publicProducts, $appUrl);
        } elseif ($slug === 'instagram-automation') {
            $detail = InstagramAutomationData::getProductDetail($baseProduct, $publicProducts, $appUrl);
        } elseif ($d1 = BatchD1CommunicationData::getProductDetail($slug, $baseProduct, $publicProducts, $appUrl)) {
            $detail = $d1;
        } elseif ($d2 = BatchD2OperationsData::getProductDetail($slug, $baseProduct, $publicProducts, $appUrl)) {
            $detail = $d2;
        } elseif ($d3 = BatchD3AdvancedData::getProductDetail($slug, $baseProduct, $publicProducts, $appUrl)) {
            $detail = $d3;
        }

        if (! $detail) {
            return null;
        }

        // Sanitize related_products & integrations so hidden products or internal website build tech never leak publicly
        $detail['related_products'] = array_values(array_filter(
            $detail['related_products'] ?? [],
            fn (array $p): bool => in_array($p['slug'], $this->getPublicSlugs(), true) && $p['slug'] !== $slug
        ));

        $forbiddenInternalTech = ['laravel', 'php', 'mysql', 'python', 'docker', 'playwright', 'tailwind', 'vite', 'three.js', 'gsap', 'n8n', 'make', 'zapier'];
        if (! empty($detail['integrations'])) {
            $detail['integrations'] = array_values(array_filter(
                $detail['integrations'],
                function (array $tech) use ($forbiddenInternalTech): bool {
                    $lower = strtolower($tech['name'] ?? '');
                    foreach ($forbiddenInternalTech as $term) {
                        if (str_contains($lower, $term)) {
                            return false;
                        }
                    }
                    return true;
                }
            ));
        }

        return $detail;
    }

    protected function buildWhatsAppAutomationDetail(array $base, array $publicProducts, string $appUrl): array
    {
        return array_merge($base, [
            'seo' => [
                'title' => 'WhatsApp Automation — Turn Conversations into Opportunities | FlowIQ',
                'description' => 'Intelligent WhatsApp automation designed to simplify customer communication and everyday business enquiries.',
                'canonical' => $appUrl . '/products/whatsapp-automation',
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'hero' => [
                'eyebrow' => 'WhatsApp Automation · In Development',
                'headline' => 'Turn conversations into opportunities.',
                'description' => 'Intelligent WhatsApp automation designed to simplify customer communication and everyday business enquiries.',
                'primary_cta_label' => 'Book a Demo',
                'primary_cta_url' => route('demo.show', ['product' => 'whatsapp-automation']),
                'secondary_cta_label' => 'See How It Works',
                'secondary_cta_url' => '#interactive-demo',
                'mockup_image' => '/images/products/dark/whatsapp-automation.svg',
                'mockup_alt' => 'Smartphone preview of FlowIQ WhatsApp Automation answering a customer enquiry and capturing lead details.',
                'highlights' => [
                    ['title' => 'Instant Replies', 'subtitle' => 'Respond around the clock'],
                    ['title' => 'Lead Capture', 'subtitle' => 'Collect enquiries naturally'],
                    ['title' => 'Human Handover', 'subtitle' => 'Smooth escalation with context'],
                ],
            ],
            'problem_solution' => [
                'section_label' => 'Why WhatsApp Automation',
                'headline' => 'Bridge the gap between customer chats and everyday operations.',
                'summary' => 'Customers prefer messaging on WhatsApp, but managing every enquiry manually across phones leads to delayed replies and missed opportunities.',
                'problems' => [
                    'Customer enquiries wait hours for a response outside business hours.',
                    'Important lead details stay buried inside long chat threads.',
                    'Teams spend repetitive hours answering the same booking and order questions.',
                ],
                'solutions' => [
                    'Greet customers promptly and answer everyday questions clearly.',
                    'Capture structured contact and enquiry details inside the conversation.',
                    'Hand over nuanced requests to your team with full message context.',
                ],
            ],
            'editorial_spotlights' => [
                [
                    'badge' => 'Customer Conversations & Lead Capture',
                    'title' => 'Qualify enquiries naturally and keep your team informed.',
                    'description' => 'Guide prospects through a clear, conversational flow that answers common questions, captures requirements, and routes high-intent leads to your staff.',
                    'points' => [
                        'Automated replies tailored around your products and services',
                        'Structured capture of appointment and order enquiries',
                        'One-click escalation to human specialists whenever needed',
                    ],
                    'primary_image' => '/images/products/whatsapp/lead-capture-preview.svg',
                    'primary_alt' => 'Concept preview of conversational lead capture on WhatsApp.',
                    'secondary_image' => null,
                    'secondary_alt' => null,
                ],
            ],
            'features' => [
                ['title' => 'Automated Customer Replies', 'description' => 'Acknowledge incoming messages promptly day or night with clear responses.', 'icon' => 'zap'],
                ['title' => 'Lead Capture', 'description' => 'Collect contact details and customer requirements naturally in chat.', 'icon' => 'trending-up'],
                ['title' => 'Appointment & Order Enquiries', 'description' => 'Help customers check booking slots or order updates without waiting.', 'icon' => 'calendar'],
                ['title' => 'Human Support Handover', 'description' => 'Transfer complex conversations to your team with complete context.', 'icon' => 'user-check'],
            ],
            'workflow' => [
                'subtitle' => 'Simple 4-stage flow from incoming message to helpful response',
                'steps' => [
                    ['step' => 1, 'title' => 'Customer Message', 'subtitle' => 'Customer sends an enquiry on WhatsApp', 'icon' => 'message-square'],
                    ['step' => 2, 'title' => 'Intelligent Processing', 'subtitle' => 'Understands intent & key details', 'icon' => 'sparkles'],
                    ['step' => 3, 'title' => 'Business Action', 'subtitle' => 'Captures lead or checks availability', 'icon' => 'git-branch'],
                    ['step' => 4, 'title' => 'Response', 'subtitle' => 'Sends clear reply & updates your team', 'icon' => 'send'],
                ],
                'branches' => [
                    ['key' => 'enquiry', 'label' => 'Lead Capture'],
                ],
            ],
            'demo_scenarios' => [
                [
                    'key' => 'enquiry',
                    'label' => 'Customer Enquiry',
                    'branch_badge' => 'Simulated Lead Capture',
                    'customer_name' => 'Rohan Deshmukh (Fictional)',
                    'customer_org' => 'Crestline Interiors',
                    'incoming_message' => 'Hi! We want to automate client enquiries across our 3 showrooms. Can someone share details?',
                    'processing_note' => 'Identified commercial enquiry · Captured 3-showroom scope.',
                    'business_action' => 'Created lead summary for Crestline Interiors and notified your team.',
                    'automated_response' => 'Thanks for reaching out, Rohan! I have shared your 3-showroom enquiry with our team. Would you prefer a quick walkthrough call this week?',
                    'system_update' => 'Lead Captured · Team Notified',
                    'final_outcome' => 'Customer received an immediate response and your team received a structured enquiry.',
                ],
            ],
            'use_cases' => [
                ['sector' => 'Retail & E-commerce', 'icon' => 'shopping-bag', 'description' => 'Answer product, order, and return questions promptly inside WhatsApp.'],
                ['sector' => 'Real Estate & Hospitality', 'icon' => 'building-2', 'description' => 'Capture property or booking enquiries and coordinate visits smoothly.'],
                ['sector' => 'Clinics & Service Businesses', 'icon' => 'clock', 'description' => 'Handle appointment requests, reminders, and everyday client support.'],
            ],
            'integrations' => [
                ['name' => 'Official WhatsApp Business Platform', 'role' => 'Policy-Compliant Messaging', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'CRM Systems', 'role' => 'Lead & Contact Records', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Calendar Tools', 'role' => 'Appointment Availability', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Support Inbox', 'role' => 'Human Team Handover', 'status' => 'Proposed Integration', 'verified' => false],
            ],
            'faqs' => [
                ['id' => 'wa-faq-official-api', 'question' => 'Does FlowIQ follow official WhatsApp Business policies?', 'answer' => 'Yes. Our WhatsApp Automation concept is designed strictly around official WhatsApp Business Platform capabilities and messaging policies.'],
                ['id' => 'wa-faq-human-handover', 'question' => 'Can our human team step into a conversation anytime?', 'answer' => 'Yes. Automated replies pause cleanly whenever a conversation is handed over to a team member.'],
            ],
            'related_products' => array_values(array_filter(
                $publicProducts,
                fn (array $p): bool => in_array($p['slug'], ['instagram-automation', 'ai-chatbots-and-assistants', 'ai-voice-agents'], true)
            )),
        ]);
    }

    /**
     * Returns structured data for `/book-demo` restricted strictly to publicly enabled products.
     */
    public function getBookDemoPageData(?string $requestedSlug): array
    {
        $selectedProduct = $this->getProductBySlug($requestedSlug, true);
        $appUrl = rtrim((string) config('app.url', 'https://flowiq.test'), '/');

        $defaultTopics = [
            'Walk through how FlowIQ automation concepts fit your customer communication',
            'Explore practical workflows for capturing enquiries and reducing manual tasks',
            'Discuss human handover controls and team preferences',
            'Outline clear next steps tailored around your business',
        ];

        $productTopics = $selectedProduct ? [
            'Guided walkthrough of ' . $selectedProduct['name'],
            'Exploring ' . strtolower($selectedProduct['preview_highlights'][0] ?? 'customer conversation workflows'),
            'Reviewing ' . strtolower($selectedProduct['preview_highlights'][1] ?? 'lead capture and business handoffs'),
            'Discussing how ' . $selectedProduct['name'] . ' can fit your daily operations',
        ] : $defaultTopics;

        $publishedDetail = $selectedProduct
            ? $this->getPublishedProductDetail($selectedProduct['slug'])
            : null;

        $visualImage = $publishedDetail['hero']['mockup_image']
            ?? ($selectedProduct['image'] ?? '/images/products/dark/whatsapp-automation.svg');
        $visualAlt = $publishedDetail['hero']['mockup_alt']
            ?? ($selectedProduct['image_alt'] ?? 'FlowIQ product interface preview.');

        return [
            'seo' => [
                'title' => ($selectedProduct ? 'Book a ' . $selectedProduct['name'] . ' Demo' : 'Book a Demo') . ' | FlowIQ',
                'description' => 'Request a personalized walkthrough of FlowIQ’s intelligent automation solutions.',
                'canonical' => $appUrl . '/book-demo',
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'selectedProduct' => $selectedProduct,
            'headline' => $selectedProduct
                ? 'See how ' . $selectedProduct['name'] . ' can work for your business.'
                : 'Explore FlowIQ automation tailored to your business.',
            'subheadline' => $selectedProduct
                ? $selectedProduct['short_description']
                : 'Share your goals and discover how our intelligent automation products can simplify customer communication and everyday operations.',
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
