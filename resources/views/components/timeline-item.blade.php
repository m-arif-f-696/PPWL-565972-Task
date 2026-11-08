@props(['period', 'title', 'subtitle' => null, 'description' => null])

<div class="border-l-2 border-stone-300 pl-5">
  <p class="text-sm text-stone-400">{{ $period }}</p>
  <h3 class="text-lg font-semibold text-stone-900">{{ $title }}</h3>
  @if ($subtitle)
    <p class="text-stone-600">{{ $subtitle }}</p>
  @endif
  @if ($description)
    <p class="text-sm text-stone-500 mt-1">{{ $description }}</p>
  @endif
</div>

