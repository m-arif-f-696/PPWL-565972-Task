<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Unknown.') }} | Akun</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-canvas text-ink min-h-screen flex flex-col antialiased selection:bg-white/20 selection:text-white relative overflow-x-hidden">
    @include('partials.hero-backdrop')

    <header class="relative z-10 border-b border-white/10">
        <div class="w-full px-6 py-5 sm:px-8 md:px-12 lg:px-14 flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 min-h-[44px] text-lg font-normal tracking-[-0.01em] text-white">
                <svg class="w-7 h-7 text-white" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <rect x="2" y="2" width="10" height="10" rx="2" fill="currentColor" fill-opacity="0.9"/>
                    <rect x="16" y="2" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.5" stroke-width="1.5"/>
                    <rect x="2" y="16" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.5" stroke-width="1.5"/>
                    <rect x="16" y="16" width="10" height="10" rx="2" fill="#E04F1F"/>
                </svg>
                <span>Unknown.</span>
            </a>
            <a href="{{ route('home') }}" class="text-sm text-white/75 hover:text-white transition-colors min-h-[44px] inline-flex items-center">
                Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="relative z-10 flex-1 flex flex-col justify-center items-center px-6 py-12">
        <div class="w-full sm:max-w-md bg-[#16110E]/95 border border-white/15 rounded-card p-6 sm:p-8 shadow-2xl">
            <div class="mb-6 pb-4 border-b border-white/10">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Autentikasi</p>
                <h1 class="text-2xl font-normal tracking-tight text-white mt-1">Akses Pengelolaan Portfolio</h1>
            </div>
            {{ $slot }}
        </div>
    </main>
</body>

</html>
