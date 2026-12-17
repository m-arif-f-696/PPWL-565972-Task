@props([
    'id' => null,
    'name' => null,
    'value' => '',
    'options' => [],
    'placeholder' => 'Pilih opsi',
    'autoSubmit' => false,
    'compact' => false,
    'align' => 'left',
])

@php
    $normalizedOptions = collect($options)->map(fn ($opt) => [
        'value' => (string) ($opt['value'] ?? ''),
        'label' => (string) ($opt['label'] ?? ''),
    ])->values()->all();

    $initialValue = (string) $value;
@endphp

<div class="relative w-full"
     x-data="{
         open: false,
         selected: @js($initialValue),
         options: @js($normalizedOptions),
         autoSubmit: @js((bool) $autoSubmit),
         get selectedLabel() {
             const found = this.options.find((o) => o.value === String(this.selected));
             return found ? found.label : @js($placeholder);
         },
         pick(val) {
             this.selected = String(val);
             this.open = false;
             this.$dispatch('select-changed', { name: @js($name), value: this.selected });
             this.$nextTick(() => {
                 this.$refs.trigger?.focus();
                 if (this.autoSubmit) {
                     this.$refs.hiddenInput?.form?.submit();
                 }
             });
         }
     }"
     @click.outside="open = false"
     @keydown.escape.window="if (open) { open = false; $nextTick(() => $refs.trigger?.focus()); }">

    @if ($name)
        <input x-ref="hiddenInput" type="hidden" name="{{ $name }}" :value="selected">
    @endif

    <button type="button"
            x-ref="trigger"
            @if ($id) id="{{ $id }}" @endif
            @click="open = !open"
            :aria-expanded="open"
            aria-haspopup="listbox"
            class="w-full {{ $compact ? 'min-h-[40px] py-1.5 px-3 text-xs sm:text-sm' : 'min-h-[44px] py-2 px-3.5 text-sm' }} bg-[#140F0C] border border-white/15 rounded-control text-white flex items-center justify-between gap-2.5 hover:border-white/35 focus:border-white transition-colors">
        <span class="truncate text-left" x-text="selectedLabel"></span>
        <svg class="w-4 h-4 text-white/55 shrink-0 transition-transform duration-150"
             :class="open && 'rotate-180'"
             fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
        </svg>
    </button>

    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         role="listbox"
         class="absolute z-50 mt-1.5 min-w-full w-max max-w-[280px] {{ $align === 'right' ? 'right-0' : 'left-0' }} bg-[#181310] border border-white/15 rounded-[6px] shadow-2xl py-1 max-h-64 overflow-y-auto">
        <template x-for="opt in options" :key="opt.value">
            <button type="button"
                    role="option"
                    :aria-selected="String(selected) === opt.value"
                    @click="pick(opt.value)"
                    :class="String(selected) === opt.value ? 'bg-white/10 text-white font-medium' : 'text-white/75 hover:bg-white/5 hover:text-white'"
                    class="w-full min-h-[38px] px-3.5 py-2 text-left text-sm flex items-center justify-between gap-3 transition-colors">
                <span class="truncate" x-text="opt.label"></span>
                <svg x-show="String(selected) === opt.value"
                     class="w-3.5 h-3.5 text-ember-soft shrink-0"
                     fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                </svg>
            </button>
        </template>
    </div>
</div>
