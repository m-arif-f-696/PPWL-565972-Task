@extends('layouts.app')

@section('title', 'Pesan dari ' . $contact->name)

@section('content')
    <section class="max-w-4xl mx-auto px-6 py-24">
        <a href="{{ route('dashboard.contacts.index') }}"
            class="text-sm text-stone-500 hover:text-stone-900 transition-colors">
            ← Kembali ke Pesan Masuk
        </a>

        <div class="max-w-2xl mt-6 border border-stone-200 rounded-lg bg-white p-6">
            <div class="flex items-start justify-between gap-4 mb-5">
                <h2 class="text-xl font-semibold text-stone-900">{{ $contact->subject ?: '(Tanpa subjek)' }}</h2>
                <span class="text-xs bg-stone-100 text-stone-500 px-2 py-0.5 rounded-full whitespace-nowrap">Sudah
                    dibaca</span>
            </div>

            <dl class="text-sm space-y-2 pb-5 mb-5 border-b border-stone-100">
                <div class="flex gap-3">
                    <dt class="w-16 text-stone-400">Dari</dt>
                    <dd class="text-stone-700">{{ $contact->name }}</dd>
                </div>
                <div class="flex gap-3">
                    <dt class="w-16 text-stone-400">Email</dt>
                    <dd class="text-stone-700">{{ $contact->email }}</dd>
                </div>
                <div class="flex gap-3">
                    <dt class="w-16 text-stone-400">Waktu</dt>
                    <dd class="text-stone-700">{{ $contact->created_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>

            <p class="text-stone-700 leading-relaxed whitespace-pre-line">{{ $contact->message }}</p>
        </div>

        <div class="flex gap-3 mt-6">
            <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . ($contact->subject ?: 'Pesan Anda')) }}"
                class="bg-stone-900 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
                Balas via Email
            </a>
            <a href="{{ route('dashboard.contacts.index') }}"
                class="border border-stone-300 text-stone-600 px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
                Kembali
            </a>
        </div>
    </section>
@endsection
