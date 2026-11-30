@props(['name' => 'FlowIQ'])

<a href="{{ route('home') }}" class="marketing-brand min-w-0" aria-label="{{ $name }} home">
    <svg viewBox="0 0 36 36" width="32" height="32" fill="none" aria-hidden="true">
        <rect width="36" height="36" rx="9" fill="currentColor"/>
        <path d="M9 20a8 8 0 0 1 8-8h9M27 16a8 8 0 0 1-8 8h-9" stroke="var(--brand-cutout)" stroke-width="2" stroke-linecap="round"/>
        <circle cx="18" cy="18" r="2.2" fill="#FFB5C5"/>
    </svg>
    <span class="min-w-0 truncate" title="{{ $name }}">{{ $name }}</span>
</a>
