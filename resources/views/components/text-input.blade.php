@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-canvas border border-white/15 text-white placeholder-white/45 rounded-control text-sm px-3.5 py-2.5 min-h-[44px] focus:border-white focus:ring-1 focus:ring-white disabled:opacity-50']) }}>
