@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('page_title', 'Pesan Masuk')

@section('content')
    <div class="mb-8 pb-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-normal text-white">Kotak Masuk Kontak</h2>
            <p class="text-sm text-white/65 mt-1">Pesan yang dikirim melalui formulir kontak portofolio.</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="text-sm text-white/70 hover:text-white transition-colors">
            &larr; Kembali ke Overview
        </a>
    </div>

    @if ($contacts->isEmpty())
        <p class="text-sm text-white/60">Belum ada pesan masuk saat ini.</p>
    @else
        <div class="border border-white/10 rounded-[6px] bg-[#140F0C] overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left font-mono text-[11px] text-white/50 border-b border-white/10 bg-[#110D0A]">
                        <th class="py-3 px-4 font-medium">PENGIRIM</th>
                        <th class="py-3 px-4 font-medium">SUBJEK</th>
                        <th class="py-3 px-4 font-medium whitespace-nowrap">DIKIRIM</th>
                        <th class="py-3 px-4 font-medium">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($contacts as $contact)
                        <tr class="{{ $contact->is_read ? '' : 'bg-white/[0.02]' }} hover:bg-white/[0.03] transition-colors">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('dashboard.contacts.show', $contact) }}"
                                   class="text-white hover:text-ember-soft transition-colors {{ $contact->is_read ? '' : 'font-semibold' }}">
                                    {{ $contact->name }}
                                </a>
                                <p class="font-mono text-xs text-white/55 mt-0.5">{{ $contact->email }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-white/70 {{ $contact->is_read ? '' : 'text-white font-medium' }}">
                                <a href="{{ route('dashboard.contacts.show', $contact) }}" class="hover:text-ember-soft transition-colors">
                                    {{ $contact->subject ?: '(Tanpa subjek)' }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-white/55 whitespace-nowrap"
                                title="{{ $contact->created_at->format('d M Y, H:i') }}">
                                {{ $contact->created_at->diffForHumans() }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($contact->is_read)
                                    <span class="font-mono text-xs text-white/55 whitespace-nowrap">Sudah dibaca</span>
                                @else
                                    <span class="font-mono text-xs text-ember-soft whitespace-nowrap">Belum dibaca</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $contacts->onEachSide(1)->links('pagination::tailwind') }}
        </div>
    @endif
@endsection
