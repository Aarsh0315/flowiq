<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Publicly Enabled FlowIQ Products
    |--------------------------------------------------------------------------
    |
    | Controls which products from FlowIQ's internal catalogue are publicly
    | visible across navigation, the homepage, /products, /book-demo, related
    | products, sitemap.xml, and /products/{slug}. Hidden products remain
    | preserved internally for future milestones and return 404 publicly.
    |
    */
    'public_slugs' => [
        'whatsapp-automation',
        'instagram-automation',
        'ai-chatbots-and-assistants',
        'email-automation',
        'ai-voice-agents',
    ],
];
