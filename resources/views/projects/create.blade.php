@extends('layouts.admin')

@section('title', 'Tambah Proyek')
@section('page_title', 'Tambah Proyek')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">Proyek Baru</h2>
            <p class="text-sm text-white/65 mt-1">Isi detail proyek yang ingin ditambahkan ke portofolio.</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Kembali ke Overview
        </a>
    </div>

    @include('projects._form')
@endsection
