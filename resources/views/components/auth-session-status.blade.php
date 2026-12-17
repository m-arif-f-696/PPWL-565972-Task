@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-ember-soft']) }}>
        {{ $status }}
    </div>
@endif
