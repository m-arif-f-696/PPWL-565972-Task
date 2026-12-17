@extends('layouts.app')
@section('title', 'Education')

@section('content')
    <section class="site-wrap py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-4 space-y-4">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Akademik</p>
                <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] text-white">Pendidikan</h1>
                <p class="text-base text-white/70 leading-relaxed">
                    Latar belakang pendidikan formal yang membentuk dasar rekayasa perangkat lunak dan logika sistem.
                </p>
                <div class="pt-3 flex flex-wrap gap-5 text-sm">
                    <a href="{{ route('skills') }}" class="min-h-[44px] inline-flex items-center text-white hover:text-ember-soft transition-colors link-draw">
                        Peta Keahlian
                    </a>
                    <a href="{{ route('resume') }}" class="min-h-[44px] inline-flex items-center text-white/70 hover:text-white transition-colors link-draw">
                        Ringkasan CV
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8">
                @if (count($educations) === 0)
                    <div class="border-t border-white/10 pt-6">
                        <p class="text-base text-white/65">Belum ada data pendidikan yang ditambahkan.</p>
                    </div>
                @else
                    <div class="divide-y divide-white/10 border-t border-b border-white/10">
                        @foreach ($educations as $edu)
                            <article class="py-8 grid sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-3 font-mono text-xs text-ember-soft pt-1">
                                    {{ $edu['start_year'] }} - {{ $edu['end_year'] ?? 'Sekarang' }}
                                </div>
                                <div class="sm:col-span-9 space-y-1.5">
                                    <h2 class="text-xl sm:text-2xl font-normal tracking-tight text-white">{{ $edu['degree'] }}</h2>
                                    <p class="text-sm text-white/65">{{ $edu['institution'] }}</p>
                                    @if (!empty($edu['gpa']))
                                        <p class="font-mono text-xs text-white/60 pt-1">IPK {{ $edu['gpa'] }}</p>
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
