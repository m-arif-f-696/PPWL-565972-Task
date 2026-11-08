@extends('layouts.app')
@section('title', 'Education')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-8">Pendidikan</h2>
  <div class="space-y-8">
    @forelse ($educations as $edu)
      <x-timeline-item
        :period="$edu->start_year . ' — ' . ($edu->end_year ?? 'Sekarang')"
        :title="$edu->degree"
        :subtitle="$edu->institution"
        :description="$edu->gpa ? 'IPK ' . $edu->gpa : null" />
    @empty
      <p class="text-stone-400 text-sm">Belum ada data pendidikan.</p>
    @endforelse
  </div>
</section>
@endsection
