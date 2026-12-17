@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <section id="projects" class="bg-[#110D0A] py-20 lg:py-24">
        @include('partials.confirm')

        <div class="site-wrap">
            @if (session('success'))
                <div class="mb-8 border-l-2 border-ember-soft bg-[#181310] px-4 py-3 flex items-center justify-between gap-4"
                     role="status" id="success-alert">
                    <p class="text-sm text-white">
                        <strong class="font-medium text-ember-soft">Berhasil:</strong> {{ session('success') }}
                    </p>
                    <button type="button"
                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center text-white/65 hover:text-white rounded-control"
                            onclick="this.parentElement.style.display='none'"
                            aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-10 border-b border-white/10">
                <div>
                    <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Arsip Karya</p>
                    <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] text-white mt-2">Proyek</h1>
                    <p class="text-base text-white/70 mt-2 max-w-xl">
                        Kumpulan proyek pengembangan web, sistem informasi, dan eksplorasi antarmuka.
                    </p>
                </div>
                @auth
                    <a href="{{ route('projects.create') }}"
                       class="hero-cta min-h-[44px] shrink-0 inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium">
                        + Tambah Proyek
                    </a>
                @endauth
            </div>

            @php
                $categoryOptions = collect([['value' => '', 'label' => 'Semua Kategori']])
                    ->merge(collect($categories ?? [])->map(fn ($c) => ['value' => $c['slug'], 'label' => $c['name']]))
                    ->all();

                $techOptions = collect([['value' => '', 'label' => 'Semua Teknologi']])
                    ->merge(collect($technologies ?? [])->map(fn ($t) => ['value' => (string) $t->id, 'label' => $t->name]))
                    ->all();

                $sortOptions = [
                    ['value' => 'terbaru', 'label' => 'Terbaru'],
                    ['value' => 'terlama', 'label' => 'Terlama'],
                    ['value' => 'tanggal_terbaru', 'label' => 'Tanggal (Terbaru)'],
                    ['value' => 'tanggal_terlama', 'label' => 'Tanggal (Terlama)'],
                ];
            @endphp

            {{-- Open Search & Filter Strip (custom dropdowns) --}}
            <form action="{{ route('projects.index') }}" method="GET"
                  class="py-6 border-b border-white/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-4">
                    <label for="project-search" class="block text-xs text-white/60 mb-1.5">Kata Kunci</label>
                    <input id="project-search"
                           type="text"
                           name="search"
                           placeholder="Cari judul, deskripsi, teknologi..."
                           value="{{ request('search') }}"
                           class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                </div>

                <div class="lg:col-span-2">
                    <label for="project-category" class="block text-xs text-white/60 mb-1.5">Kategori</label>
                    <x-select-dropdown
                        id="project-category"
                        name="category"
                        :value="request('category', '')"
                        :options="$categoryOptions"
                        placeholder="Semua Kategori"
                        :autoSubmit="true"
                    />
                </div>

                <div class="lg:col-span-2">
                    <label for="project-technology" class="block text-xs text-white/60 mb-1.5">Teknologi</label>
                    <x-select-dropdown
                        id="project-technology"
                        name="technology"
                        :value="request('technology', '')"
                        :options="$techOptions"
                        placeholder="Semua Teknologi"
                        :autoSubmit="true"
                    />
                </div>

                <div class="lg:col-span-2">
                    <label for="project-sort" class="block text-xs text-white/60 mb-1.5">Urutkan</label>
                    <x-select-dropdown
                        id="project-sort"
                        name="sort"
                        :value="request('sort', 'terbaru')"
                        :options="$sortOptions"
                        placeholder="Terbaru"
                        :autoSubmit="true"
                    />
                </div>

                <div class="lg:col-span-2 flex gap-2">
                    <button type="submit"
                            class="hero-cta flex-1 min-h-[44px] px-4 py-2 text-sm font-medium">
                        Terapkan
                    </button>

                    @if (request('search') || request('category') || request('technology') || request('sort'))
                        <a href="{{ route('projects.index') }}"
                           class="min-h-[44px] inline-flex items-center justify-center border border-white/20 text-white px-3.5 py-2 rounded-control text-sm hover:border-white/50 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="py-6">
                <p class="font-mono text-xs text-white/55">{{ $projects->total() }} proyek ditemukan</p>
            </div>

            @if ($projects->isEmpty())
                <div class="py-14 border-t border-white/10 text-center space-y-4">
                    <p class="text-xl text-white">Tidak ada proyek yang sesuai</p>
                    <p class="text-base text-white/65 max-w-md mx-auto">
                        @if (request('search') || request('category') || request('technology'))
                            Ubah kata kunci atau reset filter untuk melihat seluruh daftar proyek yang tersedia.
                        @else
                            Belum ada proyek yang dipublikasikan di portofolio ini.
                        @endif
                    </p>
                    @if (request('search') || request('category') || request('technology'))
                        <a href="{{ route('projects.index') }}"
                           class="hero-cta inline-flex items-center min-h-[44px] px-5 py-2.5 text-sm font-medium">
                            Tampilkan Semua Proyek
                        </a>
                    @endif
                </div>
            @else
                {{-- Open Project Entries (no boxy borders around cards) --}}
                <div class="grid md:grid-cols-2 gap-x-10 gap-y-14">
                    @foreach ($projects as $project)
                        <article class="flex flex-col justify-between pb-8 border-b border-white/10 hover-lift">
                            <div class="space-y-4">
                                @if ($project->thumbnail)
                                    <a href="{{ route('projects.detail', $project) }}" class="block overflow-hidden rounded-[6px] bg-[#181310]">
                                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                             alt="{{ $project->title }}"
                                             width="800" height="450"
                                             class="w-full aspect-video object-cover transition-transform duration-300 hover:scale-[1.02]">
                                    </a>
                                @endif

                                <div class="flex flex-wrap items-center justify-between gap-2 font-mono text-xs">
                                    <span class="text-ember-soft">{{ $project->category->name ?? 'Proyek' }}</span>
                                    @if ($project->project_date)
                                        <span class="text-white/55">{{ \Illuminate\Support\Carbon::parse($project->project_date)->format('M Y') }}</span>
                                    @endif
                                </div>

                                <h2 class="text-2xl font-normal tracking-tight text-white">
                                    <a href="{{ route('projects.detail', $project) }}" class="hover:text-ember-soft transition-colors">
                                        {{ $project->title }}
                                    </a>
                                </h2>

                                <p class="text-base text-white/70 leading-relaxed">{{ $project->description }}</p>

                                @if ($project->tech)
                                    <p class="font-mono text-xs text-white/55">
                                        {{ str_replace(',', ' ·', $project->tech) }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-5 flex flex-wrap items-center justify-between gap-3">
                                <a href="{{ route('projects.detail', $project) }}"
                                   class="min-h-[44px] inline-flex items-center text-sm font-medium text-white hover:text-ember-soft transition-colors link-draw">
                                    Detail Proyek
                                </a>

                                @auth
                                    <x-dropdown align="right" width="44">
                                        <x-slot name="trigger">
                                            <button type="button"
                                                    :aria-expanded="open"
                                                    class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-control border border-white/15 bg-[#16110E] text-xs text-white/80 hover:text-white hover:border-white/35 transition-colors">
                                                <span>Kelola</span>
                                                <svg class="w-3.5 h-3.5 text-white/60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <x-dropdown-link href="{{ route('projects.edit', $project) }}">Edit Proyek</x-dropdown-link>
                                            <x-dropdown-link href="{{ route('projects.gallery.index', $project) }}">Gallery ({{ $project->images->count() }})</x-dropdown-link>
                                            <form action="{{ route('projects.destroy', $project) }}" method="POST" data-confirm-modal
                                                  data-confirm-title="Hapus Proyek"
                                                  data-confirm-message="Apakah Anda yakin ingin menghapus proyek {{ $project->title }}?"
                                                  class="border-t border-white/10 mt-1 pt-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full text-left flex items-center min-h-[40px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                                    Hapus Proyek
                                                </button>
                                            </form>
                                        </x-slot>
                                    </x-dropdown>
                                @endauth
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-12">
                    @include('partials.page', ['options' => $options, 'perPage' => $perPage])
                    {{ $projects->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    @include('partials.confirm-script')
    <script>
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 5000);
        }
    </script>
@endpush
