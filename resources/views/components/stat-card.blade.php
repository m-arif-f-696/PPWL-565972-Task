@props(['label', 'value', 'color' => 'text-stone-900', 'hint' => null])

<div class="border border-stone-200 rounded-lg p-5 bg-white">
  <p class="text-sm text-stone-500">{{ $label }}</p>
  <p class="text-3xl font-bold {{ $color }} mt-1">{{ $value }}</p>
  @if ($hint)
    <p class="text-xs text-stone-400 mt-1">{{ $hint }}</p>
  @endif
</div>

