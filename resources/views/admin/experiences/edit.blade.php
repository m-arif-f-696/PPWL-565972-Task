@extends('layouts.admin')

@section('title', 'Edit Pengalaman')
@section('page_title', 'Edit Pengalaman')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">{{ $experience->position }}</h2>
            <p class="text-sm text-white/65 mt-1">{{ $experience->company }}</p>
        </div>
        <a href="{{ route('dashboard.experiences.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Daftar Pengalaman
        </a>
    </div>

    @include('admin.experiences._form', ['experience' => $experience])
@endsection
