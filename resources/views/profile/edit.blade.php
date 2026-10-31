@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-2">Profile</h2>
  <p class="text-stone-500 mb-10">Kelola informasi akun dan keamanan kamu.</p>

  <div class="max-w-xl space-y-6">
    <div class="border border-stone-200 rounded-lg p-6 bg-white">
      @include('profile.partials.update-profile-information-form')
    </div>

    <div class="border border-stone-200 rounded-lg p-6 bg-white">
      @include('profile.partials.update-password-form')
    </div>

    <div class="border border-red-200 rounded-lg p-6 bg-white">
      @include('profile.partials.delete-user-form')
    </div>
  </div>
</section>
@endsection