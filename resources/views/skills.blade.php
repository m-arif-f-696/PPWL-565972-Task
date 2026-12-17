@extends('layouts.app')

@section('title', 'Skills & Stack')

@section('content')
    <div x-data="{
        query: '',
        minLevel: 0,
        skills: @js($skills),
        get filteredSkills() {
            const q = this.query.trim().toLowerCase();
            return this.skills.filter((s) => {
                const matchesQuery = !q || s.name.toLowerCase().includes(q) || (s.description && s.description.toLowerCase().includes(q));
                const matchesLevel = Number(s.level) >= Number(this.minLevel);
                return matchesQuery && matchesLevel;
            });
        }
    }">
        {{-- Section 1: Skills Matrix on #110D0A --}}
        <section class="bg-[#110D0A] py-20 lg:py-24">
            <div class="site-wrap">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 border-b border-white/10">
                    <div class="space-y-3 max-w-2xl">
                        <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Peta Kemampuan</p>
                        <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] text-white">Keahlian &amp; Teknologi</h1>
                        <p class="text-base text-white/70">
                            Daftar keahlian inti dan teknologi yang digunakan pada proyek-proyek dalam portofolio ini.
                        </p>
                    </div>

                    <a href="{{ route('projects.index') }}"
                       class="hero-cta min-h-[44px] shrink-0 inline-flex items-center px-5 py-2.5 text-sm font-medium">
                        Filter Proyek Berdasarkan Tech
                    </a>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 py-8">
                    <h2 class="text-2xl font-normal tracking-tight text-white">Daftar Keahlian</h2>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <div>
                            <label for="skill-search" class="sr-only">Cari keahlian</label>
                            <input id="skill-search"
                                   type="search"
                                   x-model="query"
                                   placeholder="Cari keahlian..."
                                   class="w-full sm:w-56 min-h-[44px] bg-[#181310] border border-white/15 rounded-control px-3.5 py-2 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                        </div>

                        <div class="w-full sm:w-56" @select-changed="minLevel = Number($event.detail.value)">
                            <label for="skill-level" class="sr-only">Filter tingkat keahlian</label>
                            <x-select-dropdown
                                id="skill-level"
                                value="0"
                                align="right"
                                :options="[
                                    ['value' => '0', 'label' => 'Semua Tingkat'],
                                    ['value' => '80', 'label' => 'Tingkat Mahir (80%+)'],
                                    ['value' => '85', 'label' => 'Sangat Mahir (85%+)'],
                                ]"
                            />
                        </div>
                    </div>
                </div>

                @if (count($skills) === 0)
                    <p class="text-base text-white/65 py-6 border-t border-white/10">Belum ada data keahlian di basis data.</p>
                @else
                    <div x-show="filteredSkills.length === 0" x-cloak class="py-10 border-t border-white/10 text-center space-y-3">
                        <p class="text-base text-white/65">Tidak ada keahlian yang cocok dengan filter saat ini.</p>
                        <button type="button"
                                @click="query = ''; minLevel = 0"
                                class="min-h-[44px] px-4 py-2 rounded-control border border-white/20 text-sm text-white hover:border-white/50 transition-colors">
                            Reset Filter Keahlian
                        </button>
                    </div>

                    <div x-show="filteredSkills.length > 0" class="divide-y divide-white/10 border-t border-b border-white/10">
                        <template x-for="skill in filteredSkills" :key="skill.name">
                            <article class="py-6 grid md:grid-cols-12 gap-4 items-center">
                                <div class="md:col-span-4">
                                    <h3 class="text-lg font-normal text-white" x-text="skill.name"></h3>
                                </div>
                                <div class="md:col-span-5">
                                    <p x-show="skill.description" class="text-base text-white/65" x-text="skill.description"></p>
                                </div>
                                <div class="md:col-span-3 flex items-center gap-4">
                                    <div class="flex-1 h-1.5 bg-white/10 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-[#D9380F] to-[#FB923C]"
                                             :style="`width: ${Math.min(100, Math.max(0, Number(skill.level)))}%`"></div>
                                    </div>
                                    <span class="font-mono text-xs text-ember-soft w-10 text-right" x-text="skill.level + '%'"></span>
                                </div>
                            </article>
                        </template>
                    </div>
                @endif
            </div>
        </section>

        {{-- Section 2: Technology Ecosystem on contrasting ground #16110E --}}
        <section class="bg-[#16110E] py-20 lg:py-24">
            <div class="site-wrap">
                <h2 class="text-2xl sm:text-3xl font-normal tracking-tight text-white mb-10">Ekosistem Teknologi Terdaftar</h2>

                @if ($technologies->isEmpty())
                    <p class="text-base text-white/65">Belum ada data teknologi yang terhubung dengan proyek.</p>
                @else
                    <div class="divide-y divide-white/10 border-t border-b border-white/10">
                        @foreach ($technologies as $tech)
                            <a href="{{ route('projects.index', ['technology' => $tech->id]) }}"
                               class="py-5 grid grid-cols-12 gap-4 items-center hover-lift group">
                                <div class="col-span-6 sm:col-span-5 flex items-center gap-3">
                                    <span class="w-2.5 h-2.5 rounded-[2px] shrink-0"
                                          style="background-color: {{ $tech->color ?: '#E04F1F' }}"
                                          aria-hidden="true"></span>
                                    <h3 class="text-lg font-normal text-white group-hover:text-ember-soft transition-colors">{{ $tech->name }}</h3>
                                </div>
                                <div class="col-span-4 sm:col-span-5 font-mono text-xs text-white/60">
                                    {{ $tech->projects_count }} proyek terbit
                                </div>
                                <div class="col-span-2 text-right font-mono text-xs text-ember-soft">
                                    Lihat &rarr;
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
