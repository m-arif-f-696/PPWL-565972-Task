@extends('layouts.admin')

@section('title', 'Pesan dari ' . $contact->name)
@section('page_title', 'Detail Pesan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('dashboard.contacts.index') }}"
           class="min-h-[44px] inline-flex items-center text-sm text-white/70 hover:text-white transition-colors">
            &larr; Kembali ke Pesan Masuk
        </a>
    </div>

    <div class="max-w-2xl border border-white/10 rounded-[6px] bg-[#140F0C] p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
            <h2 class="text-2xl font-normal text-white">{{ $contact->subject ?: '(Tanpa subjek)' }}</h2>
            <span class="font-mono text-xs text-white/55">Sudah dibaca</span>
        </div>

        <dl class="text-sm space-y-2.5 pb-6 mb-6 border-b border-white/10">
            <div class="flex gap-3">
                <dt class="w-20 font-mono text-xs text-white/55 pt-0.5">Dari</dt>
                <dd class="text-white">{{ $contact->name }}</dd>
            </div>
            <div class="flex gap-3">
                <dt class="w-20 font-mono text-xs text-white/55 pt-0.5">Email</dt>
                <dd class="text-white">{{ $contact->email }}</dd>
            </div>
            <div class="flex gap-3">
                <dt class="w-20 font-mono text-xs text-white/55 pt-0.5">Waktu</dt>
                <dd class="font-mono text-xs text-white/60 pt-0.5">{{ $contact->created_at->format('d M Y, H:i') }}</dd>
            </div>
        </dl>

        <p class="text-base text-white/80 leading-relaxed whitespace-pre-line">{{ $contact->message }}</p>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . ($contact->subject ?: 'Pesan Anda')) }}"
           class="hero-cta min-h-[44px] inline-flex items-center px-5 py-2.5 text-sm font-medium">
            Balas via Email
        </a>
        <a href="{{ route('dashboard.contacts.index') }}"
           class="min-h-[44px] inline-flex items-center border border-white/20 text-white px-5 py-2.5 rounded-control text-sm hover:border-white/50 transition-colors">
            Kembali
        </a>
    </div>
@endsection
