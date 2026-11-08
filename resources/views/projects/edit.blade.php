@extends('layouts.app')
@section('title', 'Edit Proyek')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <div class="flex items-start justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-stone-900 mb-2">Edit Proyek</h2>
      <p class="text-stone-500">Perbarui detail proyek.</p>
    </div>
    <a href="{{ route('projects.gallery.index', $project) }}"
       class="border border-stone-300 text-stone-600 px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
      Kelola Gallery
    </a>
  </div>
  @include('projects._form', ['project' => $project])
</section>
@endsection

