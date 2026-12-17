<!DOCTYPE html>
<html lang="id" class="dark" data-type="software">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Console') | Unknown.</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0D0A08] text-ink min-h-screen antialiased selection:bg-white/20 selection:text-white overflow-x-hidden"
      x-data="{ collapsed: false, mobileOpen: false }"
      @keydown.escape.window="if (mobileOpen) { mobileOpen = false; $nextTick(() => $refs.mobileMenuBtn?.focus()); }">
    <a href="#admin-main"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-white focus:text-neutral-950 focus:px-4 focus:py-2 focus:rounded-control focus:text-sm focus:font-medium">
        Lewati ke konten utama
    </a>

    @php
        $unreadCount = 0;
        if (Auth::check() && Auth::user()->role === 'admin') {
            $unreadCount = \App\Models\Contact::where('is_read', false)->count();
        }
    @endphp

    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="mobileOpen"
             x-cloak
             x-transition.opacity
             @click="mobileOpen = false; $nextTick(() => $refs.mobileMenuBtn?.focus())"
             class="fixed inset-0 z-40 bg-black/75 lg:hidden"
             aria-hidden="true"></div>

        {{-- Left Sidebar Navigation Rail --}}
        <aside :class="[
                    collapsed ? 'lg:w-[76px]' : 'lg:w-64',
                    mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
                ]"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-[#110D0A] border-r border-white/10 flex flex-col transition-all duration-200 lg:sticky lg:top-0 lg:h-screen shrink-0">
            {{-- Brand + Collapse Toggle --}}
            <div :class="collapsed ? 'lg:justify-center lg:px-2' : 'justify-between px-4'"
                 class="h-16 border-b border-white/10 flex items-center gap-2">
                <a href="{{ route('home') }}"
                   :class="collapsed && 'lg:hidden'"
                   class="inline-flex items-center gap-2.5 min-h-[44px] text-white overflow-hidden">
                    <svg class="w-6 h-6 shrink-0 text-white" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <rect x="2" y="2" width="10" height="10" rx="2" fill="currentColor" fill-opacity="0.92"/>
                        <rect x="16" y="2" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5"/>
                        <rect x="2" y="16" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5"/>
                        <rect x="16" y="16" width="10" height="10" rx="2" fill="#E04F1F"/>
                    </svg>
                    <span class="text-base font-medium tracking-tight truncate">Unknown.</span>
                </a>

                <button type="button"
                        @click="collapsed = !collapsed"
                        :aria-expanded="!collapsed"
                        aria-label="Perkecil atau lebarkan sidebar"
                        class="hidden lg:inline-flex items-center justify-center min-h-[40px] min-w-[40px] rounded-control text-white/65 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4 transition-transform" :class="collapsed && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <button type="button"
                        @click="mobileOpen = false; $nextTick(() => $refs.mobileMenuBtn?.focus())"
                        aria-label="Tutup menu sidebar"
                        class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-control text-white/70 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Sidebar Navigation Groups --}}
            <nav aria-label="Navigasi console" class="flex-1 overflow-y-auto px-3 py-5 space-y-5">
                @if (Auth::user()?->role === 'admin')
                    <div x-data="{ groupOpen: true }" class="space-y-1">
                        <button type="button"
                                x-show="!collapsed"
                                @click="groupOpen = !groupOpen"
                                :aria-expanded="groupOpen"
                                class="w-full px-3 pb-1 flex items-center justify-between font-mono text-[11px] text-white/45 hover:text-white/75 uppercase tracking-wider transition-colors">
                            <span>Workspace</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="!groupOpen && '-rotate-90'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div x-show="collapsed || groupOpen" class="space-y-1">
                            @if (Auth::user()?->role === 'admin')
                                <a href="{{ route('dashboard.index') }}"
                                title="Dashboard"
                                :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                                class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('dashboard.index') ? 'bg-white/10 text-white font-medium' : 'text-white/65 hover:text-white hover:bg-white/5' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ Route::is('dashboard.index') ? 'text-ember-soft' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z"/>
                                    </svg>
                                    <span x-show="!collapsed" class="truncate">Overview</span>
                                </a>
                            @endif

                            <a href="{{ route('projects.create') }}"
                            title="Tambah Proyek"
                            :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                            class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('projects.create') ? 'bg-white/10 text-white font-medium' : 'text-white/65 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0 {{ Route::is('projects.create') ? 'text-ember-soft' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                <span x-show="!collapsed" class="truncate">Tambah Proyek</span>
                            </a>

                            @if (Auth::user()?->role === 'admin')
                                <a href="{{ route('dashboard.skills.index') }}"
                                title="Kelola Skills"
                                :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                                class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('dashboard.skills.*') ? 'bg-white/10 text-white font-medium' : 'text-white/65 hover:text-white hover:bg-white/5' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ Route::is('dashboard.skills.*') ? 'text-ember-soft' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 10.5 6.75l4.5 4.5 5.25-6M3.75 19.5h16.5"/>
                                    </svg>
                                    <span x-show="!collapsed" class="truncate">Skills</span>
                                </a>

                                <a href="{{ route('dashboard.experiences.index') }}"
                                title="Kelola Experience"
                                :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                                class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('dashboard.experiences.*') ? 'bg-white/10 text-white font-medium' : 'text-white/65 hover:text-white hover:bg-white/5' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ Route::is('dashboard.experiences.*') ? 'text-ember-soft' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 23.978 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                    <span x-show="!collapsed" class="truncate">Experience</span>
                                </a>

                                <a href="{{ route('dashboard.categories.index') }}"
                                title="Kelola Kategori"
                                :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                                class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('dashboard.categories.*') ? 'bg-white/10 text-white font-medium' : 'text-white/65 hover:text-white hover:bg-white/5' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ Route::is('dashboard.categories.*') ? 'text-ember-soft' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/>
                                    </svg>
                                    <span x-show="!collapsed" class="truncate">Kategori</span>
                                </a>

                                <a href="{{ route('dashboard.contacts.index') }}"
                                title="Pesan Masuk"
                                :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 justify-between gap-2'"
                                class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('dashboard.contacts.*') ? 'bg-white/10 text-white font-medium' : 'text-white/65 hover:text-white hover:bg-white/5' }}">
                                    <span class="flex items-center min-w-0" :class="collapsed ? 'justify-center' : 'gap-3'">
                                        <svg class="w-4 h-4 shrink-0 {{ Route::is('dashboard.contacts.*') ? 'text-ember-soft' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-9.75 6.75L2.25 6.75"/>
                                        </svg>
                                        <span x-show="!collapsed" class="truncate">Pesan Masuk</span>
                                    </span>
                                    @if ($unreadCount > 0)
                                        <span x-show="!collapsed" class="font-mono text-[11px] bg-ember text-white px-1.5 py-0.5 rounded-[4px]">{{ $unreadCount }}</span>
                                    @endif
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <div x-data="{ groupOpen: true }" class="space-y-1">
                    <button type="button"
                            x-show="!collapsed"
                            @click="groupOpen = !groupOpen"
                            :aria-expanded="groupOpen"
                            class="w-full px-3 pb-1 flex items-center justify-between font-mono text-[11px] text-white/45 hover:text-white/75 uppercase tracking-wider transition-colors">
                        <span>Portfolio Publik</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="!groupOpen && '-rotate-90'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    <div x-show="collapsed || groupOpen" class="space-y-1">
                        <a href="{{ route('home') }}"
                           title="Beranda Publik"
                           :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                           class="min-h-[44px] rounded-control flex items-center text-sm text-white/65 hover:text-white hover:bg-white/5 transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.125 1.125 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Beranda</span>
                        </a>

                        <a href="{{ route('projects.index') }}"
                           title="Proyek Publik"
                           :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                           class="min-h-[44px] rounded-control flex items-center text-sm text-white/65 hover:text-white hover:bg-white/5 transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Daftar Proyek</span>
                        </a>

                        <a href="{{ route('resume') }}"
                           title="Ringkasan CV"
                           :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                           class="min-h-[44px] rounded-control flex items-center text-sm text-white/65 hover:text-white hover:bg-white/5 transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Ringkasan CV</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Account Footer --}}
            <div class="border-t border-white/10 p-3 space-y-1">
                <a href="{{ route('profile.edit') }}"
                   title="Pengaturan Profile"
                   :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                   class="min-h-[44px] rounded-control flex items-center text-sm transition-colors {{ Route::is('profile.*') ? 'bg-white/10 text-white font-medium' : 'text-white/75 hover:text-white hover:bg-white/5' }}">
                    @if (Auth::user()?->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}"
                             alt="{{ Auth::user()->name }}"
                             width="24" height="24"
                             class="w-6 h-6 rounded-full object-cover shrink-0 border border-white/20">
                    @else
                        <span class="w-6 h-6 rounded-[4px] bg-ember/20 text-ember-soft font-mono text-xs font-semibold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(Auth::user()?->name ?? 'U', 0, 1)) }}
                        </span>
                    @endif
                    <div x-show="!collapsed" class="min-w-0">
                        <p class="text-xs font-medium text-white truncate">{{ Auth::user()?->name }}</p>
                        <p class="text-[11px] text-white/50 truncate">Pengaturan Profil</p>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            title="Log Out"
                            :class="collapsed ? 'lg:justify-center lg:px-0' : 'px-3 gap-3'"
                            class="w-full min-h-[40px] rounded-control flex items-center text-xs text-red-400 hover:bg-red-500/10 transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        <span x-show="!collapsed">Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Right Main Workspace Area --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 h-16 border-b border-white/10 bg-[#110D0A]/90 backdrop-blur-md px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            x-ref="mobileMenuBtn"
                            @click="mobileOpen = true"
                            :aria-expanded="mobileOpen"
                            aria-label="Buka sidebar menu"
                            class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-control border border-white/15 text-white hover:border-white/40">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-medium text-white truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    @if (Auth::user()?->role === 'admin')     
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button"
                                        :aria-expanded="open"
                                        class="hero-cta inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 text-xs sm:text-sm font-medium">
                                    <span>+ Tambah</span>
                                    <svg class="w-3.5 h-3.5 text-neutral-700 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link href="{{ route('projects.create') }}">Proyek Baru</x-dropdown-link>
                                @if (Auth::user()?->role === 'admin')
                                    <x-dropdown-link href="{{ route('dashboard.skills.create') }}">Skill Baru</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('dashboard.experiences.create') }}">Pengalaman Baru</x-dropdown-link>
                                @endif
                            </x-slot>
                        </x-dropdown>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button"
                                    :aria-expanded="open"
                                    class="min-h-[40px] inline-flex items-center gap-2 px-3 py-1.5 rounded-control border border-white/15 bg-[#16110E] text-xs sm:text-sm text-white/85 hover:text-white hover:border-white/35 transition-colors">
                                <span class="w-2 h-2 rounded-[2px] bg-ember-soft shrink-0" aria-hidden="true"></span>
                                <span class="hidden sm:inline max-w-[120px] truncate">{{ Auth::user()?->name }}</span>
                                <svg class="w-3.5 h-3.5 text-white/60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link href="{{ route('profile.edit') }}">Pengaturan Profile</x-dropdown-link>
                            @if (Auth::user()?->role === 'admin')
                                <x-dropdown-link href="{{ route('dashboard.index') }}">Overview Console</x-dropdown-link>
                                <x-dropdown-link href="{{ route('dashboard.contacts.index') }}">Pesan Masuk</x-dropdown-link>
                            @endif
                            <x-dropdown-link href="{{ route('projects.index') }}">Lihat Portofolio</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 mt-1 pt-1">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left flex items-center min-h-[40px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                    Log Out
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            <main id="admin-main" class="flex-1 p-6 lg:p-8 w-full">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    @yield('scripts')
</body>

</html>
