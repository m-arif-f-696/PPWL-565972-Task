@extends('layouts.app')
@section('title', 'Tambah Proyek')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-2">Tambah Proyek</h2>
  <p class="text-stone-500 mb-8">Isi detail proyek yang ingin ditambahkan.</p>
  @include('projects._form')
</section>
@endsection

