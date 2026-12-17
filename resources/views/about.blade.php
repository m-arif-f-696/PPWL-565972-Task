@extends('layouts.app')

@section('title', 'About Me')

@section('content')
    <section id="about" class="bg-[#110D0A] py-20 lg:py-28">
        <div class="site-wrap grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-7 space-y-6">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Tentang Pengembang</p>
                <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] leading-[1.08] text-white">
                    Unknown, pengembang web dari Yogyakarta.
                </h1>

                <div class="space-y-5 text-base sm:text-lg text-white/75 leading-[1.7] max-w-2xl pt-2">
                    <p>
                        Saya mahasiswa Informatika yang berfokus pada pengembangan aplikasi web penuh dari sisi back-end hingga antarmuka pengguna. Saya menyukai struktur kode yang rapi, skema basis data yang jelas, dan antarmuka yang langsung mudah dipahami saat pertama kali dibuka.
                    </p>
                    <p>
                        Dalam setiap proyek, saya memprioritaskan fungsionalitas yang benar-benar bekerja, responsivitas di layar kecil maupun desktop, serta konsistensi desain agar pengguna bisa menyelesaikan tugasnya tanpa kebingungan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-5 pt-4">
                    <a href="{{ route('projects.index') }}"
                       class="hero-cta min-h-[44px] inline-flex items-center px-5 py-2.5 text-sm font-medium">
                        Telusuri Proyek ({{ $publishedCount }})
                    </a>
                    <a href="{{ route('resume') }}"
                       class="min-h-[44px] inline-flex items-center text-sm text-white/80 hover:text-white transition-colors link-draw">
                        Buka Ringkasan CV
                    </a>
                    <a href="{{ route('contact') }}"
                       class="min-h-[44px] inline-flex items-center text-sm text-white/80 hover:text-white transition-colors link-draw">
                        Hubungi Saya
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-12">
                <div class="space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <h2 class="text-lg font-medium text-white">Pendidikan</h2>
                        <a href="{{ route('education') }}" class="font-mono text-xs text-ember-soft hover:underline">Detail</a>
                    </div>

                    @if (count($educations) > 0)
                        <div class="divide-y divide-white/10">
                            @foreach ($educations as $edu)
                                <div class="py-4 first:pt-0">
                                    <p class="font-mono text-xs text-ember-soft">{{ $edu['start_year'] }} - {{ $edu['end_year'] ?? 'Sekarang' }}</p>
                                    <p class="text-base font-medium text-white mt-1">{{ $edu['degree'] }}</p>
                                    <p class="text-sm text-white/65">{{ $edu['institution'] }}</p>
                                    @if (!empty($edu['gpa']))
                                        <p class="font-mono text-xs text-white/55 mt-1">IPK {{ $edu['gpa'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-base text-white/65">Belum ada data pendidikan.</p>
                    @endif
                </div>

                <div class="space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <h2 class="text-lg font-medium text-white">Keahlian Utama</h2>
                        <a href="{{ route('skills') }}" class="font-mono text-xs text-ember-soft hover:underline">Lihat semua</a>
                    </div>

                    @if (count($skills) > 0)
                        <ul class="divide-y divide-white/10">
                            @foreach ($skills as $skill)
                                <li class="py-3 first:pt-0 flex items-center justify-between text-base">
                                    <span class="text-white/85">{{ $skill['name'] }}</span>
                                    <span class="font-mono text-xs text-ember-soft">{{ $skill['level'] }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-base text-white/65">Belum ada skill tercatat.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
