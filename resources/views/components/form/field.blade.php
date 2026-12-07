@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
])

@php
    $id ??= $name;
@endphp

<div class="uk-margin">
    <label for="{{ $id }}" class="uk-form-label">{{ $label }}</label>
    <input
        id="{{ $id }}"
        type="{{ $type }}"
        name="{{ $name }}"
        {{ $attributes->class(['uk-input', 'uk-form-danger' => $errors->has($name)])->merge([
            'value' => $type === 'password' ? null : old($name),
        ]) }}
    >

    @error($name)
        <span class="uk-text-danger" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>
