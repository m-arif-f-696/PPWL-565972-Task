@extends('layouts.app')

@section('title', 'Resume & CV')

@section('content')
    <section class="site-wrap py-16 lg:py-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-10 border-b border-white/10">
            <div class="space-y-2">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Ringkasan Terpadu</p>
                <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] text-white">Unknown.</h1>
                <p class="text-base text-white/70">Mahasiswa Informatika, Yogyakarta. Pengembang Aplikasi Web Full-Stack.</p>
            </div>

            <div class="flex flex-wrap gap-3 no-print">
                <button type="button"
                        onclick="window.print()"
                        class="hero-cta min-h-[44px] inline-flex items-center px-5 py-2.5 text-sm font-medium">
                    Cetak / Simpan PDF
                </button>
                <a href="{{ route('contact') }}"
                   class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-control border border-white/20 text-sm text-white hover:border-white/50 transition-colors">
                    Hubungi Saya
                </a>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-12 pt-12">
            {{-- Left Column: Skills & Tech --}}
            <div class="lg:col-span-4 space-y-10">
                <div class="space-y-4">
                    <h2 class="text-lg font-medium text-white border-b border-white/10 pb-2">Keahlian Teknis</h2>
                    @if (count($skills) > 0)
                        <ul class="space-y-3">
                            @foreach ($skills as $skill)
                                <li class="flex items-center justify-between text-base">
                                    <span class="text-white/85">{{ $skill['name'] }}</span>
                                    <span class="font-mono text-xs text-ember-soft">{{ $skill['level'] }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-white/60">Belum ada data keahlian.</p>
                    @endif
                </div>

                <div class="space-y-4">
                    <h2 class="text-lg font-medium text-white border-b border-white/10 pb-2">Teknologi</h2>
                    @if ($technologies->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach ($technologies as $tech)
                                <span class="font-mono text-xs text-white/80 bg-[#181310] border border-white/10 px-2.5 py-1 rounded-control">
                                    {{ $tech->name }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-white/60">Belum ada teknologi tercatat.</p>
                    @endif
                </div>
            </div>

            {{-- Right Column: Experience, Education, Key Projects --}}
            <div class="lg:col-span-8 space-y-14">
                <div class="space-y-6">
                    <h2 class="text-2xl font-normal text-white border-b border-white/10 pb-3">Pengalaman</h2>
                    @if (count($experiences) > 0)
                        <div class="divide-y divide-white/10">
                            @foreach ($experiences as $exp)
                                <article class="py-5 first:pt-0 grid sm:grid-cols-12 gap-3">
                                    <div class="sm:col-span-3 font-mono text-xs text-ember-soft pt-1">
                                        {{ $exp['start_year'] }} - {{ $exp['end_year'] ?? 'Sekarang' }}
                                    </div>
                                    <div class="sm:col-span-9 space-y-1">
                                        <h3 class="text-lg font-medium text-white">{{ $exp['position'] }}</h3>
                                        <p class="text-sm text-white/65">{{ $exp['company'] }}</p>
                                        @if (!empty($exp['description']))
                                            <p class="text-base text-white/75 pt-1 leading-relaxed">{{ $exp['description'] }}</p>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="text-base text-white/60">Belum ada pengalaman.</p>
                    @endif
                </div>

                <div class="space-y-6">
                    <h2 class="text-2xl font-normal text-white border-b border-white/10 pb-3">Pendidikan</h2>
                    @if (count($educations) > 0)
                        <div class="divide-y divide-white/10">
                            @foreach ($educations as $edu)
                                <article class="py-5 first:pt-0 grid sm:grid-cols-12 gap-3">
                                    <div class="sm:col-span-3 font-mono text-xs text-ember-soft pt-1">
                                        {{ $edu['start_year'] }} - {{ $edu['end_year'] ?? 'Sekarang' }}
                                    </div>
                                    <div class="sm:col-span-9 space-y-1">
                                        <h3 class="text-lg font-medium text-white">{{ $edu['degree'] }}</h3>
                                        <p class="text-sm text-white/65">{{ $edu['institution'] }}</p>
                                        @if (!empty($edu['gpa']))
                                            <p class="font-mono text-xs text-white/60 pt-1">IPK {{ $edu['gpa'] }}</p>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="text-base text-white/60">Belum ada data pendidikan.</p>
                    @endif
                </div>

                <div class="space-y-6">
                    <h2 class="text-2xl font-normal text-white border-b border-white/10 pb-3">Proyek Terpilih</h2>
                    @if ($projects->isNotEmpty())
                        <div class="divide-y divide-white/10">
                            @foreach ($projects as $project)
                                <article class="py-4 first:pt-0 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-base font-medium text-white">
                                            <a href="{{ route('projects.detail', $project) }}" class="hover:text-ember-soft transition-colors">
                                                {{ $project->title }}
                                            </a>
                                        </h3>
                                        <p class="text-sm text-white/65">{{ $project->description }}</p>
                                    </div>
                                    <span class="font-mono text-xs text-white/55 shrink-0">{{ $project->category->name ?? 'Proyek' }}</span>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="text-base text-white/60">Belum ada proyek terpublikasi.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
