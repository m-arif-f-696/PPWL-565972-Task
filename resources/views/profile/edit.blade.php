@extends('layouts.admin')

@section('title', 'Profile')
@section('page_title', 'Pengaturan Profile')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10">
        <h2 class="text-2xl font-normal text-white">Profile &amp; Keamanan</h2>
        <p class="text-sm text-white/65 mt-1">Kelola informasi akun, foto profil, dan kata sandi Anda.</p>
    </div>

    <div class="max-w-2xl space-y-10 divide-y divide-white/10">
        <div class="pt-2">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="pt-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="pt-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
