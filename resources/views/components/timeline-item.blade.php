@props(['period', 'title', 'subtitle' => null, 'description' => null])

<article class="relative pl-6 pb-8 last:pb-0 border-l border-white/15">
    <span class="absolute -left-[4.5px] top-2 w-2 h-2 rounded-[2px] bg-ember-soft" aria-hidden="true"></span>
    <p class="font-mono text-xs text-ember-soft">{{ $period }}</p>
    <h2 class="text-xl font-normal tracking-tight text-white mt-1">{{ $title }}</h2>
    @if ($subtitle)
        <p class="text-sm text-white/70 mt-0.5">{{ $subtitle }}</p>
    @endif
    @if ($description)
        <p class="text-sm text-white/60 mt-3 leading-relaxed max-w-2xl">{{ $description }}</p>
    @endif
</article>
