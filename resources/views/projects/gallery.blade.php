@extends('layouts.admin')

@section('title', 'Gallery | ' . $project->title)
@section('page_title', 'Gallery Proyek')

@section('content')
    @include('partials.confirm')

    @if (session('success'))
        <div class="mb-6 border-l-2 border-ember-soft bg-[#16110E] px-4 py-3 flex items-center justify-between gap-4" role="status">
            <p class="text-sm text-white">
                <strong class="font-medium text-ember-soft">Berhasil:</strong> {{ session('success') }}
            </p>
            <button type="button"
                    class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center text-white/65 hover:text-white rounded-control"
                    onclick="this.parentElement.style.display='none'"
                    aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">{{ $project->title }}</h2>
            <p class="text-sm text-white/65 mt-1">Kelola gambar dokumentasi proyek.</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Kembali ke Overview
        </a>
    </div>

    @php $count = $project->images->count(); @endphp

    <div class="border border-white/10 rounded-[6px] bg-[#140F0C] p-6 mb-8 max-w-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-medium text-white">Tambah Gambar</h3>
            <span class="font-mono text-xs {{ $count >= $limit ? 'text-red-400' : 'text-ember-soft' }}">
                {{ $count }} / {{ $limit }} gambar
            </span>
        </div>

        @if ($count >= $limit)
            <p class="text-sm text-white/65">Batas {{ $limit }} gambar sudah tercapai. Hapus salah satu gambar untuk menambah yang baru.</p>
        @else
            <form action="{{ route('projects.gallery.store', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="gallery-images" class="sr-only">Pilih file gambar</label>
                    <input id="gallery-images" type="file" name="images[]" multiple accept="image/*"
                           class="block w-full text-sm text-white/65 file:mr-3 file:border-0 file:bg-white file:text-neutral-950 file:px-4 file:py-2 file:rounded-control file:text-sm file:font-medium file:cursor-pointer hover:file:bg-neutral-200">
                </div>
                <p class="text-xs text-white/55">JPG, PNG, atau WEBP. Maks 4 MB per gambar. Sisa slot: {{ $limit - $count }}.</p>
                @error('images') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
                <button type="submit" class="hero-cta min-h-[44px] px-5 py-2.5 text-sm font-medium">
                    Upload Gambar
                </button>
            </form>
        @endif
    </div>

    @if ($project->images->isEmpty())
        <p class="text-sm text-white/60">Belum ada gambar di gallery proyek ini.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($project->images as $image)
                <div class="border border-white/10 rounded-[6px] bg-[#140F0C] overflow-hidden">
                    <img src="{{ asset('storage/' . $image->image) }}"
                         alt="{{ $image->caption ?: $project->title }}"
                         width="600" height="450"
                         class="w-full aspect-[4/3] object-cover bg-canvas">

                    <div class="p-4 space-y-3">
                        <form action="{{ route('projects.gallery.update', [$project, $image]) }}" method="POST" class="flex gap-2">
                            @csrf
                            @method('PUT')
                            <label for="caption-{{ $image->id }}" class="sr-only">Caption gambar</label>
                            <input id="caption-{{ $image->id }}" type="text" name="caption" value="{{ $image->caption }}" maxlength="150" placeholder="Caption gambar"
                                   class="min-w-0 flex-1 min-h-[40px] bg-canvas border border-white/15 rounded-control px-3 py-1.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                            <button type="submit"
                                    class="min-h-[40px] text-xs font-medium text-white border border-white/20 px-3 py-1.5 rounded-control hover:border-white/50 transition-colors">
                                Simpan
                            </button>
                        </form>

                        <form action="{{ route('projects.gallery.destroy', [$project, $image]) }}" method="POST"
                              data-confirm-modal data-confirm-title="Hapus Gambar"
                              data-confirm-message="Apakah Anda yakin ingin menghapus gambar ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="min-h-[36px] text-xs text-red-400 hover:text-red-300 transition-colors">
                                Hapus Gambar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
    @include('partials.confirm-script')
@endpush
