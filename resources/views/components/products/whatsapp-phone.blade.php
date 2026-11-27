@props(['scenario', 'interactive' => false])

<div class="wa-phone">
    <div class="wa-phone-top" aria-hidden="true">
        <span>9:41</span><span class="wa-phone-camera"></span><i data-lucide="activity"></i>
    </div>
    <div class="wa-phone-contact">
        <span class="wa-phone-avatar" aria-hidden="true">AM</span>
        <div><strong>{{ $scenario['customer_name'] }}</strong><span>{{ $scenario['customer_org'] }}</span></div>
        <img src="{{ asset('images/ecosystem/whatsapp.svg') }}" width="24" height="24" alt="WhatsApp">
    </div>
    <div class="wa-chat">
        <p class="wa-chat-day">Today</p>
        <div class="wa-chat-message">
            <p>{{ $scenario['incoming_message'] }}</p><span>9:41</span>
        </div>
        @if ($interactive)
            <p data-chat-processing class="wa-chat-processing hidden"><i data-lucide="sparkles"></i> <span>{{ $scenario['processing_note'] }}</span></p>
        @endif
        <div data-chat-reply @class(['wa-chat-message wa-chat-message--reply', 'hidden' => $interactive])>
            <p>{{ $scenario['automated_response'] }}</p><span>9:42 <i data-lucide="check-circle-2"></i></span>
        </div>
        @if (! $interactive)
            <div class="wa-chat-message wa-chat-message--last"><p>Afternoon would be great.</p><span>9:42</span></div>
        @endif
    </div>
</div>
