@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
])

@php
    $selected = (string) old($name, $selected);
@endphp

<div class="uk-margin">
    <span class="uk-form-label">{{ $label }}</span>

    @foreach ($options as $optionValue => $optionLabel)
        <label for="{{ $name }}-{{ $optionValue }}" class="uk-margin-right">
            <input
                id="{{ $name }}-{{ $optionValue }}"
                type="radio"
                name="{{ $name }}"
                value="{{ $optionValue }}"
                @checked((string) $optionValue === $selected)
                {{ $attributes->class(['uk-radio', 'uk-form-danger' => $errors->has($name)]) }}
            >
            {{ $optionLabel }}
        </label>
    @endforeach

    @error($name)
        <div class="uk-text-danger" role="alert">
            <strong>{{ $message }}</strong>
        </div>
    @enderror
</div>
