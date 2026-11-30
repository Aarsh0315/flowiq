@extends('layouts.admin')

@section('content')
    @php
        $value = static function (string $key) use ($product): string {
            $submitted = old($key, $product->{$key});
            return is_scalar($submitted) ? (string) $submitted : '';
        };
    @endphp
    <div class="max-w-4xl space-y-5">
        <a href="{{ route('admin.products.show', $product) }}" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold admin-btn-secondary"><i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Back to product</a>
        <form method="post" action="{{ route('admin.products.update', $product) }}" class="space-y-5">
            @csrf @method('PATCH')
            <x-admin.card title="Product Content">
                <div class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block min-w-0 text-sm font-semibold">Product name
                            <input name="name" maxlength="160" required value="{{ $value('name') }}" class="admin-input mt-1.5">
                        </label>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold">Product slug</p>
                            <p class="mt-2 break-all font-mono text-xs text-[var(--admin-muted)]">{{ $product->slug }}</p>
                        </div>
                        <label class="block min-w-0 text-sm font-semibold">Development status
                            <select class="admin-input mt-1.5" name="development_status" required>
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($value('development_status') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block min-w-0 text-sm font-semibold">Display order
                            <input type="number" name="display_order" min="0" max="999999" required value="{{ $value('display_order') }}" class="admin-input mt-1.5">
                        </label>
                    </div>
                    <label class="block text-sm font-semibold">Short description
                        <textarea name="short_description" rows="3" maxlength="500" required class="admin-input mt-1.5">{{ $value('short_description') }}</textarea>
                    </label>
                    <label class="block text-sm font-semibold">Detailed description
                        <textarea name="detailed_description" rows="5" maxlength="4000" required class="admin-input mt-1.5">{{ $value('detailed_description') }}</textarea>
                    </label>
                </div>
            </x-admin.card>
            <x-admin.card title="Search Metadata">
                <div class="space-y-4">
                    <label class="block text-sm font-semibold">SEO title
                        <input name="seo_title" maxlength="160" required value="{{ $value('seo_title') }}" class="admin-input mt-1.5">
                    </label>
                    <label class="block text-sm font-semibold">Meta description
                        <textarea name="meta_description" rows="3" maxlength="320" required class="admin-input mt-1.5">{{ $value('meta_description') }}</textarea>
                    </label>
                </div>
            </x-admin.card>
            <button type="submit" class="rounded-xl px-4 py-2.5 text-xs font-semibold admin-btn-primary">Save product</button>
        </form>
    </div>
@endsection
