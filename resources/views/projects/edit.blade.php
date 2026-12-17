@extends('layouts.admin')

@section('title', 'Edit Proyek')
@section('page_title', 'Edit Proyek')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">{{ $project->title }}</h2>
            <p class="text-sm text-white/65 mt-1">Perbarui detail informasi atau status publikasi proyek.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('projects.gallery.index', $project) }}"
               class="min-h-[40px] inline-flex items-center border border-white/20 text-white px-4 py-1.5 rounded-control text-sm hover:border-white/50 transition-colors">
                Kelola Gallery
            </a>
            <a href="{{ route('dashboard.index') }}" class="min-h-[40px] inline-flex items-center text-sm text-white/70 hover:text-white">
                &larr; Overview
            </a>
        </div>
    </div>

    @include('projects._form', ['project' => $project])
@endsection
