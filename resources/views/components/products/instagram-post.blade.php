@props(['scenario', 'interactive' => false])

<article class="ig-post" aria-label="Fictional Instagram post">
    <header>
        <span class="ig-avatar">S</span>
        <div><strong>Studio Vale</strong><small>Fictional brand</small></div>
        <img src="{{ asset('images/ecosystem/instagram.svg') }}" width="20" height="20" alt="Instagram">
    </header>
    <div class="ig-post-art">
        <span>Studio Vale<br><strong>The Arc lamp</strong></span>
        <svg viewBox="0 0 300 200" role="img" aria-label="Illustration of a matte sand Arc lamp">
            <ellipse cx="189" cy="167" rx="75" ry="12" fill="#694c61" opacity=".2"/>
            <path d="M195 159v-82c0-48-63-53-82-11" fill="none" stroke="#4a373f" stroke-width="8" stroke-linecap="round"/>
            <path d="M87 96a29 29 0 0 1 55 0v5H87z" fill="#f3d1b8" stroke="#4a373f" stroke-width="3"/>
            <ellipse cx="195" cy="162" rx="29" ry="8" fill="#4a373f"/>
            <path d="m92 102-17 49h80l-17-49" fill="#fff1d1" opacity=".35"/>
        </svg>
    </div>
    <div class="ig-post-caption">Meet Arc, a softer light for everyday spaces.</div>
    <div class="ig-comment" @if ($interactive) data-ig-comment hidden @endif>
        <i data-lucide="message-circle"></i><p><strong>{{ $scenario['commenter'] }}</strong> {{ $scenario['comment'] }}</p>
    </div>
</article>
