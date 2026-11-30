<?php

return [
    'general' => [
        'business_name' => ['Business name', 'text', 'FlowIQ', 80],
        'brand_tagline' => ['Brand tagline', 'text', 'Intelligence in Motion', 120],
        'company_description' => ['Company description', 'textarea', 'Discover intelligent automation solutions designed to simplify customer communication and everyday business operations.', 600],
    ],
    'contact' => [
        'business_email' => ['Business email', 'email', null, 255],
        'phone_number' => ['Phone number', 'tel', null, 32],
        'whatsapp_number' => ['WhatsApp number', 'whatsapp', null, 16],
        'business_address' => ['Business address', 'optional-textarea', null, 350],
    ],
    'social' => [
        'linkedin' => ['LinkedIn', 'url', null, 500],
        'instagram' => ['Instagram', 'url', null, 500],
        'facebook' => ['Facebook', 'url', null, 500],
        'youtube' => ['YouTube', 'url', null, 500],
        'x' => ['X', 'url', null, 500],
        'github' => ['GitHub', 'url', null, 500],
    ],
    'seo' => [
        'seo_title' => ['Default SEO title', 'text', 'FlowIQ — Intelligence in Motion | Automate What Matters', 160],
        'seo_description' => ['Default meta description', 'textarea', 'Discover intelligent automation solutions designed to simplify customer communication and everyday business operations.', 320],
        'social_image' => ['Default social sharing image URL', 'url', null, 500],
    ],
    'content' => [
        'homepage_headline' => ['Homepage headline', 'textarea', "Connect everything.\nAutomate what matters.", 140],
        'homepage_description' => ['Homepage description', 'textarea', 'Intelligent automation designed to simplify customer communication and connect everyday business operations.', 400],
        'about_text' => ['About page text', 'textarea', 'FlowIQ is developing AI and automation products that help businesses answer customer questions, capture enquiries, and keep follow-ups organized.', 800],
        'contact_intro' => ['Contact page introduction', 'textarea', 'Start with the kind of customer request or everyday task you’d like to make easier.', 500],
        'footer_description' => ['Footer description', 'textarea', 'Intelligence in Motion', 240],
        'cta_text' => ['Call-to-action text', 'text', 'Book a Demo', 45],
    ],
    'business' => [
        'business_timezone' => ['Business timezone', 'timezone', 'Asia/Kolkata', 64],
        'lead_currency' => ['Default lead currency', 'currency', null, 3],
        'business_hours' => ['Business hours', 'optional-textarea', null, 240],
    ],
    'email' => [
        'email_customer_ack' => ['Customer acknowledgements', 'boolean', false, null],
        'email_admin_enabled' => ['Administrator email notifications', 'boolean', false, null],
        'email_demo_changes' => ['Demo scheduling, rescheduling and cancellation emails', 'boolean', false, null],
        'email_follow_ups' => ['Follow-up reminder emails', 'boolean', false, null],
        'email_recipients' => ['Administrator email recipients', 'email-list', null, 2600],
    ],
    'notifications' => [
        'notify_enquiries' => ['New contact enquiries', 'boolean', true, null],
        'notify_demos' => ['New demo requests', 'boolean', true, null],
        'notify_upcoming' => ['Upcoming follow-ups', 'boolean', true, null],
        'notify_overdue' => ['Overdue follow-ups', 'boolean', true, null],
    ],
];
