@props(['name', 'label', 'type' => 'text', 'value' => null, 'placeholder' => null, 'wrapperClass' => ''])

<div class="flex flex-col gap-2 {{ $wrapperClass }}">
    <label for="{{ $name }}" class="label-caps text-on-surface-variant">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" {{ $attributes->merge(['class' => 'field-line']) }}>
    @error($name)
        <p class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>
