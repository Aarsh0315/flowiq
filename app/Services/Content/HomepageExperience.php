<?php

namespace App\Services\Content;

class HomepageExperience
{
    public const WORKFLOWS = [
        'whatsapp-automation' => [
            'label' => 'WhatsApp',
            'app_icon' => 'whatsapp',
            'sample' => 'Hi, do you have any consultation slots on Friday?',
            'details' => [
                'A fictional customer messages your business on WhatsApp to ask about Friday.',
                'The assistant identifies the consultation request and preferred day.',
                'The sample enquiry is organized for a later follow-up.',
                'The customer receives example time options to review.',
            ],
            'steps' => ['Receive message', 'Understand enquiry', 'Capture interested lead', 'Send booking options'],
            'result' => 'Enquiry logged and booking options shared.',
        ],
        'instagram-automation' => [
            'label' => 'Instagram',
            'app_icon' => 'instagram',
            'sample' => 'Is the linen collection available in rose?',
            'details' => [
                'A fictional shopper comments on a product post.',
                'The assistant connects the comment to the requested color.',
                'A contextual private reply is prepared in the simulation.',
                'Any follow-up interest is recorded only after an example opt-in.',
            ],
            'steps' => ['Receive comment', 'Identify product interest', 'Prepare private reply', 'Capture opt-in interest'],
            'result' => 'A product reply was prepared and interest recorded.',
        ],
        'ai-chatbots-and-assistants' => [
            'label' => 'AI Chatbots',
            'sample' => 'Can I return an item if I bought it online?',
            'details' => [
                'A fictional shopper asks about returns in the website chat.',
                'The assistant looks up the store’s approved returns guidance.',
                'A short, context-specific reply explains the return steps.',
                'The simulation shows the reply in the website conversation.',
            ],
            'steps' => ['Receive website question', 'Find approved guidance', 'Compose answer', 'Reply in chat'],
            'result' => 'The fictional store’s return instructions were shared.',
        ],
        'email-automation' => [
            'label' => 'Email',
            'sample' => 'Could you send a quote for a team workshop?',
            'details' => [
                'A fictional business enquiry appears in a shared inbox.',
                'The assistant groups the request with sales enquiries.',
                'A draft asks for the details needed to prepare a quote.',
                'A team member can review the draft before deciding whether to send it.',
            ],
            'steps' => ['Receive email', 'Classify sales enquiry', 'Draft a response', 'Queue for human review'],
            'result' => 'A quote response draft is ready for your team to review.',
        ],
        'ai-voice-agents' => [
            'label' => 'AI Voice Agents',
            'sample' => 'I’d like to move my appointment to Thursday.',
            'details' => [
                'A fictional caller asks to move an appointment.',
                'The assistant identifies an existing booking and the preferred day.',
                'The scenario checks example availability for Thursday.',
                'The simulation records the proposed time and a summary for the team.',
            ],
            'steps' => ['Receive call', 'Understand request', 'Check available times', 'Summarize conversation'],
            'result' => 'A proposed slot and call summary are ready for follow-up.',
        ],
    ];

    public const APPLICATIONS = [
        ['whatsapp', 'WhatsApp', 'Handle business messages and handovers.', '#28bd70'],
        ['instagram', 'Instagram', 'Organize comments and direct messages.', '#e85994'],
        ['gmail', 'Gmail', 'Triage enquiries and prepare response drafts.', '#ea6458'],
        ['googlesheets', 'Google Sheets', 'Keep a shared record of incoming leads.', '#26a86f'],
        ['googlecalendar', 'Google Calendar', 'Check availability for appointment enquiries.', '#5a94fa'],
        ['openai', 'OpenAI', 'Help interpret and summarize customer requests.', '#8e8e8e'],
        ['googlegemini', 'Gemini', 'Help draft replies from approved context.', '#7c82df'],
        ['slack', 'Slack', 'Notify the right teammate when a request needs review.', '#c65b95'],
        ['shopify', 'Shopify', 'Bring product and order context into a conversation.', '#75a33d'],
        ['hubspot', 'HubSpot', 'Keep lead details alongside follow-up activity.', '#ef785d'],
        ['googledrive', 'Google Drive', 'Reference approved documents when answering questions.', '#2aaa75'],
        ['airtable', 'Airtable', 'Record requests and track their status.', '#d1912d'],
    ];

    public const FAQS = [
        ['question' => 'Can I use FlowIQ products today?', 'answer' => 'The five products are in development. You can explore the concepts and walk through sample workflows on this site.'],
        ['question' => 'Are the workflows using real customer data?', 'answer' => 'The previews use fictional enquiries and outcomes. They never send a message or connect to a live account.'],
        ['question' => 'Can my team review a response before it goes out?', 'answer' => 'Human review is part of the intended design where it matters. The email preview, for example, prepares a draft and leaves the decision to send with your team.'],
        ['question' => 'Are the app integrations available?', 'answer' => 'The ecosystem shows potential connections. Availability and implementation are still to be determined.'],
        ['question' => 'What can I explore in the demo form?', 'answer' => 'You can select a product and preview the information a demo request would collect. The form does not transmit or save your details.'],
    ];
}
