@props(['title', 'id', 'description'])

<div class="sales-panel">
    <div class="sales-panel-heading">
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <p>{{ $description }}</p>
    </div>
    <form id="{{ $id }}" aria-labelledby="{{ $id }}-title" data-consultation-preview-form novalidate {{ $attributes }}>
        {{ $slot }}
    </form>
</div>
