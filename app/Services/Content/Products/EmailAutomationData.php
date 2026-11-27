<?php

namespace App\Services\Content\Products;

class EmailAutomationData
{
    public static function getProductDetail(array $base, string $appUrl): array
    {
        $description = 'Intelligent email automation designed to organize incoming messages, simplify repetitive communication and support timely business follow-ups.';

        return array_merge($base, [
            'seo' => [
                'title' => 'Email Automation — Less Inbox Work | FlowIQ',
                'description' => $description,
                'canonical' => $appUrl . '/products/' . $base['slug'],
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'hero' => ['headline' => 'Less inbox work. More meaningful business.', 'description' => $description],
            'features' => [
                ['layers', 'Intelligent email classification', 'Group similar enquiries so the right team can see what needs attention.'],
                ['sparkles', 'AI-assisted response drafting', 'Prepare a first draft using the context from the message and your approved guidance.'],
                ['clock', 'Automated follow-up assistance', 'Surface unanswered threads and suggest a next step for your team.'],
                ['user-check', 'Email routing and human approval', 'Route drafts for review so a person can edit and decide when to send.'],
            ],
            'steps' => [
                ['mail', 'Incoming email', 'A customer asks for a quote.'],
                ['book-open', 'Understand request', 'Identify the items and quantities.'],
                ['layers', 'Classify enquiry', 'Tag the message as a sales enquiry.'],
                ['sparkles', 'Draft response', 'Prepare a reply using the details provided.'],
                ['user-check', 'Human review', 'Route the draft to the sales team.'],
            ],
            'scenario' => [
                'sender' => 'Avery Morgan',
                'company' => 'Studio Alder',
                'subject' => 'Quote for 24 desk lamps',
                'message' => 'Hi, could you share a quote for 24 Arc desk lamps in matte sand? We’re furnishing a new studio and would like to know the lead time.',
                'draft' => 'Hi Avery, thanks for reaching out. I’ve noted 24 Arc desk lamps in matte sand. Could you share your delivery postcode and target date? Our team can use those details to prepare an accurate quote and confirm lead time.',
            ],
            'integrations' => [
                ['name' => 'Gmail', 'asset' => 'gmail', 'icon' => 'mail', 'role' => 'Shared inbox triage and reply drafts.'],
                ['name' => 'Microsoft Outlook', 'asset' => null, 'icon' => 'mail', 'role' => 'Enquiry routing and draft review.'],
                ['name' => 'Google Sheets', 'asset' => 'googlesheets', 'icon' => 'file-spreadsheet', 'role' => 'Shared enquiry and follow-up tracking.'],
                ['name' => 'Google Calendar', 'asset' => 'googlecalendar', 'icon' => 'calendar', 'role' => 'Scheduling context for follow-ups.'],
                ['name' => 'CRM applications', 'asset' => null, 'icon' => 'users', 'role' => 'Lead records and ownership.'],
                ['name' => 'AI assistants', 'asset' => null, 'icon' => 'bot', 'role' => 'Classification and draft assistance.'],
            ],
            'use_cases' => [
                ['Sales teams', 'Spot quote requests and prepare follow-ups with the information already supplied.'],
                ['Customer support teams', 'Separate questions about orders, returns and accounts so each reaches the right team.'],
                ['E-commerce businesses', 'Group delivery enquiries and draft replies using approved store guidance.'],
                ['Professional service providers', 'Organize new client enquiries and highlight messages that need a personal response.'],
                ['Recruitment and HR teams', 'Group candidate enquiries and prepare routine updates for review.'],
            ],
            'faqs' => [
                ['question' => 'What is intelligent email automation?', 'answer' => 'It is a FlowIQ product concept for organizing inboxes, preparing responses, and helping teams track follow-ups.'],
                ['question' => 'Can it organize incoming emails?', 'answer' => 'The concept is designed to group incoming messages by topic and help route them to the right team.'],
                ['question' => 'Can it prepare email responses?', 'answer' => 'Drafting is an intended capability. The simulated reply uses the fictional customer’s request as context.'],
                ['question' => 'Can a human review messages before sending?', 'answer' => 'Yes. The intended workflow gives a reviewer the draft and original message so they can edit or decide what to send.'],
                ['question' => 'Is the product currently available?', 'answer' => 'Email Automation is a concept preview. The simulation uses fictional data, and live inbox connections and booking are pending.'],
            ],
        ]);
    }
}
