@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <section aria-label="Product summary" class="admin-kpi-grid">
            <x-admin.stat-card label="Total Products" :value="$summary['total']" icon="boxes" badge="Catalogue" />
            <x-admin.stat-card label="Public Products" :value="$summary['public']" icon="eye" badge="Visible" />
            <x-admin.stat-card label="Hidden Products" :value="$summary['hidden']" icon="eye-off" badge="Internal" />
            <x-admin.stat-card label="Public Featured" :value="$summary['featured']" icon="sparkles" badge="Homepage" />
        </section>

        <x-admin.card title="Product Catalogue" subtitle="Products appear in display order. Lower numbers appear first." :padded="false">
            <form method="get" action="{{ route('admin.products.index') }}" class="space-y-3 border-b border-[var(--admin-line)] p-4 sm:p-6">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                    <label class="block min-w-0 text-xs font-semibold xl:col-span-2">Search
                        <input type="search" name="q" value="{{ $filters['q'] }}" maxlength="120" placeholder="Product name or slug" class="admin-input mt-1">
                    </label>
                    @foreach ([
                        'status' => ['Development status', ['' => 'All statuses'] + $statuses],
                        'visibility' => ['Visibility', ['' => 'All visibility', 'public' => 'Public', 'hidden' => 'Hidden']],
                        'featured' => ['Featured', ['' => 'All products', 'yes' => 'Featured', 'no' => 'Unfeatured']],
                    ] as $key => [$label, $choices])
                        <label class="block min-w-0 text-xs font-semibold">{{ $label }}
                            <select name="{{ $key }}" class="admin-input mt-1">
                                @foreach ($choices as $value => $choice)
                                    <option value="{{ $value }}" @selected($filters[$key] === $value)>{{ $choice }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2">
                        <button class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-primary">Apply filters</button>
                        @if (array_filter($filters))
                            <a href="{{ route('admin.products.index') }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary">Clear filters</a>
                        @endif
                    </div>
                    <p class="text-xs text-[var(--admin-muted)]">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
                </div>
            </form>

            @if ($products->isEmpty())
                <x-admin.empty-state icon="boxes" title="No matching products" description="Change the search or filters to see more products." />
            @else
                <div class="hidden overflow-x-auto md:block" role="region" aria-label="Product table" tabindex="0">
                    <table class="w-full min-w-[42rem] text-left text-xs">
                        <thead class="border-b border-[var(--admin-line)] bg-[var(--admin-subtle)] text-[var(--admin-muted)]">
                            <tr>
                                @foreach (['Product', 'Status', 'Visibility', 'Order', 'Enquiries', 'Demo requests', 'Actions'] as $label)
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-line)]">
                            @foreach ($products as $product)
                                <tr>
                                    <th scope="row" class="max-w-56 px-4 py-3 text-left">
                                        <a href="{{ route('admin.products.show', $product) }}" class="block break-words font-semibold hover:underline">{{ $product->name }}</a>
                                        <span class="block break-all font-normal text-[var(--admin-muted)]">{{ $product->slug }}</span>
                                    </th>
                                    <td class="px-4 py-3">{{ $statuses[$product->development_status] }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-1">
                                            <x-admin.badge :variant="$product->is_visible ? 'pink' : 'neutral'">{{ $product->is_visible ? 'Public' : 'Hidden' }}</x-admin.badge>
                                            @if ($product->is_featured)<x-admin.badge>Featured</x-admin.badge>@endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">{{ $product->display_order }}</td>
                                    <td class="px-4 py-3">{{ $product->enquiries_count }}</td>
                                    <td class="px-4 py-3">{{ $product->demo_requests_count }}</td>
                                    <td class="px-4 py-3"><a href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}" class="rounded-lg px-3 py-1.5 admin-btn-secondary">Edit</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <ul class="divide-y divide-[var(--admin-line)] md:hidden">
                    @foreach ($products as $product)
                        <li class="space-y-2 p-4">
                            <a href="{{ route('admin.products.show', $product) }}" class="block break-words text-sm font-semibold underline">{{ $product->name }}</a>
                            <p class="break-all text-xs text-[var(--admin-muted)]">{{ $product->slug }}</p>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <x-admin.badge :variant="$product->is_visible ? 'pink' : 'neutral'">{{ $product->is_visible ? 'Public' : 'Hidden' }}</x-admin.badge>
                                @if ($product->is_featured)<x-admin.badge>Featured</x-admin.badge>@endif
                                <span>{{ $statuses[$product->development_status] }} · Order {{ $product->display_order }}</span>
                            </div>
                            <p class="text-xs text-[var(--admin-muted)]">{{ $product->enquiries_count }} {{ Str::plural('enquiry', $product->enquiries_count) }} · {{ $product->demo_requests_count }} {{ Str::plural('demo request', $product->demo_requests_count) }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>

        {{ $products->links() }}
    </div>
@endsection
