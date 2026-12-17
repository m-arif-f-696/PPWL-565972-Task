@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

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
            <h2 class="text-2xl font-normal text-white">Kategori Proyek</h2>
            <p class="text-sm text-white/65 mt-1">Tambah atau ubah nama kategori. Perubahan otomatis memperbarui cache portofolio publik.</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Overview
        </a>
    </div>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <form action="{{ route('dashboard.categories.store') }}" method="POST"
              class="lg:col-span-4 border border-white/10 rounded-[6px] bg-[#140F0C] p-6 space-y-4">
            @csrf
            <h3 class="text-base font-medium text-white">Tambah Kategori Baru</h3>
            <div>
                <label for="new-category-name" class="block text-sm font-medium text-white/85 mb-1.5">Nama Kategori</label>
                <input type="text"
                       id="new-category-name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Cloud & DevOps"
                       class="w-full min-h-[44px] bg-[#0D0A08] border border-white/15 rounded-control px-3.5 py-2 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                @error('name') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="hero-cta min-h-[44px] px-5 py-2 text-sm font-medium">
                Simpan Kategori
            </button>
        </form>

        <div class="lg:col-span-8 border border-white/10 rounded-[6px] bg-[#140F0C] overflow-x-auto">
            @if ($categories->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm text-white/65">Belum ada kategori.</p>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left font-mono text-[11px] text-white/50 border-b border-white/10 bg-[#110D0A]">
                            <th class="py-3 px-4 font-medium">NAMA KATEGORI</th>
                            <th class="py-3 px-4 font-medium">SLUG</th>
                            <th class="py-3 px-4 font-medium">PROYEK</th>
                            <th class="py-3 px-4 font-medium text-right">HAPUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($categories as $category)
                            <tr>
                                <td class="py-3 px-4">
                                    <form action="{{ route('dashboard.categories.update', $category) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <label for="cat-{{ $category->id }}" class="sr-only">Nama kategori {{ $category->name }}</label>
                                        <input id="cat-{{ $category->id }}"
                                               type="text"
                                               name="name"
                                               value="{{ $category->name }}"
                                               required
                                               class="min-w-[160px] flex-1 min-h-[38px] bg-[#0D0A08] border border-white/15 rounded-control px-3 py-1.5 text-sm text-white focus:border-white focus:ring-1 focus:ring-white">
                                        <button type="submit"
                                                class="min-h-[38px] px-3 py-1.5 rounded-control border border-white/20 text-xs text-white hover:border-white/50 transition-colors">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-white/60">{{ $category->slug }}</td>
                                <td class="py-3 px-4 font-mono text-xs text-white/80">{{ $category->projects_count }}</td>
                                <td class="py-3 px-4 text-right">
                                    <form action="{{ route('dashboard.categories.destroy', $category) }}" method="POST"
                                          data-confirm-modal data-confirm-title="Hapus Kategori"
                                          data-confirm-message="Apakah Anda yakin ingin menghapus kategori {{ $category->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-[36px] px-2.5 py-1 text-xs text-red-400 hover:text-red-300">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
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
