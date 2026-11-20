<header class="border-b border-stone-200 bg-stone-50/90 backdrop-blur sticky top-0 z-20">
    <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight text-stone-900">Unknown.</a>

        <nav class="flex items-center gap-6 text-sm text-stone-500">
            <a href="{{ route('home') }}"
                class="nav-link pb-1 hover:text-stone-900 transition-colors {{ Route::is('home') ? 'text-stone-900' : '' }}">Home</a>
            <a href="{{ route('about') }}"
                class="nav-link pb-1 hover:text-stone-900 transition-colors {{ Route::is('about') ? 'text-stone-900' : '' }}">About</a>
            <a href="{{ route('experience') }}"
                class="nav-link pb-1 hover:text-stone-900 transition-colors {{ Route::is('experience') ? 'text-stone-900' : '' }}">Experience</a>
            <a href="{{ route('education') }}"
                class="nav-link pb-1 hover:text-stone-900 transition-colors {{ Route::is('education') ? 'text-stone-900' : '' }}">Education</a>
            <a href="{{ route('projects.index') }}"
                class="nav-link pb-1 hover:text-stone-900 transition-colors {{ Route::is('projects.*') ? 'text-stone-900' : '' }}">Projects</a>
            <a href="{{ route('contact') }}"
                class="nav-link pb-1 hover:text-stone-900 transition-colors {{ Route::is('contact') ? 'active' : '' }}">Contact</a>
            @auth
                <!-- User dropdown -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false"
                    @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="inline-flex items-center gap-2 pb-1 text-stone-600 hover:text-stone-900 transition-colors focus:outline-none">
                        @if (Auth::user()->photo)
                            <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}"
                                class="w-6 h-6 rounded-full object-cover border border-stone-300">
                        @else
                            <span
                                class="w-6 h-6 rounded-full bg-stone-200 text-stone-700 text-xs font-semibold flex items-center justify-center">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                        @endif
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 transition-transform" :class="open && 'rotate-180'" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </button>



                    <div x-show="open" x-cloak x-transition.opacity.duration.100ms
                        class="absolute right-0 mt-3 w-44 bg-white border border-stone-200 rounded-md shadow-sm py-1 z-30">
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm text-stone-600 hover:bg-stone-100 hover:text-stone-900 transition-colors">
                            Profile
                        </a>
                        <a href="{{ route('dashboard.index') }}"
                            class="block px-4 py-2 text-sm text-stone-600 hover:bg-stone-100 hover:text-stone-900 transition-colors">
                            Dashboard
                        </a>
                        <a href="{{ route('dashboard.contacts.index') }}"
                            class="block px-4 py-2 text-sm text-stone-600 hover:bg-stone-100 hover:text-stone-900 transition-colors">
                            Messages
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-stone-100 mt-1 pt-1">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="bg-stone-900 text-white px-4 py-1.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
                    Login
                </a>
            @endauth
        </nav>
    </div>
</header>
