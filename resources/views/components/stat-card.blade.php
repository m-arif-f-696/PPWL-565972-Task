@props(['label', 'value', 'color' => 'text-white', 'hint' => null])

<div class="border border-white/10 rounded-card p-5 bg-surface">
    <p class="text-xs text-white/60">{{ $label }}</p>
    <p class="text-3xl font-medium tracking-tight tabular-nums {{ $color }} mt-2">{{ $value }}</p>
    @if ($hint)
        <p class="text-xs text-white/50 mt-1.5">{{ $hint }}</p>
    @endif
</div>
