@extends('layouts.app')

@section('content')
    <section
        id="consultation"
        aria-labelledby="legal-page-heading"
        class="py-12 sm:py-16 lg:py-20"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--accent-primary)]">Home</a></li>
                    <li aria-hidden="true"><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                    <li aria-current="page" class="font-semibold text-[var(--text-primary)]">{{ $legal['title'] }}</li>
                </ol>
            </nav>

            {{-- Prominent Draft Preparation Disclosure --}}
            <div class="mb-10 flex items-start gap-3.5 rounded-2xl border border-amber-500/40 bg-amber-500/10 p-5 text-xs leading-relaxed text-[var(--text-primary)] sm:text-sm">
                <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400"></i>
                <div>
                    <p class="font-display font-bold text-amber-800 dark:text-amber-300">
                        Draft Preparation Document — Not Legally Reviewed or Finalized
                    </p>
                    <p class="mt-1 text-[var(--text-secondary)]">
                        This structural pre-launch document is prepared for engineering transparency during website development. It does not represent finalized legal counsel advice or active commercial contracting terms.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                {{-- Sidebar Navigation --}}
                <aside aria-label="Legal & Trust Documents" class="lg:col-span-4">
                    <div class="rounded-2xl p-5 flowiq-card">
                        <p class="font-display text-xs font-bold uppercase tracking-wider text-[var(--text-secondary)]">
                            Legal &amp; Trust Preparation
                        </p>
                        <ul class="mt-3 space-y-1.5 text-sm">
                            @foreach ($allLegalPages as $navItem)
                                @php $isActive = $navItem['slug'] === $legal['slug']; @endphp
                                <li>
                                    <a
                                        href="{{ route('legal.show', $navItem['slug']) }}"
                                        aria-current="{{ $isActive ? 'page' : 'false' }}"
                                        class="block rounded-xl px-3.5 py-2.5 text-xs font-semibold transition-colors {{ $isActive ? 'bg-[var(--bg-badge)] text-[var(--accent-primary)]' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
                                    >
                                        {{ $navItem['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-4 border-t border-[var(--border-subtle)] pt-4 text-xs text-[var(--text-secondary)]">
                            <a href="/fonts/OFL-LICENSES.txt" class="font-semibold text-[var(--accent-primary)] hover:underline">
                                View Raw SIL OFL-1.1 Font Licenses →
                            </a>
                        </div>
                    </div>
                </aside>

                {{-- Document Content --}}
                <article class="rounded-3xl p-7 sm:p-10 lg:col-span-8 flowiq-card">
                    <h1 id="legal-page-heading" class="font-display text-3xl font-bold tracking-tight text-[var(--text-primary)] sm:text-4xl">
                        {{ $legal['title'] }}
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-[var(--text-secondary)]">
                        {{ $legal['summary'] }}
                    </p>

                    <div class="mt-8 space-y-8 border-t border-[var(--border-subtle)] pt-8">
                        @foreach ($legal['sections'] as $sec)
                            <section>
                                <h2 class="font-display text-lg font-bold text-[var(--text-primary)]">
                                    {{ $sec['heading'] }}
                                </h2>
                                <p class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-[var(--text-secondary)]">
                                    {{ $sec['body'] }}
                                </p>
                            </section>
                        @endforeach
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
