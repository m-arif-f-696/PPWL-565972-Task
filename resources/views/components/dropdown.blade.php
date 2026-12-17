@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1.5 bg-[#181310]'])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

$widthClass = match ($width) {
    '40' => 'w-40',
    '44' => 'w-44',
    '48' => 'w-48',
    '56' => 'w-56',
    'full' => 'w-full',
    default => $width,
};
@endphp

<div class="relative inline-block text-left"
     x-data="{ open: false }"
     @click.outside="open = false"
     @keydown.escape.window="if (open) { open = false; $nextTick(() => $refs.trigger?.querySelector('button,a')?.focus()); }"
     @close.stop="open = false">
    <div x-ref="trigger" @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute z-50 mt-2 {{ $widthClass }} rounded-[6px] shadow-2xl {{ $alignmentClasses }}"
         @click="open = false">
        <div class="rounded-[6px] border border-white/15 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
