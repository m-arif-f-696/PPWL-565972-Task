@extends('layouts.app')
@section('title', $project->title)

@section('content')
    <section class="site-wrap py-16 lg:py-24"
             x-data="{ src: null, lastFocus: null }"
             @keydown.escape.window="if (src) { src = null; $nextTick(() => lastFocus?.focus()); }">

        <a href="{{ route('projects.index') }}"
           class="min-h-[44px] inline-flex items-center text-sm text-white/70 hover:text-white transition-colors link-draw">
            &larr; Kembali ke Daftar Proyek
        </a>

        <div class="mt-8 grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-8 space-y-8">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3 font-mono text-xs">
                        @if ($project->category)
                            <span class="text-ember-soft">{{ $project->category->name }}</span>
                        @endif
                        @if ($project->project_date)
                            <span class="text-white/55">/ {{ \Illuminate\Support\Carbon::parse($project->project_date)->format('d M Y') }}</span>
                        @endif
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] leading-[1.08] text-white">
                        {{ $project->title }}
                    </h1>
                </div>

                @if ($project->thumbnail)
                    <div class="overflow-hidden rounded-[6px] bg-[#181310]">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                             alt="{{ $project->title }}"
                             width="1200" height="675"
                             fetchpriority="high"
                             class="w-full aspect-video object-cover">
                    </div>
                @endif

                <div class="space-y-4 pt-2">
                    <h2 class="text-xl font-medium text-white">Deskripsi Proyek</h2>
                    <p class="text-base sm:text-lg text-white/75 leading-[1.7] whitespace-pre-line max-w-3xl">{{ $project->description }}</p>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6 lg:border-l lg:border-white/10 lg:pl-8">
                <h2 class="text-lg font-medium text-white">Spesifikasi Teknis</h2>

                <dl class="divide-y divide-white/10 border-t border-b border-white/10 text-sm">
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <dt class="font-mono text-xs text-white/55">Kategori</dt>
                        <dd class="text-white">{{ $project->category->name ?? 'Umum' }}</dd>
                    </div>

                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <dt class="font-mono text-xs text-white/55">Status</dt>
                        <dd class="text-ember-soft font-mono text-xs uppercase">{{ $project->status }}</dd>
                    </div>

                    @if ($project->tech)
                        <div class="py-4 space-y-2.5">
                            <dt class="font-mono text-xs text-white/55">Stack Teknologi</dt>
                            <dd class="flex flex-wrap gap-1.5">
                                @foreach (array_filter(array_map('trim', explode(',', $project->tech))) as $tech)
                                    <span class="font-mono text-xs bg-[#181310] border border-white/10 text-white/85 px-2.5 py-1 rounded-control">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>

                @if ($project->link)
                    <a href="{{ $project->link }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="hero-cta w-full min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium">
                        Kunjungi Tautan Proyek
                    </a>
                @endif
            </aside>
        </div>

        @if ($project->images->isNotEmpty())
            <div class="mt-20 pt-12 border-t border-white/10">
                <h2 class="text-2xl font-normal text-white mb-8">Galeri Dokumentasi</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($project->images as $img)
                        <button type="button"
                                @click="lastFocus = $el; src = @js(asset('storage/' . $img->image))"
                                aria-label="{{ $img->caption ? 'Buka gambar: ' . $img->caption : 'Buka gambar galeri proyek' }}"
                                class="block overflow-hidden rounded-[6px] bg-[#181310] hover-lift">
                            <img src="{{ asset('storage/' . $img->image) }}"
                                 alt="{{ $img->caption ?: $project->title }}"
                                 width="600" height="450"
                                 class="w-full aspect-[4/3] object-cover transition-transform duration-300 hover:scale-[1.03]">
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Lightbox Modal (no caption under visual per house rule) --}}
        <div x-show="src"
             x-cloak
             x-transition.opacity
             role="dialog"
             aria-modal="true"
             aria-label="Pratinjau gambar galeri"
             class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/85" @click="src = null; lastFocus?.focus()"></div>
            <div class="relative max-w-4xl w-full">
                <img :src="src"
                     alt="{{ $project->title }}"
                     class="w-full max-h-[84vh] object-contain rounded-[6px] bg-canvas">
                <button type="button"
                        @click="src = null; lastFocus?.focus()"
                        aria-label="Tutup pratinjau gambar"
                        class="absolute top-3 right-3 min-w-[44px] min-h-[44px] rounded-control bg-black/75 text-white border border-white/25 hover:border-white transition-colors flex items-center justify-center text-lg">
                    &times;
                </button>
            </div>
        </div>
    </section>
@endsection
