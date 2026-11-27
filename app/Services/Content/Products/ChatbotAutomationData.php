<?php

namespace App\Services\Content\Products;

class ChatbotAutomationData
{
    public static function getProductDetail(array $base, string $appUrl): array
    {
        $description = 'AI-powered website assistants designed to answer questions, support customers and capture business enquiries.';

        return array_merge($base, [
            'seo' => [
                'title' => 'AI Chatbots — Intelligent Assistance | FlowIQ',
                'description' => $description,
                'canonical' => $appUrl . '/products/' . $base['slug'],
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'hero' => [
                'headline' => 'Intelligent assistance, always within reach.',
                'description' => $description,
            ],
            'features' => [
                ['message-circle', 'Customer assistance', 'Help visitors find answers when they have a question about a product, service or order.'],
                ['book-open', 'Business knowledge responses', 'Use approved policies and guides to keep answers consistent with your business.'],
                ['clipboard-check', 'Lead capture', 'Collect the details your team needs to follow up on an enquiry.'],
                ['user-check', 'Human support handover', 'Hand conversations to your team with the visitor’s question and context.'],
            ],
            'steps' => [
                ['message-square', 'Customer question', 'A visitor asks for help on your site.'],
                ['book-open', 'Knowledge retrieval', 'Find relevant guidance your team has approved.'],
                ['send', 'Intelligent response', 'Share an answer or prepare a handover.'],
            ],
            'prompts' => [
                [
                    'label' => 'Returns',
                    'question' => 'Can I return an item I bought online?',
                    'answer' => 'Yes. You can return unused online purchases within 30 days of delivery. Keep your order number handy to start a return.',
                    'source' => 'Sample returns policy',
                    'outcome' => 'A visitor gets the next step without waiting for support.',
                ],
                [
                    'label' => 'Delivery',
                    'question' => 'How long does standard delivery take?',
                    'answer' => 'Standard delivery usually takes three to five business days after dispatch. The tracking link is in your dispatch email.',
                    'source' => 'Sample delivery guide',
                    'outcome' => 'A visitor knows what to expect and where to look for updates.',
                ],
                [
                    'label' => 'Talk to a person',
                    'question' => 'Can someone help me with a damaged item?',
                    'answer' => 'I’m sorry your item arrived damaged. I’d pass this to the support team with the details you’ve shared so they can review what happened.',
                    'source' => 'Sample support handover guide',
                    'outcome' => 'The visitor’s question is ready for a human handover in the simulation.',
                ],
            ],
        ]);
    }
}
