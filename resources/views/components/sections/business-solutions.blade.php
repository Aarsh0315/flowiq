<section id="solutions" class="marketing-section" aria-labelledby="solutions-heading">
    <div class="marketing-wrap">
        <div class="marketing-section-heading marketing-split-heading">
            <div>
                <p class="marketing-kicker">Business solutions</p>
                <h2 id="solutions-heading">From an enquiry<br>to a next step.</h2>
            </div>
            <p class="marketing-lede">Give routine requests a clear path from the first message to the person or action that can help.</p>
        </div>
        <div class="solutions-grid">
            <article class="solution-feature">
                <div class="solution-illustration marketing-dots">
                    <div class="solution-message">
                        <span><i data-lucide="message-square"></i> Customer message</span>
                        <p>Do you offer a trial session for new clients?</p>
                    </div>
                    <span class="solution-bridge" aria-hidden="true"></span>
                    <div class="solution-message solution-message--reply">
                        <span><i data-lucide="check-circle-2"></i> Next step</span>
                        <p>Share trial options and offer a time to talk.</p>
                    </div>
                </div>
                <div class="solution-feature-copy">
                    <h3>Customer communication</h3>
                    <p>Answer routine questions consistently and give your team the context to take over.</p>
                </div>
            </article>
            <div class="solutions-list">
                @foreach ([
                    ['users', 'Lead generation', 'Capture interest and organize the details for a follow-up.'],
                    ['headphones', 'Customer support', 'Answer common questions or route exceptions to your team.'],
                    ['calendar', 'Appointment scheduling', 'Collect availability and suggest a time to confirm.'],
                    ['mail', 'Email management', 'Sort enquiries and prepare drafts for review.'],
                    ['user-check', 'Sales follow-ups', 'Keep the next action visible after a conversation ends.'],
                    ['message-circle', 'Social media engagement', 'Help interested followers continue the conversation.'],
                ] as [$icon, $title, $description])
                    <article>
                        <i data-lucide="{{ $icon }}"></i>
                        <div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
