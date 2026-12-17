@extends('layouts.admin')

@section('title', 'Kelola Pengalaman')
@section('page_title', 'Kelola Pengalaman')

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

    <div class="mb-6 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">Riwayat Pengalaman</h2>
            <p class="text-sm text-white/65 mt-1">Kelola pengalaman kerja, magang, atau peran proyek yang tampil di portofolio.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard.experiences.create') }}"
               class="hero-cta min-h-[40px] inline-flex items-center px-4 py-2 text-sm font-medium">
                + Tambah Pengalaman
            </a>
            <a href="{{ route('dashboard.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
                &larr; Overview
            </a>
        </div>
    </div>

    @if ($experiences->isEmpty())
        <div class="border border-white/10 rounded-[6px] bg-[#140F0C] p-8 text-center space-y-3">
            <p class="text-sm text-white/70">Belum ada pengalaman yang dicatat.</p>
            <a href="{{ route('dashboard.experiences.create') }}"
               class="hero-cta inline-flex items-center min-h-[40px] px-4 py-2 text-sm font-medium">
                Tambah Pengalaman Pertama
            </a>
        </div>
    @else
        <div class="border border-white/10 rounded-[6px] bg-[#140F0C] overflow-x-auto md:overflow-visible">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left font-mono text-[11px] text-white/50 border-b border-white/10 bg-[#110D0A]">
                        <th class="py-3 px-4 font-medium">POSISI &amp; PERUSAHAAN</th>
                        <th class="py-3 px-4 font-medium">PERIODE</th>
                        <th class="py-3 px-4 font-medium hidden lg:table-cell">DESKRIPSI</th>
                        <th class="py-3 px-4 font-medium text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($experiences as $exp)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-white">{{ $exp->position }}</p>
                                <p class="text-xs text-white/55">{{ $exp->company }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap font-mono text-xs text-ember-soft">
                                {{ $exp->start_year }} - {{ $exp->end_year ?? 'Sekarang' }}
                            </td>
                            <td class="py-3.5 px-4 hidden lg:table-cell text-white/65 max-w-md truncate">
                                {{ $exp->description ?: '-' }}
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
                                        <x-dropdown-link href="{{ route('dashboard.experiences.edit', $exp) }}">Edit Pengalaman</x-dropdown-link>
                                        <form action="{{ route('dashboard.experiences.destroy', $exp) }}" method="POST"
                                              data-confirm-modal data-confirm-title="Hapus Pengalaman"
                                              data-confirm-message="Apakah Anda yakin ingin menghapus pengalaman {{ $exp->position }} di {{ $exp->company }}?"
                                              class="border-t border-white/10 mt-1 pt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full text-left flex items-center min-h-[38px] px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                                Hapus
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
    @endif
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
