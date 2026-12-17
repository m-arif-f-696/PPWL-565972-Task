@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- 1. HERO: Preserved hero-37 full-bleed composition aligned to .site-wrap --}}
    <section id="home" class="relative min-h-screen w-full overflow-hidden flex flex-col">
        @include('partials.hero-backdrop')

        @include('partials.navbar')

        <div class="site-wrap relative z-10 flex flex-1 flex-col justify-between pt-12 pb-10 sm:pt-16 lg:pt-20">
            <div class="flex max-w-3xl flex-col items-start">
                <h1 class="font-normal tracking-[-0.025em] leading-[1.06] text-white text-[2.75rem] sm:text-[3.5rem] md:text-[4.25rem] lg:text-[5rem] xl:text-[5.75rem]">
                    <span class="block hero-anim-line-1">Merancang Sistem</span>
                    <span class="block hero-anim-line-2">yang Terukur.</span>
                </h1>

                <p class="mt-5 max-w-[420px] text-[15px] leading-[1.65] font-normal text-white/75 hero-anim-sub">
                    Unknown, mahasiswa Informatika di Yogyakarta. Membangun aplikasi web dari arsitektur basis data hingga antarmuka yang jelas.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4 hero-anim-cta">
                    <a href="{{ route('projects.index') }}"
                       class="group hero-cta inline-flex items-center gap-2.5 min-h-[44px] py-2.5 pr-4 pl-5 text-[14.5px] font-medium tracking-[-0.005em]">
                        <span>Lihat Daftar Proyek</span>
                        <svg class="w-4 h-4 text-neutral-700 transition-transform duration-200 group-hover:translate-x-0.5"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>

                    <a href="{{ route('about') }}"
                       class="min-h-[44px] inline-flex items-center px-2 text-[14.5px] font-normal text-white/75 hover:text-white transition-colors link-draw">
                        Tentang Saya
                    </a>
                </div>
            </div>

            {{-- Bottom Anchor Strip --}}
            <div class="mt-16 flex flex-col-reverse gap-8 sm:flex-row sm:items-end sm:justify-between hero-anim-bottom">
                <div class="flex flex-wrap gap-10 sm:gap-12">
                    <div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-white opacity-70 shrink-0" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true">
                                <circle cx="3" cy="3" r="1.5"/>
                                <circle cx="11" cy="3" r="1.5"/>
                                <circle cx="3" cy="11" r="1.5"/>
                                <circle cx="11" cy="11" r="1.5"/>
                            </svg>
                            <span class="text-[1.05rem] font-semibold tracking-[-0.01em] tabular-nums text-white">
                                {{ $publishedCount }} Proyek
                            </span>
                        </div>
                        <p class="ml-[22px] text-[13px] font-normal text-white/65">Terpublikasi</p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-white opacity-70 shrink-0" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true">
                                <rect x="2" y="5.5" width="10" height="3" rx="1"/>
                                <rect x="5.5" y="2" width="3" height="10" rx="1"/>
                            </svg>
                            <span class="text-[1.05rem] font-semibold tracking-[-0.01em] tabular-nums text-white">
                                {{ count($skills) }} Keahlian
                            </span>
                        </div>
                        <p class="ml-[22px] text-[13px] font-normal text-white/65">Aktif digunakan</p>
                    </div>
                </div>

                <p class="max-w-xs text-[15px] leading-[1.55] font-normal text-white/90 sm:text-right">
                    Arsitektur backend yang rapi dan antarmuka web yang nyaman digunakan.
                </p>
            </div>
        </div>
    </section>

    {{-- 2. KARYA PILIHAN: Open editorial split + hairline ledger (no stacked boxes) --}}
    <section class="bg-[#110D0A] py-24 lg:py-32">
        <div class="site-wrap">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-14">
                <div>
                    <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Karya Pilihan</p>
                    <h2 class="text-3xl sm:text-5xl font-normal tracking-[-0.02em] text-white mt-2">Proyek yang Telah Dirilis</h2>
                </div>
                <a href="{{ route('projects.index') }}"
                   class="min-h-[44px] inline-flex items-center text-sm text-white/80 hover:text-white transition-colors link-draw">
                    Buka Semua Proyek ({{ $publishedCount }})
                </a>
            </div>

            @if (count($featured) === 0)
                <div class="py-12 border-t border-white/10">
                    <p class="text-white/70">Belum ada proyek terpublikasi saat ini.</p>
                    @auth
                        <a href="{{ route('projects.create') }}"
                           class="mt-4 hero-cta inline-flex items-center min-h-[44px] px-5 py-2.5 text-sm font-medium">
                            Tambah Proyek Pertama
                        </a>
                    @endauth
                </div>
            @else
                @php
                    $lead = $featured[0];
                    $rest = array_slice($featured, 1);
                    $leadUrl = !empty($lead['slug']) ? route('projects.detail', $lead['slug']) : route('projects.index');
                @endphp

                {{-- Open Flagship Split --}}
                <article class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center pb-16 border-b border-white/10">
                    <div class="lg:col-span-7">
                        @if (!empty($lead['thumbnail']))
                            <a href="{{ $leadUrl }}" class="block overflow-hidden rounded-[6px] bg-[#181310]">
                                <img src="{{ asset('storage/' . $lead['thumbnail']) }}"
                                     alt="{{ $lead['title'] }}"
                                     width="960" height="540"
                                     fetchpriority="high"
                                     class="w-full aspect-video object-cover transition-transform duration-300 hover:scale-[1.02]">
                            </a>
                        @else
                            <a href="{{ $leadUrl }}"
                               class="aspect-video w-full rounded-[6px] bg-gradient-to-br from-[#2B1710] via-[#17110D] to-[#0D0A08] p-8 sm:p-10 flex flex-col justify-between transition-transform duration-300 hover:-translate-y-0.5">
                                <span class="font-mono text-xs text-ember-soft">PROYEK UTAMA</span>
                                <div>
                                    <p class="text-2xl sm:text-3xl font-normal tracking-tight text-white">{{ $lead['title'] }}</p>
                                    <p class="text-sm text-white/65 mt-2">{{ $lead['category'] ?? 'Pengembangan Web' }}</p>
                                </div>
                            </a>
                        @endif
                    </div>

                    <div class="lg:col-span-5 space-y-5">
                        <div class="flex flex-wrap items-center gap-3 font-mono text-xs">
                            <span class="text-ember-soft">{{ $lead['category'] ?? 'Proyek' }}</span>
                            @if (!empty($lead['project_date']))
                                <span class="text-white/55">/ {{ $lead['project_date'] }}</span>
                            @endif
                        </div>

                        <h3 class="text-2xl sm:text-4xl font-normal tracking-[-0.02em] leading-[1.15] text-white">
                            <a href="{{ $leadUrl }}" class="hover:text-white/80 transition-colors">{{ $lead['title'] }}</a>
                        </h3>

                        @if (!empty($lead['description']))
                            <p class="text-base text-white/75 leading-relaxed">{{ $lead['description'] }}</p>
                        @endif

                        @if (!empty($lead['tech']))
                            <p class="font-mono text-xs text-white/60">
                                {{ str_replace(',', ' ·', $lead['tech']) }}
                            </p>
                        @endif

                        <div class="pt-2">
                            <a href="{{ $leadUrl }}"
                               class="hero-cta inline-flex items-center min-h-[44px] px-5 py-2 text-sm font-medium">
                                Buka Detail Proyek
                            </a>
                        </div>
                    </div>
                </article>

                {{-- Open Hairline Ledger for Remaining Projects --}}
                @if (count($rest) > 0)
                    <div class="divide-y divide-white/10">
                        @foreach ($rest as $idx => $project)
                            @php
                                $itemUrl = !empty($project['slug']) ? route('projects.detail', $project['slug']) : route('projects.index');
                            @endphp
                            <article class="py-6 grid md:grid-cols-12 gap-4 items-center hover-lift">
                                <div class="md:col-span-1 font-mono text-xs text-white/45">
                                    0{{ $idx + 2 }}
                                </div>
                                <div class="md:col-span-6">
                                    <h3 class="text-xl font-normal text-white">
                                        <a href="{{ $itemUrl }}" class="hover:text-ember-soft transition-colors">
                                            {{ $project['title'] }}
                                        </a>
                                    </h3>
                                    @if (!empty($project['description']))
                                        <p class="text-base text-white/65 line-clamp-1 mt-1">{{ $project['description'] }}</p>
                                    @endif
                                </div>
                                <div class="md:col-span-3 font-mono text-xs text-white/60">
                                    {{ $project['category'] ?? 'Umum' }}
                                </div>
                                <div class="md:col-span-2 md:text-right">
                                    <a href="{{ $itemUrl }}"
                                       class="min-h-[44px] inline-flex items-center text-sm text-white/85 hover:text-white transition-colors link-draw">
                                        Lihat Detail
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

    {{-- 3. ARSITEKTUR & KEAHLIAN: Contrasting ground #16110E + Interactive Architecture Flow Moment --}}
    <section class="bg-[#16110E] py-24 lg:py-32"
             x-data="{
                 stage: 'controller',
                 stages: {
                     routing: {
                         label: '01 / HTTP & Routing',
                         title: 'Pemetaan Permintaan & Validasi Masuk',
                         summary: 'Setiap endpoint publik dan admin dipetakan eksplisit dengan middleware auth, verified, admin, dan rate limiting.',
                         items: ['routes/web.php', 'Throttle Contact', 'Auth & Admin Gate']
                     },
                     controller: {
                         label: '02 / Controller & Query',
                         title: 'Filter Dinamis, Paginasi & Caching',
                         summary: 'Controller menangani filter kategori, teknologi, pencarian, serta cache query portofolio agar halaman merespons cepat.',
                         items: ['ProjectController', 'Eloquent Scopes', 'Cache::remember']
                     },
                     view: {
                         label: '03 / Blade & Antarmuka',
                         title: 'Komponen Terstruktur & Responsif',
                         summary: 'Template Blade dikompilasi bersama Tailwind CSS dan Alpine.js untuk interaksi langsung tanpa bloat berlebih.',
                         items: ['Blade Components', 'Tailwind CSS', 'Alpine.js + Vite']
                     }
                 }
             }">
        <div class="site-wrap grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            {{-- Left: Open Skill Bars --}}
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Kapabilitas</p>
                    <h2 class="text-3xl sm:text-4xl font-normal tracking-[-0.02em] text-white mt-2">Keahlian Teknis</h2>
                    <p class="text-base text-white/70 mt-3 leading-relaxed">
                        Kumpulan keahlian inti yang diterapkan pada proyek pengembangan web dan integrasi data.
                    </p>
                </div>

                @if (count($skills) > 0)
                    <ul class="space-y-5">
                        @foreach (array_slice($skills, 0, 5) as $skill)
                            <li>
                                <div class="flex items-center justify-between text-base mb-2">
                                    <span class="text-white">{{ $skill['name'] }}</span>
                                    <span class="font-mono text-xs text-white/65">{{ $skill['level'] }}%</span>
                                </div>
                                <div class="h-1 bg-white/10 overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-[#D9380F] to-[#FB923C]"
                                         style="width: {{ min(100, max(0, (int) $skill['level'])) }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-base text-white/65">Belum ada data keahlian yang dicatat.</p>
                @endif

                <div class="pt-2">
                    <a href="{{ route('skills') }}"
                       class="min-h-[44px] inline-flex items-center text-sm text-white hover:text-ember-soft transition-colors link-draw">
                        Eksplorasi Semua Keahlian &amp; Stack &rarr;
                    </a>
                </div>
            </div>

            {{-- Right: Interactive Software Architecture Diagram / Stage Explorer --}}
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Alur Sistem</p>
                    <h3 class="text-2xl font-normal tracking-tight text-white mt-2">Cara Aplikasi Web Ini Dibangun</h3>
                </div>

                {{-- Interactive Pipeline Nodes --}}
                <div class="grid sm:grid-cols-3 gap-3" role="tablist" aria-label="Tahapan arsitektur sistem">
                    <button type="button"
                            role="tab"
                            :aria-selected="stage === 'routing'"
                            @click="stage = 'routing'"
                            :class="stage === 'routing' ? 'border-ember-soft bg-[#221914] text-white' : 'border-white/10 bg-[#110D0A] text-white/65 hover:text-white'"
                            class="min-h-[56px] p-4 rounded-[6px] border text-left transition-colors">
                        <span class="block font-mono text-[11px] text-ember-soft">01</span>
                        <span class="block text-sm font-medium mt-1">HTTP &amp; Routing</span>
                    </button>

                    <button type="button"
                            role="tab"
                            :aria-selected="stage === 'controller'"
                            @click="stage = 'controller'"
                            :class="stage === 'controller' ? 'border-ember-soft bg-[#221914] text-white' : 'border-white/10 bg-[#110D0A] text-white/65 hover:text-white'"
                            class="min-h-[56px] p-4 rounded-[6px] border text-left transition-colors">
                        <span class="block font-mono text-[11px] text-ember-soft">02</span>
                        <span class="block text-sm font-medium mt-1">Controller &amp; Query</span>
                    </button>

                    <button type="button"
                            role="tab"
                            :aria-selected="stage === 'view'"
                            @click="stage = 'view'"
                            :class="stage === 'view' ? 'border-ember-soft bg-[#221914] text-white' : 'border-white/10 bg-[#110D0A] text-white/65 hover:text-white'"
                            class="min-h-[56px] p-4 rounded-[6px] border text-left transition-colors">
                        <span class="block font-mono text-[11px] text-ember-soft">03</span>
                        <span class="block text-sm font-medium mt-1">Blade &amp; Antarmuka</span>
                    </button>
                </div>

                {{-- Stage Detail Readout --}}
                <div class="rounded-[6px] border border-white/10 bg-[#110D0A] p-6 sm:p-8 space-y-5">
                    <div class="flex items-center justify-between gap-4">
                        <span class="font-mono text-xs text-ember-soft" x-text="stages[stage].label"></span>
                        <span class="font-mono text-xs text-white/45">Laravel MVC</span>
                    </div>

                    <h4 class="text-xl sm:text-2xl font-normal text-white" x-text="stages[stage].title"></h4>
                    <p class="text-base text-white/75 leading-relaxed" x-text="stages[stage].summary"></p>

                    <div class="pt-3 border-t border-white/10 flex flex-wrap gap-3">
                        <template x-for="item in stages[stage].items" :key="item">
                            <span class="font-mono text-xs text-white/80 bg-[#1A1411] border border-white/10 px-3 py-1.5 rounded-control" x-text="item"></span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. REKAM PENGALAMAN: Open hairline timeline on #110D0A (no outer card box) --}}
    <section class="bg-[#110D0A] py-24 lg:py-32">
        <div class="site-wrap grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5 space-y-5">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Rekam Jejak</p>
                <h2 class="text-3xl sm:text-4xl font-normal tracking-[-0.02em] text-white">Pengalaman &amp; Peran</h2>
                <p class="text-base text-white/70 leading-relaxed max-w-md">
                    Riwayat pekerjaan dan keterlibatan pengembangan aplikasi web yang telah dijalani.
                </p>
                <div class="flex flex-wrap gap-5 pt-2 text-sm">
                    <a href="{{ route('experience') }}" class="min-h-[44px] inline-flex items-center text-white hover:text-ember-soft transition-colors link-draw">
                        Semua Pengalaman
                    </a>
                    <a href="{{ route('resume') }}" class="min-h-[44px] inline-flex items-center text-white/70 hover:text-white transition-colors link-draw">
                        Buka Ringkasan CV
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                @if (count($experiences) > 0)
                    <div class="divide-y divide-white/10 border-t border-b border-white/10">
                        @foreach (array_slice($experiences, 0, 3) as $exp)
                            <article class="py-7 grid sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-3 font-mono text-xs text-ember-soft pt-1">
                                    {{ $exp['start_year'] }} - {{ $exp['end_year'] ?? 'Sekarang' }}
                                </div>
                                <div class="sm:col-span-9 space-y-1.5">
                                    <h3 class="text-xl font-normal text-white">{{ $exp['position'] }}</h3>
                                    <p class="text-sm text-white/65">{{ $exp['company'] }}</p>
                                    @if (!empty($exp['description']))
                                        <p class="text-base text-white/75 leading-relaxed pt-1">{{ $exp['description'] }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="text-base text-white/65">Belum ada riwayat pengalaman yang dicatat.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
