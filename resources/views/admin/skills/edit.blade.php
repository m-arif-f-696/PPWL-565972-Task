@extends('layouts.admin')

@section('title', 'Edit Skill')
@section('page_title', 'Edit Skill')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">{{ $skill->name }}</h2>
            <p class="text-sm text-white/65 mt-1">Perbarui detail keahlian dan tingkat penguasaan.</p>
        </div>
        <a href="{{ route('dashboard.skills.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Daftar Skill
        </a>
    </div>

    @include('admin.skills._form', ['skill' => $skill])
@endsection
