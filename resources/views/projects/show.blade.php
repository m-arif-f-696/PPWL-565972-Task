@extends('layouts.app')
@section('title', $project->title)

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24"
         x-data="{ src: null, caption: null }" @keydown.escape.window="src = null">

  <a href="{{ route('projects.index') }}" class="text-sm text-stone-500 hover:text-stone-900 transition-colors">
    ← Kembali ke Proyek
  </a>

  <h1 class="text-4xl font-bold tracking-tight text-stone-900 mt-4 mb-3">{{ $project->title }}</h1>

  <div class="flex flex-wrap items-center gap-2 mb-6">
    @if ($project->category)
      <span class="text-sm text-stone-500 mr-2">{{ $project->category->name }}</span>
    @endif
    @if ($project->tech)
      @foreach (array_filter(array_map('trim', explode(',', $project->tech))) as $tech)
        <span class="text-xs bg-stone-100 text-stone-600 px-2 py-1 rounded">{{ $tech }}</span>
      @endforeach
    @endif
  </div>

  @if ($project->thumbnail)
    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
         class="w-full aspect-video object-cover rounded-lg border border-stone-200 mb-8">
  @endif

  <p class="text-stone-600 leading-relaxed max-w-2xl">{{ $project->description }}</p>

  @if ($project->link)
    <div class="mt-4">
      <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center text-sm font-medium text-stone-900 hover:underline">
        Kunjungi Link Proyek &rarr;
      </a>
    </div>
  @endif

  @if ($project->images->isNotEmpty())
    <div class="mt-12">
      <h2 class="text-xl font-semibold text-stone-900 mb-4">Gallery</h2>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach ($project->images as $img)
          <button type="button"
                  @click="src = @js(asset('storage/' . $img->image)); caption = @js($img->caption)"
                  class="block focus:outline-none focus:ring-2 focus:ring-stone-400 rounded-md">
            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->title }}"
                 class="w-full aspect-[4/3] object-cover rounded-md border border-stone-200 hover:border-stone-400 transition-colors">
          </button>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Lightbox --}}
  <div x-show="src" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-stone-900/70" @click="src = null"></div>
    <figure class="relative max-w-3xl w-full">
      <img :src="src" :alt="caption || @js($project->title)"
           class="w-full max-h-[80vh] object-contain rounded-lg bg-white">
      <figcaption x-show="caption" x-text="caption" class="text-sm text-stone-100 mt-2 text-center"></figcaption>
      <button type="button" @click="src = null" aria-label="Tutup"
              class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-white text-stone-700 border border-stone-200 hover:bg-stone-100 transition-colors flex items-center justify-center">
        &times;
      </button>
    </figure>
  </div>
</section>
@endsection

