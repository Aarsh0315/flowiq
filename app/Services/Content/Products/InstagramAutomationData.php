<?php

namespace App\Services\Content\Products;

class InstagramAutomationData
{
    public static function getProductDetail(array $base, string $appUrl): array
    {
        $description = 'Intelligent Instagram automation designed to simplify customer interactions, capture enquiries and support meaningful conversations.';

        return array_merge($base, [
            'seo' => [
                'title' => 'Instagram Automation — Turn Engagement into Opportunities | FlowIQ',
                'description' => $description,
                'canonical' => $appUrl . '/products/instagram-automation',
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'hero' => [
                'headline' => 'Turn engagement into opportunities.',
                'description' => $description,
            ],
            'features' => [
                ['message-circle', 'Comment-to-DM automation', 'Prepare relevant private replies for eligible comments that ask about a product or service.'],
                ['sparkles', 'Intelligent direct message assistance', 'Help respond to common questions about availability, pricing or product details.'],
                ['clipboard-check', 'Lead capture and qualification', 'Gather the enquiry details your team needs to prioritize and follow up.'],
                ['user-check', 'Customer engagement and human handover', 'Give a teammate the context to take over when a conversation needs personal attention.'],
            ],
            'steps' => [
                ['message-circle', 'New comment', 'A shopper asks about a lamp finish.'],
                ['sparkles', 'Understand interest', 'Identify the product and requested finish.'],
                ['send', 'Prepare DM', 'Draft a helpful private reply.'],
                ['clipboard-check', 'Capture enquiry', 'Record the interest for team follow-up.'],
            ],
            'scenario' => [
                'commenter' => 'Avery M.',
                'comment' => 'Does the Arc lamp come in a matte finish?',
                'reply' => 'Thanks for asking, Avery! The Arc lamp comes in matte sand and charcoal. Which finish would you like to see?',
                'outcome' => 'Enquiry captured. Avery’s interest in a matte Arc lamp is ready for the team to follow up.',
            ],
            'integrations' => [
                ['asset' => 'instagram', 'name' => 'Instagram', 'icon' => 'message-circle', 'role' => 'Eligible comments and private replies.'],
                ['asset' => 'googlesheets', 'name' => 'Google Sheets', 'icon' => 'file-spreadsheet', 'role' => 'Shared enquiry tracking.'],
                ['asset' => 'gmail', 'name' => 'Gmail', 'icon' => 'mail', 'role' => 'Internal follow-up drafts.'],
                ['asset' => null, 'name' => 'CRM applications', 'icon' => 'users', 'role' => 'Lead records and ownership.'],
                ['asset' => null, 'name' => 'AI assistants', 'icon' => 'bot', 'role' => 'Intent recognition and draft replies.'],
            ],
            'use_cases' => [
                ['Content creators', 'Share a resource or programme overview when followers ask for details.'],
                ['E-commerce brands', 'Answer questions about product variants during a collection launch.'],
                ['Marketing agencies', 'Group campaign enquiries and hand qualified interest to the client team.'],
                ['Local businesses', 'Respond when someone asks about a menu, opening hours or availability.'],
                ['Professional service providers', 'Collect the context needed for a consultation follow-up.'],
            ],
            'faqs' => [
                ['question' => 'What is Instagram Automation?', 'answer' => 'It is a FlowIQ product concept for responding to Instagram enquiries and organizing next steps for your team.'],
                ['question' => 'How could comment-to-DM automation work?', 'answer' => 'An eligible comment could trigger a relevant private reply if the account, permissions and interaction meet Instagram’s messaging rules.'],
                ['question' => 'Can businesses manage customer enquiries?', 'answer' => 'The concept is designed to organize enquiry details and keep the context available for follow-up.'],
                ['question' => 'Can a human take over?', 'answer' => 'Human handover is an intended capability. The team would receive context to continue the conversation.'],
                ['question' => 'Is the product currently available?', 'answer' => 'Instagram Automation is a concept preview. The example on this page uses fictional data, and live integrations and booking are still pending.'],
            ],
        ]);
    }
}
