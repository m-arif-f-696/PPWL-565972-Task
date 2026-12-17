@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Overview Console')

@section('content')
    @include('partials.confirm')

    @if (session('success'))
        <div class="mb-6 border-l-2 border-ember-soft bg-[#16110E] px-4 py-3 flex items-center justify-between gap-4 rounded-r-[5px]"
             role="status" id="success-alert">
            <p class="text-sm text-white">
                <strong class="font-medium text-ember-soft">Berhasil:</strong> {{ session('success') }}
            </p>
            <button type="button"
                    class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center text-white/65 hover:text-white rounded-control"
                    onclick="this.parentElement.style.display='none'"
                    aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    {{-- 1. Unified 4-metric KPI strip --}}
    <section aria-label="Ringkasan metrik" class="mb-8 border border-white/10 rounded-[6px] bg-[#140F0C] grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/10">
        <div class="p-5">
            <p class="font-mono text-xs text-white/55">TOTAL PROYEK</p>
            <p class="text-3xl font-medium tracking-tight tabular-nums text-white mt-2">{{ $totalProjects }}</p>
            <p class="text-xs text-white/55 mt-1">{{ $totalPublished }} terbit · {{ $totalDrafts }} draft</p>
        </div>

        <div class="p-5">
            <p class="font-mono text-xs text-white/55">PUBLISHED</p>
            <p class="text-3xl font-medium tracking-tight tabular-nums text-emerald-400 mt-2">{{ $totalPublished }}</p>
            <p class="text-xs text-white/55 mt-1">{{ $totalCategories }} kategori · {{ $totalTechnologies }} teknologi</p>
        </div>

        <div class="p-5">
            <p class="font-mono text-xs text-white/55">DRAFT</p>
            <p class="text-3xl font-medium tracking-tight tabular-nums text-amber-400 mt-2">{{ $totalDrafts }}</p>
            <p class="text-xs text-white/55 mt-1">{{ $totalSkills }} keahlian tercatat</p>
        </div>

        <div class="p-5 flex items-start justify-between gap-2">
            <div>
                <p class="font-mono text-xs text-white/55">PESAN BELUM DIBACA</p>
                <p class="text-3xl font-medium tracking-tight tabular-nums {{ $totalUnreadContacts > 0 ? 'text-ember-soft' : 'text-white' }} mt-2">{{ $totalUnreadContacts }}</p>
                <p class="text-xs text-white/55 mt-1">Dari {{ $totalContacts }} total pesan</p>
            </div>
            <a href="{{ route('dashboard.contacts.index') }}" class="font-mono text-xs text-white/70 hover:text-white underline">
                Inbox
            </a>
        </div>
    </section>

    {{-- 2. Main 12-Col Dashboard Workspace --}}
    <div class="grid xl:grid-cols-12 gap-8 items-start"
         x-data="{ tab: @js(in_array($status, ['published', 'draft', 'trashed']) ? $status : 'published') }">

        {{-- Left 9 cols: Tabbed Projects Data Table --}}
        <div class="xl:col-span-9 border border-white/10 rounded-[6px] bg-[#140F0C]">
            {{-- Table Toolbar: Tabs + Search + Per Page --}}
            <div class="p-4 sm:p-5 border-b border-white/10 flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-1 bg-[#0D0A08] p-1 rounded-[5px] border border-white/10" role="tablist" aria-label="Filter status proyek">
                        <button type="button"
                                role="tab"
                                :aria-selected="tab === 'published'"
                                @click="tab = 'published'"
                                :class="tab === 'published' ? 'bg-white text-neutral-950 font-medium' : 'text-white/65 hover:text-white'"
                                class="min-h-[36px] px-3 py-1.5 rounded-[4px] text-xs transition-colors">
                            Published ({{ $published->total() }})
                        </button>
                        <button type="button"
                                role="tab"
                                :aria-selected="tab === 'draft'"
                                @click="tab = 'draft'"
                                :class="tab === 'draft' ? 'bg-white text-neutral-950 font-medium' : 'text-white/65 hover:text-white'"
                                class="min-h-[36px] px-3 py-1.5 rounded-[4px] text-xs transition-colors">
                            Draft ({{ $drafts->total() }})
                        </button>
                        <button type="button"
                                role="tab"
                                :aria-selected="tab === 'trashed'"
                                @click="tab = 'trashed'"
                                :class="tab === 'trashed' ? 'bg-white text-neutral-950 font-medium' : 'text-white/65 hover:text-white'"
                                class="min-h-[36px] px-3 py-1.5 rounded-[4px] text-xs transition-colors">
                            Trash ({{ $trashed->total() }})
                        </button>
                    </div>

                    @include('partials.page', ['options' => $options, 'perPage' => $perPage])
                </div>

                <form action="{{ route('dashboard.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                    <input type="hidden" name="status" :value="tab">
                    <div class="flex-1">
                        <label for="dashboard-search" class="sr-only">Cari proyek</label>
                        <input id="dashboard-search"
                               type="text"
                               name="search"
                               placeholder="Cari judul, deskripsi, atau teknologi..."
                               value="{{ request('search') }}"
                               class="w-full min-h-[40px] bg-[#0D0A08] border border-white/15 rounded-control px-3.5 py-1.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                    </div>
                    <button type="submit"
                            class="min-h-[40px] px-4 py-1.5 rounded-control border border-white/20 bg-white/5 text-sm text-white hover:border-white/50 transition-colors">
                        Cari
                    </button>
                    @if (request('search') || request('status'))
                        <a href="{{ route('dashboard.index') }}"
                           class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-1.5 rounded-control border border-white/15 text-sm text-white/70 hover:text-white transition-colors">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- TAB 1: PUBLISHED TABLE --}}
            <div x-show="tab === 'published'">
                @if ($published->isEmpty())
                    <div class="p-8 text-center space-y-2">
                        <p class="text-sm text-white/70">Tidak ada proyek berstatus published.</p>
                    </div>
                @else
                    <div class="overflow-x-auto md:overflow-visible">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left font-mono text-[11px] text-white/50 border-b border-white/10 bg-[#110D0A]">
                                    <th class="py-3 px-4 font-medium">PROYEK</th>
                                    <th class="py-3 px-4 font-medium hidden 2xl:table-cell">TEKNOLOGI</th>
                                    <th class="py-3 px-4 font-medium">STATUS</th>
                                    <th class="py-3 px-4 font-medium text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach ($published as $project)
                                    <tr class="hover:bg-white/[0.02] transition-colors">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-3">
                                                @if ($project->thumbnail)
                                                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                                         alt="{{ $project->title }}"
                                                         width="56" height="36"
                                                         class="w-14 h-9 rounded-[4px] object-cover bg-canvas border border-white/10 shrink-0">
                                                @endif
                                                <div class="min-w-0">
                                                    <a href="{{ route('projects.detail', $project) }}" class="font-medium text-white hover:text-ember-soft transition-colors block truncate">
                                                        {{ $project->title }}
                                                    </a>
                                                    <span class="text-xs text-white/55">{{ $project->category->name ?? 'Tanpa kategori' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 hidden 2xl:table-cell">
                                            <p class="font-mono text-xs text-white/60 truncate max-w-[180px]">{{ $project->tech ?: '-' }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 font-mono text-xs text-emerald-400">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                                Published
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <x-dropdown align="right" width="44">
                                                <x-slot name="trigger">
                                                    <button type="button"
                                                            :aria-expanded="open"
                                                            class="min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-control border border-white/15 bg-[#110D0A] text-xs text-white/85 hover:text-white hover:border-white/35 transition-colors">
                                                        <span>Aksi</span>
                                                        <svg class="w-3.5 h-3.5 text-white/60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                                        </svg>
                                                    </button>
                                                </x-slot>

                                                <x-slot name="content">
                                                    <x-dropdown-link href="{{ route('projects.detail', $project) }}">Lihat Detail</x-dropdown-link>
                                                    <x-dropdown-link href="{{ route('projects.edit', $project) }}">Edit Proyek</x-dropdown-link>
                                                    <x-dropdown-link href="{{ route('projects.gallery.index', $project) }}">Kelola Gallery</x-dropdown-link>

                                                    <div class="border-t border-white/10 mt-1 pt-1">
                                                        <form action="{{ route('dashboard.projects.unpublish', $project->id) }}" method="POST"
                                                              data-confirm-modal data-confirm-title="Unpublish Proyek"
                                                              data-confirm-message="Apakah Anda yakin ingin mengunpublish proyek {{ $project->title }}?">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-amber-400 hover:bg-white/5 transition-colors">
                                                                Unpublish
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                                              data-confirm-modal data-confirm-title="Hapus Proyek"
                                                              data-confirm-message="Apakah Anda yakin ingin menghapus proyek {{ $project->title }}?">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </x-slot>
                                            </x-dropdown>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-white/10">
                        {{ $published->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>

            {{-- TAB 2: DRAFT TABLE --}}
            <div x-show="tab === 'draft'" x-cloak>
                @if ($drafts->isEmpty())
                    <div class="p-8 text-center space-y-2">
                        <p class="text-sm text-white/70">Tidak ada proyek berstatus draft.</p>
                    </div>
                @else
                    <div class="overflow-x-auto md:overflow-visible">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left font-mono text-[11px] text-white/50 border-b border-white/10 bg-[#110D0A]">
                                    <th class="py-3 px-4 font-medium">PROYEK</th>
                                    <th class="py-3 px-4 font-medium hidden 2xl:table-cell">TEKNOLOGI</th>
                                    <th class="py-3 px-4 font-medium">STATUS</th>
                                    <th class="py-3 px-4 font-medium text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach ($drafts as $project)
                                    <tr class="hover:bg-white/[0.02] transition-colors">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-3">
                                                @if ($project->thumbnail)
                                                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                                         alt="{{ $project->title }}"
                                                         width="56" height="36"
                                                         class="w-14 h-9 rounded-[4px] object-cover bg-canvas border border-white/10 shrink-0">
                                                @endif
                                                <div class="min-w-0">
                                                    <span class="font-medium text-white block truncate">{{ $project->title }}</span>
                                                    <span class="text-xs text-white/55">{{ $project->category->name ?? 'Tanpa kategori' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 hidden 2xl:table-cell">
                                            <p class="font-mono text-xs text-white/60 truncate max-w-[180px]">{{ $project->tech ?: '-' }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 font-mono text-xs text-amber-400">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                                                Draft
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <x-dropdown align="right" width="44">
                                                <x-slot name="trigger">
                                                    <button type="button"
                                                            :aria-expanded="open"
                                                            class="min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-control border border-white/15 bg-[#110D0A] text-xs text-white/85 hover:text-white hover:border-white/35 transition-colors">
                                                        <span>Aksi</span>
                                                        <svg class="w-3.5 h-3.5 text-white/60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                                        </svg>
                                                    </button>
                                                </x-slot>

                                                <x-slot name="content">
                                                    <x-dropdown-link href="{{ route('projects.edit', $project) }}">Edit Proyek</x-dropdown-link>
                                                    <x-dropdown-link href="{{ route('projects.gallery.index', $project) }}">Kelola Gallery</x-dropdown-link>

                                                    <div class="border-t border-white/10 mt-1 pt-1">
                                                        <form action="{{ route('dashboard.projects.publish', $project->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-emerald-400 hover:bg-white/5 transition-colors">
                                                                Publish
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                                              data-confirm-modal data-confirm-title="Hapus Proyek"
                                                              data-confirm-message="Apakah Anda yakin ingin menghapus proyek {{ $project->title }}?">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </x-slot>
                                            </x-dropdown>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-white/10">
                        {{ $drafts->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>

            {{-- TAB 3: TRASH TABLE --}}
            <div x-show="tab === 'trashed'" x-cloak>
                @if ($trashed->isEmpty())
                    <div class="p-8 text-center space-y-2">
                        <p class="text-sm text-white/70">Tidak ada proyek di tempat sampah.</p>
                    </div>
                @else
                    <div class="overflow-x-auto md:overflow-visible">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left font-mono text-[11px] text-white/50 border-b border-white/10 bg-[#110D0A]">
                                    <th class="py-3 px-4 font-medium">PROYEK</th>
                                    <th class="py-3 px-4 font-medium">STATUS</th>
                                    <th class="py-3 px-4 font-medium text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach ($trashed as $project)
                                    <tr class="hover:bg-white/[0.02] transition-colors">
                                        <td class="py-3.5 px-4">
                                            <span class="font-medium text-white/60 line-through block">{{ $project->title }}</span>
                                            <span class="text-xs text-white/45">{{ $project->category->name ?? 'Tanpa kategori' }}</span>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-mono text-xs text-red-400">Dihapus</span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <x-dropdown align="right" width="44">
                                                <x-slot name="trigger">
                                                    <button type="button"
                                                            :aria-expanded="open"
                                                            class="min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-control border border-white/15 bg-[#110D0A] text-xs text-white/85 hover:text-white hover:border-white/35 transition-colors">
                                                        <span>Aksi</span>
                                                        <svg class="w-3.5 h-3.5 text-white/60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                                        </svg>
                                                    </button>
                                                </x-slot>

                                                <x-slot name="content">
                                                    <form action="{{ route('dashboard.projects.restore', $project->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-white hover:bg-white/5 transition-colors">
                                                            Restore
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('dashboard.projects.forceDelete', $project->id) }}" method="POST"
                                                          data-confirm-modal data-confirm-title="Hapus Proyek Permanen"
                                                          data-confirm-message="Apakah Anda yakin ingin menghapus proyek {{ $project->title }} secara permanen?"
                                                          class="border-t border-white/10 mt-1 pt-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                                            Hapus Permanen
                                                        </button>
                                                    </form>
                                                </x-slot>
                                            </x-dropdown>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-white/10">
                        {{ $trashed->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Right 3 cols: Operational Side Panel --}}
        <div class="xl:col-span-3 space-y-6">
            {{-- Cache & Queue Control --}}
            <div class="border border-white/10 rounded-[6px] bg-[#140F0C] p-5 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-medium text-white">Cache &amp; Queue Sistem</h2>
                    <form action="{{ route('dashboard.cache.clear') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="text-xs text-red-400 hover:text-red-300 underline">
                            Bersihkan Cache
                        </button>
                    </form>
                </div>

                <dl class="divide-y divide-white/10 font-mono text-xs">
                    @foreach ($cacheStatus as $key => $exists)
                        <div class="py-2 flex items-center justify-between">
                            <dt class="text-white/60">{{ $key }}</dt>
                            <dd class="{{ $exists ? 'text-emerald-400' : 'text-white/40' }}">
                                {{ $exists ? 'Aktif' : 'Kosong' }}
                            </dd>
                        </div>
                    @endforeach
                    <div class="py-2 flex items-center justify-between">
                        <dt class="text-white/60">queue_jobs</dt>
                        <dd class="text-white">{{ $pendingJobs }} pending / {{ $failedJobs }} failed</dd>
                    </div>
                </dl>
            </div>

            {{-- Distribusi Kategori --}}
            <div class="border border-white/10 rounded-[6px] bg-[#140F0C] p-5 space-y-4">
                <h2 class="text-sm font-medium text-white">Distribusi Kategori</h2>
                @php $maxCount = max($categories->max('projects_count') ?? 0, 1); @endphp
                <ul class="space-y-3">
                    @forelse ($categories as $category)
                        <li>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-white/80">{{ $category->name }}</span>
                                <span class="font-mono text-white/55">{{ $category->projects_count }}</span>
                            </div>
                            <div class="h-1 bg-white/10 overflow-hidden">
                                <div class="h-full bg-ember-soft" style="width: {{ ($category->projects_count / $maxCount) * 100 }}%"></div>
                            </div>
                        </li>
                    @empty
                        <li class="text-xs text-white/55">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Skill Teratas --}}
            <div class="border border-white/10 rounded-[6px] bg-[#140F0C] p-5 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-medium text-white">Skill Teratas</h2>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('dashboard.skills.index') }}" class="text-white/70 hover:text-white underline">Kelola Skill</a>
                        <a href="{{ route('dashboard.experiences.index') }}" class="text-white/70 hover:text-white underline">Experience</a>
                    </div>
                </div>
                <ul class="space-y-3">
                    @forelse ($topSkills as $skill)
                        <li>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-white/80">{{ $skill->name }}</span>
                                <span class="font-mono text-white/55">{{ $skill->level }}%</span>
                            </div>
                            <div class="h-1 bg-white/10 overflow-hidden">
                                <div class="h-full bg-white/75" style="width: {{ min(100, max(0, (int) $skill->level)) }}%"></div>
                            </div>
                        </li>
                    @empty
                        <li class="text-xs text-white/55">Belum ada skill.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('partials.confirm-script')
    <script>
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => successAlert.style.display = 'none', 5000);
        }
    </script>
@endpush
