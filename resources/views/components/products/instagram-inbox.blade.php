@props(['scenario', 'interactive' => false])

<article class="ig-inbox" aria-label="Fictional direct message draft">
    <header><i data-lucide="send"></i><div><strong>Direct message</strong><small>{{ $scenario['commenter'] }}</small></div></header>
    @if ($interactive)
        <p data-ig-empty>Reply draft will appear here.</p>
        <div class="ig-typing" data-ig-typing hidden aria-label="Preparing a reply"><span></span><span></span><span></span></div>
    @endif
    <div class="ig-draft" @if ($interactive) data-ig-reply hidden @endif>
        <span>Reply draft</span>
        <p>{{ $scenario['reply'] }}</p>
    </div>
</article>
