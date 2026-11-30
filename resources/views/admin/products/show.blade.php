@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"><i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Back to products</a>
            <div class="flex flex-wrap gap-2">
                @if ($product->is_visible && $hasPublicPage)
                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"><i data-lucide="external-link" class="h-3.5 w-3.5"></i> Preview public page</a>
                @endif
                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Edit product</a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="min-w-0 space-y-6 lg:col-span-2">
                <x-admin.card title="Product Details">
                    <h3 class="break-words text-base font-bold">{{ $product->name }}</h3>
                    <p class="mt-1 break-all font-mono text-xs text-[var(--admin-muted)]">{{ $product->slug }}</p>
                    <dl class="mt-4 space-y-4">
                        @foreach (['Development status' => $statuses[$product->development_status], 'Display order' => $product->display_order, 'Short description' => $product->short_description, 'Detailed description' => $product->detailed_description] as $label => $value)
                            <div>
                                <dt class="text-xs font-semibold text-[var(--admin-muted)]">{{ $label }}</dt>
                                <dd class="mt-1 whitespace-pre-wrap break-words text-sm">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </x-admin.card>
                <x-admin.card title="Search Metadata">
                    <dl class="space-y-3">
                        <div><dt class="text-xs font-semibold text-[var(--admin-muted)]">SEO title</dt><dd class="mt-1 break-words text-sm">{{ $product->seo_title }}</dd></div>
                        <div><dt class="text-xs font-semibold text-[var(--admin-muted)]">Meta description</dt><dd class="mt-1 break-words text-sm">{{ $product->meta_description }}</dd></div>
                    </dl>
                </x-admin.card>
            </div>

            <div class="min-w-0 space-y-6">
                <x-admin.card title="Publication">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm font-semibold">Visibility</p>
                            <x-admin.badge :variant="$product->is_visible ? 'pink' : 'neutral'">{{ $product->is_visible ? 'Public' : 'Hidden' }}</x-admin.badge>
                        </div>
                        <p class="text-xs text-[var(--admin-muted)]">{{ $product->is_visible ? 'This product is listed on the public website and available in customer forms.' : 'This product is hidden from the public website and customer forms.' }}</p>
                        @if ($product->is_visible || $hasPublicPage)
                            <form id="product-visibility" method="post" action="{{ route('admin.products.publication', $product) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="is_visible" value="{{ $product->is_visible ? '0' : '1' }}">
                                <button type="submit" data-confirm-form="product-visibility" data-confirm-title="{{ $product->is_visible ? 'Hide this product?' : 'Publish this product?' }}" data-confirm-message="{{ $product->is_visible ? 'The product page and form options will be removed from public access. Historical records will still reference the product.' : 'The product page and customer form options will become publicly available.' }}" data-confirm-action="{{ $product->is_visible ? 'Hide product' : 'Publish product' }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">
                                    {{ $product->is_visible ? 'Hide product' : 'Publish product' }}
                                </button>
                            </form>
                        @endif

                        <div class="space-y-3 border-t border-[var(--admin-line)] pt-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-semibold">Homepage showcase</p>
                                <x-admin.badge>{{ $product->is_featured ? 'Featured' : 'Unfeatured' }}</x-admin.badge>
                            </div>
                            @if (! $product->is_visible)
                                <p class="text-xs text-[var(--admin-muted)]">Featuring takes effect when this product is public.</p>
                            @endif
                            <form id="product-featured" method="post" action="{{ route('admin.products.publication', $product) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="is_featured" value="{{ $product->is_featured ? '0' : '1' }}">
                                <button type="submit" data-confirm-form="product-featured" data-confirm-title="{{ $product->is_featured ? 'Remove this product from the showcase?' : 'Feature this product?' }}" data-confirm-message="This changes where the product appears on the homepage." data-confirm-action="Confirm" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">
                                    {{ $product->is_featured ? 'Remove from showcase' : 'Feature product' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </x-admin.card>
                <x-admin.card title="Product Interest" subtitle="Includes archived customer records.">
                    <dl class="space-y-3 text-sm">
                        @foreach ([
                            ['Contact enquiries', $product->enquiries_count, $product->archived_enquiries_count, 'admin.enquiries.index'],
                            ['Demo requests', $product->demo_requests_count, $product->archived_demo_requests_count, 'admin.demo-requests.index'],
                        ] as [$label, $count, $archived, $route])
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <dt><a class="font-semibold underline" href="{{ route($route, ['product' => $product->slug]) }}">{{ $label }}</a></dt>
                                <dd class="text-right">{{ $count }} total · <a class="underline" href="{{ route($route, ['product' => $product->slug, 'scope' => 'archived']) }}">{{ $archived }} archived</a></dd>
                            </div>
                        @endforeach
                    </dl>
                </x-admin.card>
            </div>
        </div>
    </div>
@endsection
