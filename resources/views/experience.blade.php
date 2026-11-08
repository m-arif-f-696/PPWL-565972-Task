@extends('layouts.app')
@section('title', 'Experience')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-8">Pengalaman</h2>
  <div class="space-y-8">
    @forelse ($experiences as $exp)
      <x-timeline-item
        :period="$exp->start_year . ' — ' . ($exp->end_year ?? 'Sekarang')"
        :title="$exp->position"
        :subtitle="$exp->company"
        :description="$exp->description" />
    @empty
      <p class="text-stone-400 text-sm">Belum ada pengalaman.</p>
    @endforelse
  </div>
</section>
@endsection

