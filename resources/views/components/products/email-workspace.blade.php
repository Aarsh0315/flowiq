@props(['scenario', 'interactive' => false])

<div class="em-workspace">
    <div class="em-workspace-bar"><i data-lucide="mail"></i><strong>Shared inbox</strong><span>Studio Vale</span></div>
    <div class="em-workspace-grid">
        <div class="em-inbox" aria-label="Fictional inbox">
            <p>Incoming</p>
            <div class="em-inbox-row em-inbox-selected" @if ($interactive) data-em-incoming hidden @endif>
                <strong>{{ $scenario['sender'] }}</strong><span>{{ $scenario['subject'] }}</span>
            </div>
            <div class="em-inbox-row"><strong>Jordan Ellis</strong><span>Invoice copy</span></div>
            <div class="em-inbox-row"><strong>Sam Patel</strong><span>Delivery update</span></div>
        </div>
        <article class="em-reading" aria-label="Selected email and reply draft">
            @if ($interactive)
                <p data-em-empty>Waiting for the sample enquiry.</p>
            @endif
            <div @if ($interactive) data-em-message hidden @endif>
                <div class="em-message-head">
                    <div><strong>{{ $scenario['subject'] }}</strong><small>{{ $scenario['sender'] }} · {{ $scenario['company'] }}</small></div>
                    <span class="em-label" @if ($interactive) data-em-classification hidden @endif>Sales enquiry</span>
                </div>
                <p class="em-message">{{ $scenario['message'] }}</p>
            </div>
            @if ($interactive)
                <p class="em-drafting" data-em-drafting hidden><i data-lucide="sparkles"></i><span>Preparing suggested reply</span><span class="em-dots" aria-hidden="true">•••</span></p>
            @endif
            <div class="em-draft" @if ($interactive) data-em-draft hidden @endif>
                <span><i data-lucide="file-text"></i> Suggested reply</span>
                <p>{{ $scenario['draft'] }}</p>
            </div>
            <p class="em-review" @if ($interactive) data-em-review hidden @endif><i data-lucide="user-check"></i> Awaiting human approval</p>
        </article>
    </div>
</div>
