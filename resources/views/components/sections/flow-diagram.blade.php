@props(['steps', 'icon' => 'message-circle', 'compact' => false])

<div @class(['example-flow marketing-dots', 'example-flow--compact' => $compact])>
    @unless ($compact)
        <p class="marketing-kicker">Sample workflow</p>
    @endunless
    <ol role="list" aria-label="Workflow steps">
        @foreach ($steps as $step)
            <li>
                <span class="example-flow-icon" aria-hidden="true">
                    <i data-lucide="{{ $loop->first ? $icon : ($loop->last ? 'check-circle-2' : 'workflow') }}"></i>
                </span>
                <span>{{ $step }}</span>
            </li>
        @endforeach
    </ol>
</div>
