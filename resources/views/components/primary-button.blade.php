<button {{ $attributes->merge(['type' => 'submit', 'class' => 'hero-cta inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm font-medium disabled:opacity-50']) }}>
    {{ $slot }}
</button>
