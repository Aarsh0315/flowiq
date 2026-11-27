@props(['current', 'parent' => 'Home', 'parentUrl' => null])

<nav class="product-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ $parentUrl ?? route('home') }}">{{ $parent }}</a>
    <i data-lucide="chevron-right" aria-hidden="true"></i>
    <span aria-current="page">{{ $current }}</span>
</nav>
