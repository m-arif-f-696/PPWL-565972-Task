@php
    $isHome = Route::is('home');
    $isProfileSection = Route::is('about') || Route::is('experience') || Route::is('education') || Route::is('resume');
@endphp

<header x-data="{ mobileOpen: false }"
        @keydown.escape.window="if (mobileOpen) { mobileOpen = false; $nextTick(() => $refs.mobileToggle?.focus()); }"
        class="{{ $isHome ? 'relative z-20 w-full' : 'sticky top-0 z-30 w-full border-b border-white/10 bg-[#110D0A]/90 backdrop-blur-md' }}">
    <div class="site-wrap py-5 flex items-center justify-between gap-4">
        {{-- Zone 1: Brand mark + wordmark --}}
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2.5 min-h-[44px] text-lg font-normal tracking-[-0.01em] text-white hover:opacity-90 transition-opacity">
            <svg class="w-7 h-7 text-white shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                <rect x="2" y="2" width="10" height="10" rx="2" fill="currentColor" fill-opacity="0.92"/>
                <rect x="16" y="2" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5"/>
                <rect x="2" y="16" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5"/>
                <rect x="16" y="16" width="10" height="10" rx="2" fill="#E04F1F"/>
            </svg>
            <span>Unknown.</span>
        </a>

        {{-- Zone 2: Centered horizontal nav links with Profil dropdown --}}
        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-7 lg:gap-9 text-[14px] font-normal">
            <a href="{{ route('home') }}"
               @if ($isHome) aria-current="page" @endif
               class="min-h-[44px] inline-flex items-center transition-colors duration-200 {{ $isHome ? 'text-white font-medium' : 'text-white/75 hover:text-white' }}">
                Home
            </a>

            {{-- Profil Dropdown --}}
            <x-dropdown align="left" width="48">
                <x-slot name="trigger">
                    <button type="button"
                            :aria-expanded="open"
                            class="min-h-[44px] inline-flex items-center gap-1.5 transition-colors duration-200 {{ $isProfileSection ? 'text-white font-medium' : 'text-white/75 hover:text-white' }}">
                        <span>Profil</span>
                        <svg class="w-3.5 h-3.5 opacity-70 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link href="{{ route('about') }}">About Me</x-dropdown-link>
                    <x-dropdown-link href="{{ route('experience') }}">Experience</x-dropdown-link>
                    <x-dropdown-link href="{{ route('education') }}">Education</x-dropdown-link>
                    <div class="border-t border-white/10 my-1"></div>
                    <x-dropdown-link href="{{ route('resume') }}">Ringkasan CV</x-dropdown-link>
                </x-slot>
            </x-dropdown>

            <a href="{{ route('skills') }}"
               @if (Route::is('skills')) aria-current="page" @endif
               class="min-h-[44px] inline-flex items-center transition-colors duration-200 {{ Route::is('skills') ? 'text-white font-medium' : 'text-white/75 hover:text-white' }}">
                Skills
            </a>

            <a href="{{ route('projects.index') }}"
               @if (Route::is('projects.*')) aria-current="page" @endif
               class="min-h-[44px] inline-flex items-center transition-colors duration-200 {{ Route::is('projects.*') ? 'text-white font-medium' : 'text-white/75 hover:text-white' }}">
                Projects
            </a>

            <a href="{{ route('contact') }}"
               @if (Route::is('contact')) aria-current="page" @endif
               class="min-h-[44px] inline-flex items-center transition-colors duration-200 {{ Route::is('contact') ? 'text-white font-medium' : 'text-white/75 hover:text-white' }}">
                Contact
            </a>
        </nav>

        {{-- Zone 3: Right action (square marker + Login / User dropdown) --}}
        <div class="hidden md:flex items-center">
            @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button"
                                :aria-expanded="open"
                                class="inline-flex items-center gap-2.5 min-h-[44px] px-2 text-[14px] font-normal text-white/85 hover:text-white transition-colors">
                            <span class="w-2 h-2 rounded-[2px] bg-ember-soft shrink-0" aria-hidden="true"></span>
                            <span class="max-w-[130px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-white/60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none"
                                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if (Auth::user()->role === 'admin')
                            <x-dropdown-link href="{{ route('dashboard.index') }}">Console Dashboard</x-dropdown-link>
                            <x-dropdown-link href="{{ route('dashboard.contacts.index') }}">Pesan Masuk</x-dropdown-link>
                        @endif
                        <x-dropdown-link href="{{ route('profile.edit') }}">Profile</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 mt-1 pt-1">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left flex items-center min-h-[40px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                Log Out
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2.5 min-h-[44px] text-[14px] font-normal text-white/85 hover:text-white transition-colors">
                    <span class="w-2 h-2 rounded-[2px] bg-white/75" aria-hidden="true"></span>
                    <span>Log in</span>
                </a>
            @endauth
        </div>

        {{-- Mobile menu toggle --}}
        <button type="button"
                x-ref="mobileToggle"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen"
                aria-controls="mobile-navigation"
                aria-label="Buka atau tutup menu navigasi"
                class="md:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-control border border-white/20 bg-black/30 text-white hover:border-white/40 transition-colors">
            <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile drawer --}}
    <div id="mobile-navigation"
         x-show="mobileOpen"
         x-cloak
         x-transition.opacity.duration.150ms
         class="md:hidden border-t border-white/10 bg-[#140F0C]">
        <nav aria-label="Navigasi mobile" class="site-wrap py-4 flex flex-col gap-1">
            <a href="{{ route('home') }}"
               @click="mobileOpen = false"
               @if ($isHome) aria-current="page" @endif
               class="min-h-[44px] px-3 flex items-center rounded-control text-sm {{ $isHome ? 'text-white font-medium bg-white/5' : 'text-white/75 hover:text-white' }}">
                Home
            </a>

            {{-- Mobile Profil Dropdown Accordion --}}
            <div x-data="{ profileOpen: @js($isProfileSection) }">
                <button type="button"
                        @click="profileOpen = !profileOpen"
                        :aria-expanded="profileOpen"
                        class="w-full min-h-[44px] px-3 flex items-center justify-between rounded-control text-sm {{ $isProfileSection ? 'text-white font-medium bg-white/5' : 'text-white/75 hover:text-white' }}">
                    <span>Profil</span>
                    <svg class="w-4 h-4 transition-transform duration-150" :class="profileOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
                <div x-show="profileOpen" x-cloak class="pl-4 mt-1 space-y-1 border-l border-white/10 ml-3">
                    <a href="{{ route('about') }}" @click="mobileOpen = false" class="min-h-[40px] px-3 flex items-center rounded-control text-sm {{ Route::is('about') ? 'text-white font-medium' : 'text-white/65 hover:text-white' }}">About Me</a>
                    <a href="{{ route('experience') }}" @click="mobileOpen = false" class="min-h-[40px] px-3 flex items-center rounded-control text-sm {{ Route::is('experience') ? 'text-white font-medium' : 'text-white/65 hover:text-white' }}">Experience</a>
                    <a href="{{ route('education') }}" @click="mobileOpen = false" class="min-h-[40px] px-3 flex items-center rounded-control text-sm {{ Route::is('education') ? 'text-white font-medium' : 'text-white/65 hover:text-white' }}">Education</a>
                    <a href="{{ route('resume') }}" @click="mobileOpen = false" class="min-h-[40px] px-3 flex items-center rounded-control text-sm {{ Route::is('resume') ? 'text-white font-medium' : 'text-white/65 hover:text-white' }}">Ringkasan CV</a>
                </div>
            </div>

            <a href="{{ route('skills') }}" @click="mobileOpen = false" class="min-h-[44px] px-3 flex items-center rounded-control text-sm {{ Route::is('skills') ? 'text-white font-medium bg-white/5' : 'text-white/75 hover:text-white' }}">Skills</a>
            <a href="{{ route('projects.index') }}" @click="mobileOpen = false" class="min-h-[44px] px-3 flex items-center rounded-control text-sm {{ Route::is('projects.*') ? 'text-white font-medium bg-white/5' : 'text-white/75 hover:text-white' }}">Projects</a>
            <a href="{{ route('contact') }}" @click="mobileOpen = false" class="min-h-[44px] px-3 flex items-center rounded-control text-sm {{ Route::is('contact') ? 'text-white font-medium bg-white/5' : 'text-white/75 hover:text-white' }}">Contact</a>

            <div class="border-t border-white/10 my-2 pt-2 flex flex-col gap-1">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('dashboard.index') }}" class="min-h-[44px] px-3 flex items-center rounded-control text-sm text-white/80 hover:text-white">
                            Console Dashboard
                        </a>
                        <a href="{{ route('dashboard.contacts.index') }}" class="min-h-[44px] px-3 flex items-center rounded-control text-sm text-white/80 hover:text-white">
                            Pesan Masuk
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="min-h-[44px] px-3 flex items-center rounded-control text-sm text-white/80 hover:text-white">
                        Profile ({{ Auth::user()->name }})
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left min-h-[44px] px-3 flex items-center rounded-control text-sm text-red-400">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="min-h-[44px] px-4 flex items-center justify-center hero-cta text-sm font-medium mt-1">
                        Log in
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>
