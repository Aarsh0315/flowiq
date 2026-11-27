<?php

namespace App\Services\Content\Products;

class VoiceAutomationData
{
    public static function getProductDetail(array $base, string $appUrl): array
    {
        $description = 'AI-powered voice assistants designed to handle routine business calls, understand customer enquiries and support meaningful conversations.';

        return array_merge($base, [
            'seo' => [
                'title' => 'AI Voice Agents — Intelligent Conversations | FlowIQ',
                'description' => $description,
                'canonical' => $appUrl . '/products/' . $base['slug'],
                'og_type' => 'website',
                'site_name' => 'FlowIQ',
            ],
            'hero' => ['headline' => 'Intelligent conversations. Beyond the screen.', 'description' => $description],
            'features' => [
                ['phone-call', 'Intelligent inbound call assistance', 'Help greet callers and handle routine enquiries about services, hours or appointments.'],
                ['message-circle', 'Natural conversational interactions', 'Respond to what the caller says and ask a short follow-up when more detail is needed.'],
                ['calendar', 'Appointment and enquiry capture', 'Gather the reason for a call and the caller’s preferred day or time.'],
                ['user-check', 'Human call handover and follow-up', 'Give your team the context to take over or confirm a next step.'],
            ],
            'steps' => [
                ['phone-call', 'Incoming call', 'Greet the caller.'],
                ['message-square', 'Understand request', 'Recognize the appointment enquiry.'],
                ['calendar', 'Collect details', 'Ask for a preferred time.'],
                ['clipboard-check', 'Prepare business action', 'Organize a request for review.'],
                ['user-check', 'Human follow-up', 'Leave confirmation with the team.'],
            ],
            'transcript' => [
                ['assistant', 'Thanks for calling Cedar Lane Studio. How can I help?'],
                ['customer', 'Hi, I’d like to book a design consultation.'],
                ['assistant', 'Of course. What day or time works best for you?'],
                ['customer', 'Thursday after 2 pm would be ideal.'],
                ['assistant', 'I’ve noted Thursday after 2 pm. Our team will review your request and confirm a time.'],
            ],
            'integrations' => [
                ['name' => 'Business phone systems', 'asset' => null, 'icon' => 'phone-call', 'role' => 'Incoming call routing and handover.'],
                ['name' => 'Google Calendar', 'asset' => 'googlecalendar', 'icon' => 'calendar', 'role' => 'Availability context for appointment enquiries.'],
                ['name' => 'Google Sheets', 'asset' => 'googlesheets', 'icon' => 'file-spreadsheet', 'role' => 'Shared tracking of requests and follow-ups.'],
                ['name' => 'CRM applications', 'asset' => null, 'icon' => 'users', 'role' => 'Lead records and call context.'],
                ['name' => 'AI assistants', 'asset' => null, 'icon' => 'bot', 'role' => 'Understanding enquiries and preparing summaries.'],
                ['name' => 'Customer support platforms', 'asset' => null, 'icon' => 'headphones', 'role' => 'Human handover and case ownership.'],
            ],
            'use_cases' => [
                ['Clinics and appointment-based businesses', 'Collect routine appointment preferences for staff to confirm.'],
                ['Hotels and hospitality businesses', 'Gather the details of a booking enquiry or route a guest’s request.'],
                ['Real estate businesses', 'Capture viewing preferences and share them with the property team.'],
                ['Professional service providers', 'Record the reason for a call and a suitable time for a consultation.'],
                ['Customer support teams', 'Summarize routine calls and flag questions that need a person.'],
            ],
            'faqs' => [
                ['question' => 'What is an AI Voice Agent?', 'answer' => 'It is a voice assistant concept designed to understand spoken enquiries, guide a conversation, and summarize next steps.'],
                ['question' => 'Can it handle incoming business calls?', 'answer' => 'Inbound call assistance is an intended capability. The preview uses a fictional transcript and simulated call states.'],
                ['question' => 'Can it collect appointment enquiries?', 'answer' => 'The concept can illustrate collecting a preferred time and preparing the request for your team to confirm.'],
                ['question' => 'Can a human take over a conversation?', 'answer' => 'Human handover and follow-up are intended capabilities. The goal is to give your team the context to continue the conversation.'],
                ['question' => 'Is the product currently available?', 'answer' => 'AI Voice Agents is a concept preview. Live calls and voice integrations are still pending.'],
            ],
        ]);
    }
}
