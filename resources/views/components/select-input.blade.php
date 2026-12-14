@props([
    'name',
    'id' => null,
    'placeholder' => null,
])

@php
    $inputId = $id ?? $name;
@endphp

<select
    id="{{ $inputId }}"
    name="{{ $name }}"
    {{ $attributes->class([
        'block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body',
        'border-red-500 focus:border-red-500 focus:ring-red-500' => $errors->has($name),
    ]) }}
>
    @if ($placeholder)
        <option value="">{{ $placeholder }}</option>
    @endif

    {{ $slot }}
</select>
