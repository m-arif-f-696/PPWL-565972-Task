<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-surface border border-white/20 rounded-control font-medium text-sm text-white hover:border-white/45 transition-colors disabled:opacity-50']) }}>
    {{ $slot }}
</button>
