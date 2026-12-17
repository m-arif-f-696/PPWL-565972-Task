<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-red-600 border border-transparent rounded-control font-medium text-sm text-white hover:bg-red-500 transition-colors disabled:opacity-50']) }}>
    {{ $slot }}
</button>
