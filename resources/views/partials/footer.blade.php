<footer class="bg-gradient-to-b from-[#16110E] to-[#0D0A08] border-t border-white/10 mt-auto">
    <div class="site-wrap py-20 lg:py-24">
        {{-- Row 1: Unified Closing Statement & Action --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-16 border-b border-white/10">
            <div class="max-w-2xl space-y-4">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Diskusi &amp; Kolaborasi</p>
                <h2 class="text-3xl sm:text-5xl font-normal tracking-[-0.02em] leading-[1.1] text-white">
                    Butuh pengembang untuk sistem web berikutnya?
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-4 shrink-0">
                <a href="{{ route('contact') }}"
                   class="hero-cta inline-flex items-center justify-center min-h-[44px] px-6 py-3 text-sm font-medium">
                    Kirim Pesan Kontak
                </a>
                <a href="{{ route('resume') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-3 text-sm text-white/75 hover:text-white transition-colors link-draw">
                    Buka Ringkasan CV
                </a>
            </div>
        </div>

        {{-- Row 2: Brand, Navigation & Legal --}}
        <div class="pt-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-base font-normal text-white">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <rect x="2" y="2" width="10" height="10" rx="2" fill="currentColor" fill-opacity="0.9"/>
                        <rect x="16" y="2" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5"/>
                        <rect x="2" y="16" width="10" height="10" rx="2" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5"/>
                        <rect x="16" y="16" width="10" height="10" rx="2" fill="#E04F1F"/>
                    </svg>
                    <span>Unknown.</span>
                </a>
                <span class="text-sm text-white/55">Mahasiswa Informatika, Yogyakarta.</span>
            </div>

            <nav aria-label="Navigasi footer" class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <a href="{{ route('about') }}" class="min-h-[44px] inline-flex items-center text-white/65 hover:text-white transition-colors">About</a>
                <a href="{{ route('experience') }}" class="min-h-[44px] inline-flex items-center text-white/65 hover:text-white transition-colors">Experience</a>
                <a href="{{ route('education') }}" class="min-h-[44px] inline-flex items-center text-white/65 hover:text-white transition-colors">Education</a>
                <a href="{{ route('skills') }}" class="min-h-[44px] inline-flex items-center text-white/65 hover:text-white transition-colors">Skills</a>
                <a href="{{ route('projects.index') }}" class="min-h-[44px] inline-flex items-center text-white/65 hover:text-white transition-colors">Projects</a>
                <a href="{{ route('resume') }}" class="min-h-[44px] inline-flex items-center text-white/65 hover:text-white transition-colors">Resume</a>
            </nav>
        </div>

        <div class="pt-6 mt-6 border-t border-white/5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-white/45">
            <span>&copy; {{ date('Y') }} Unknown. Portfolio Web.</span>
            <span>Laravel &amp; Tailwind CSS</span>
        </div>
    </div>
</footer>
