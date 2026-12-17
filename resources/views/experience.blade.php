@extends('layouts.app')
@section('title', 'Experience')

@section('content')
    <section class="site-wrap py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-4 space-y-4">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Rekam Jejak</p>
                <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] text-white">Pengalaman</h1>
                <p class="text-base text-white/70 leading-relaxed">
                    Perjalanan peran profesional dan kontribusi pengembangan perangkat lunak yang pernah dijalani.
                </p>
                <div class="pt-3 flex flex-wrap gap-5 text-sm">
                    <a href="{{ route('projects.index') }}" class="min-h-[44px] inline-flex items-center text-white hover:text-ember-soft transition-colors link-draw">
                        Lihat Proyek Terkait
                    </a>
                    <a href="{{ route('resume') }}" class="min-h-[44px] inline-flex items-center text-white/70 hover:text-white transition-colors link-draw">
                        Ringkasan CV
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8">
                @if (count($experiences) === 0)
                    <div class="border-t border-white/10 pt-6">
                        <p class="text-base text-white/65">Belum ada data pengalaman yang ditambahkan.</p>
                    </div>
                @else
                    <div class="divide-y divide-white/10 border-t border-b border-white/10">
                        @foreach ($experiences as $exp)
                            <article class="py-8 grid sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-3 font-mono text-xs text-ember-soft pt-1">
                                    {{ $exp['start_year'] }} - {{ $exp['end_year'] ?? 'Sekarang' }}
                                </div>
                                <div class="sm:col-span-9 space-y-2">
                                    <h2 class="text-xl sm:text-2xl font-normal tracking-tight text-white">{{ $exp['position'] }}</h2>
                                    <p class="text-sm text-white/65">{{ $exp['company'] }}</p>
                                    @if (!empty($exp['description']))
                                        <p class="text-base text-white/75 leading-relaxed pt-1 max-w-2xl">{{ $exp['description'] }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
