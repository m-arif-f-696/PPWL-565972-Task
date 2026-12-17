@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-white/85']) }}>
    {{ $value ?? $slot }}
</label>
