@extends('layouts.app')
@section('title', 'Gallery — ' . $project->title)

@section('content')
@if (session('success'))
  <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
    <strong class="font-bold">Success!</strong>
    <span class="block sm:inline">{{ session('success') }}</span>
    <button class="absolute top-0 right-0 px-4 py-3 text-red-500 hover:text-red-700" onclick="this.parentElement.style.display='none'">&times;</button>
  </div>
@endif

<section class="max-w-4xl mx-auto px-6 py-24">
  @include('partials.confirm')

  <div class="flex items-start justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-stone-900">Gallery</h2>
      <p class="text-stone-500 mt-1">{{ $project->title }}</p>
    </div>
    <a href="{{ route('dashboard.index') }}" class="text-sm text-stone-500 hover:text-stone-900 transition-colors">
      ← Kembali ke Dashboard
    </a>
  </div>

  @php $count = $project->images->count(); @endphp

  {{-- Upload --}}
  <div class="border border-stone-200 rounded-lg p-5 bg-white mb-8">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold text-stone-900">Tambah Gambar</h3>
      <span class="text-sm {{ $count >= $limit ? 'text-red-600' : 'text-stone-500' }}">{{ $count }} / {{ $limit }} gambar</span>
    </div>

    @if ($count >= $limit)
      <p class="text-sm text-stone-500">Batas {{ $limit }} gambar sudah tercapai. Hapus salah satu gambar untuk menambah yang baru.</p>
    @else
      <form action="{{ route('projects.gallery.store', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <input type="file" name="images[]" multiple accept="image/*"
               class="block w-full text-sm text-stone-600 file:mr-3 file:border-0 file:bg-stone-900 file:text-white file:px-4 file:py-2 file:rounded-md file:text-sm file:font-medium file:cursor-pointer hover:file:bg-stone-700">
        <p class="text-xs text-stone-400">JPG, PNG, atau WEBP. Maks 4 MB per gambar. Sisa slot: {{ $limit - $count }}.</p>
        @error('images') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        @error('images.*') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        <button type="submit"
                class="bg-stone-900 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
          Upload
        </button>
      </form>
    @endif
  </div>

  {{-- Daftar gambar --}}
  @if ($project->images->isEmpty())
    <p class="text-stone-400 text-sm">Belum ada gambar di gallery ini.</p>
  @else
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
      @foreach ($project->images as $image)
        <div class="border border-stone-200 rounded-lg bg-white overflow-hidden">
          <img src="{{ asset('storage/' . $image->image) }}"
               alt="{{ $image->caption ?: $project->title }}"
               class="w-full aspect-[4/3] object-cover">

          <div class="p-3 space-y-2">
            <form action="{{ route('projects.gallery.update', [$project, $image]) }}" method="POST" class="flex gap-2">
              @csrf
              @method('PUT')
              <input type="text" name="caption" value="{{ $image->caption }}" maxlength="150" placeholder="Caption"
                     class="min-w-0 flex-1 border border-stone-300 rounded-md px-2.5 py-1.5 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-400">
              <button type="submit"
                      class="text-sm text-stone-600 border border-stone-300 px-2.5 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                Simpan
              </button>
            </form>

            <form action="{{ route('projects.gallery.destroy', [$project, $image]) }}" method="POST"
                  data-confirm-modal data-confirm-title="Hapus Gambar"
                  data-confirm-message="Apakah anda yakin ingin menghapus gambar ini?">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="text-sm text-red-600 border border-red-200 px-3 py-1.5 rounded-md hover:bg-red-50 transition-colors">
                Delete
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</section>
@endsection

@push('scripts')
  @include('partials.confirm-script')
@endpush

