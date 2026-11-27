@props(['id', 'label', 'field', 'type' => 'text', 'required' => false, 'optional' => false, 'placeholder' => null, 'autocomplete' => null])

<div class="sales-field">
    <label for="{{ $id }}">{{ $label }} @if ($required)<span aria-hidden="true">*</span>@elseif ($optional)<small>Optional</small>@endif</label>
    @php
        $control = new \Illuminate\View\ComponentAttributeBag(array_filter([
            'id' => $id,
            'class' => 'sales-input',
            'data-preview-field' => $field,
            'data-preview-required' => $required ? 'true' : null,
            'aria-required' => $required ? 'true' : null,
            'placeholder' => $placeholder,
            'autocomplete' => $autocomplete,
        ], fn ($value) => $value !== null));
    @endphp
    @if ($type === 'select')
        <select {{ $control->merge($attributes->getAttributes()) }}>{{ $slot }}</select>
    @elseif ($type === 'textarea')
        <textarea {{ $control->merge($attributes->getAttributes()) }} rows="3">{{ $slot }}</textarea>
    @else
        <input type="{{ $type }}" {{ $control->merge($attributes->getAttributes()) }}>
    @endif
</div>
