@extends('layouts.admin')

@section('title', 'Tambah Pengalaman')
@section('page_title', 'Tambah Pengalaman')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">Pengalaman Baru</h2>
            <p class="text-sm text-white/65 mt-1">Tambahkan riwayat pengalaman kerja atau proyek untuk ditampilkan di portofolio.</p>
        </div>
        <a href="{{ route('dashboard.experiences.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Daftar Pengalaman
        </a>
    </div>

    @include('admin.experiences._form')
@endsection
