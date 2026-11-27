<?php

namespace App\Services\Content\Products;

class InstagramAutomationData
{
    public static function getProductDetail(array $base, array $publicProducts, string $appUrl): array
    {
        $related = array_values(array_filter(
            $publicProducts,
            fn (array $p): bool => in_array($p['slug'], ['whatsapp-automation', 'ai-chatbots-and-assistants', 'email-automation'], true)
        ));

        return array_merge($base, [
            'scene_variant' => 'whatsapp',
            'demo_ui' => 'chatbot',
            'seo' => [
                'title' => 'Instagram Automation — Turn Engagement into Opportunities | FlowIQ',
                'description' => 'Intelligent Instagram automation designed to help businesses and creators manage conversations and capture customer interest.',
                'canonical' => $appUrl . '/products/instagram-automation',
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'hero' => [
                'eyebrow' => 'Instagram Automation · Concept Preview',
                'headline' => 'Turn engagement into opportunities.',
                'description' => 'Intelligent Instagram automation designed to help businesses and creators manage conversations and capture customer interest.',
                'primary_cta_label' => 'Book a Demo',
                'primary_cta_url' => route('demo.show', ['product' => 'instagram-automation']),
                'secondary_cta_label' => 'See How It Works',
                'secondary_cta_url' => '#interactive-demo',
                'mockup_image' => '/images/products/dark/instagram-automation.svg',
                'mockup_alt' => 'Concept preview of FlowIQ Instagram Automation showing a customer post comment triggering a policy-compliant direct message reply and lead capture.',
                'highlights' => [
                    ['title' => 'Comment-to-DM', 'subtitle' => 'Respond to post interest promptly'],
                    ['title' => 'Lead Collection', 'subtitle' => 'Capture enquiries in direct chat'],
                    ['title' => 'Policy Compliant', 'subtitle' => 'Designed for official Meta APIs'],
                ],
            ],
            'problem_solution' => [
                'section_label' => 'Why Instagram Automation',
                'headline' => 'Respond while audience interest is at its peak.',
                'summary' => 'Comments on reels and product posts arrive around the clock, and manual DM replies often reach interested followers hours too late.',
                'problem_badge' => 'Manual DM Bottlenecks',
                'problem_title' => 'When post comments and DMs are handled manually',
                'solution_title' => 'Timely, policy-compliant conversation workflows',
                'problems' => [
                    'High-intent comments on product posts go unanswered during busy hours.',
                    'Followers lose interest waiting for links, catalogues, or booking details.',
                    'Important buyer enquiries get buried beneath casual reactions in the inbox.',
                ],
                'solutions' => [
                    'Send helpful private replies when followers comment with relevant keywords.',
                    'Answer common product and availability questions naturally inside DMs.',
                    'Capture contact details and route serious enquiries cleanly to your team.',
                ],
            ],
            'spotlights_heading' => 'Designed for authentic social commerce and brand engagement.',
            'spotlights_subheading' => 'Conceptual interface preview illustrating policy-compliant comment-to-DM and lead collection flows.',
            'editorial_spotlights' => [
                [
                    'badge' => 'Comment-to-DM & Lead Capture',
                    'title' => 'Guide interested followers from a post comment into a helpful conversation.',
                    'description' => 'When a customer comments on a post asking for details, send a clear, relevant direct message that shares information and captures their enquiry.',
                    'points' => [
                        'Keyword and intent-aware comment triggers via official messaging APIs',
                        'Structured enquiry collection without leaving the conversation',
                        'Clean handover to your team whenever personal assistance is needed',
                    ],
                    'primary_image' => '/images/products/dark/instagram-automation.svg',
                    'primary_alt' => 'Dark-theme interface preview of Instagram comment-to-DM automation and lead capture.',
                    'secondary_image' => null,
                    'secondary_alt' => null,
                ],
            ],
            'features_heading' => 'Key capabilities in development.',
            'features' => [
                ['title' => 'Comment-to-DM Automation', 'description' => 'Follow up on relevant post and reel comments with helpful private replies.', 'icon' => 'message-circle'],
                ['title' => 'Customer Enquiry Responses', 'description' => 'Answer everyday product, pricing-request, and availability questions promptly.', 'icon' => 'sparkles'],
                ['title' => 'Lead Collection', 'description' => 'Gather customer contact preferences and requirements naturally inside DMs.', 'icon' => 'users'],
                ['title' => 'Conversation Management', 'description' => 'Keep routine replies automated while escalating nuanced chats to your team.', 'icon' => 'user-check'],
            ],
            'demo_meta' => [
                'heading' => 'Preview how a post comment becomes a captured enquiry.',
                'description' => 'Click Start Demo to watch a simulated follower comment trigger a private message and structured lead capture.',
                'console_title' => 'FlowIQ Social DM Preview · Fictional Simulation',
                'console_footer' => 'Conceptual Simulation · Official Messaging Policy Scope',
                'input_label' => 'Fictional Post Comment',
                'output_label' => 'Simulated Private DM Reply',
            ],
            'workflow' => [
                'subtitle' => 'Simple 4-stage flow from public post engagement to private customer conversation',
                'steps' => [
                    ['step' => 1, 'title' => 'Customer Comment', 'subtitle' => 'Follower comments on a product post', 'icon' => 'message-circle'],
                    ['step' => 2, 'title' => 'Relevant Trigger', 'subtitle' => 'Matches approved keyword or enquiry rule', 'icon' => 'sparkles'],
                    ['step' => 3, 'title' => 'Private Reply', 'subtitle' => 'Sends helpful direct message response', 'icon' => 'send'],
                    ['step' => 4, 'title' => 'Lead Capture', 'subtitle' => 'Records customer interest for your team', 'icon' => 'check-circle-2'],
                ],
                'branches' => [
                    ['key' => 'comment_dm', 'label' => 'Comment-to-DM Flow'],
                ],
            ],
            'demo_scenarios' => [
                [
                    'key' => 'comment_dm',
                    'label' => 'Comment-to-DM Preview',
                    'branch_badge' => 'Flow: Comment Trigger → Private DM',
                    'customer_name' => '@aria.designstudio (Fictional)',
                    'customer_org' => 'Product Launch Post Comment',
                    'meta_pills' => ['Comment Trigger', 'Official API Scope', 'Simulated'],
                    'incoming_message' => 'Commented on studio lighting post: "Love this setup! Could you share the catalogue and consultation details?"',
                    'processing_note' => 'Matched enquiry intent on published post · Prepared approved DM welcome card.',
                    'business_action' => 'Initiated private reply with overview link and optional consultation prompt.',
                    'automated_response' => '"Thanks for your comment! Here is our studio lighting overview. Reply with your email or preferred city if you would like our team to prepare a custom quote."',
                    'system_update' => 'Lead Interest Captured · Ready for Team Follow-Up',
                    'final_outcome' => 'Engaged an interested follower promptly and captured a qualified enquiry.',
                ],
            ],
            'use_cases_heading' => 'Built for brands, retail, hospitality, and service businesses.',
            'use_cases' => [
                ['sector' => 'Retail & Consumer Brands', 'icon' => 'shopping-bag', 'description' => 'Share collection links and product answers when followers comment on launches.'],
                ['sector' => 'Studios, Clinics & Salons', 'icon' => 'calendar', 'description' => 'Turn service reel enquiries into structured consultation requests.'],
                ['sector' => 'Creators & Educators', 'icon' => 'book-open', 'description' => 'Deliver resource guides and program overviews automatically via DM.'],
            ],
            'integrations' => [
                ['name' => 'Official Meta Messaging APIs', 'role' => 'Policy-Compliant Comment & DM Events', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'CRM Platforms', 'role' => 'Lead & Contact Synchronization', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Calendar Systems', 'role' => 'Consultation Booking Handoff', 'status' => 'Proposed Integration', 'verified' => false],
                ['name' => 'Support Inbox', 'role' => 'Human Team Escalation', 'status' => 'Proposed Integration', 'verified' => false],
            ],
            'faqs' => [
                ['id' => 'ig-faq-policy', 'question' => 'Does Instagram Automation follow official platform messaging rules?', 'answer' => 'Yes. FlowIQ designs Instagram Automation strictly around capabilities permitted by official Meta Messaging APIs and platform policies—never unauthorized scraping or unsolicited spam.'],
                ['id' => 'ig-faq-status', 'question' => 'What is the current development status of Instagram Automation?', 'answer' => 'Instagram Automation is currently in Concept Preview. Request a demo to explore how conversational social workflows can fit your business.'],
            ],
            'related_products' => $related,
        ]);
    }
}
