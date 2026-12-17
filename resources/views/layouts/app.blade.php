<!DOCTYPE html>
<html lang="id" class="dark" data-type="software">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <title>@yield('title', 'Portfolio') | Unknown.</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-canvas text-ink min-h-screen flex flex-col selection:bg-white/20 selection:text-white overflow-x-hidden antialiased">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-6 focus:z-50 focus:bg-white focus:text-neutral-950 focus:px-4 focus:py-2 focus:rounded-control focus:text-sm focus:font-medium">
        Lewati ke konten utama
    </a>

    @unless (Route::is('home'))
        @include('partials.navbar')
    @endunless

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
    @yield('scripts')
</body>

</html>
