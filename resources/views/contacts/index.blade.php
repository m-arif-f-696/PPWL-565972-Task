@extends('layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
    <section class="max-w-4xl mx-auto px-6 py-24">
        <div class="flex items-start justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-stone-900">Pesan Masuk</h2>
                <p class="text-stone-500 mt-1">Pesan yang dikirim lewat form kontak.</p>
            </div>
            <a href="{{ route('dashboard.index') }}" class="text-sm text-stone-500 hover:text-stone-900 transition-colors">
                ← Kembali ke Dashboard
            </a>
        </div>

        @if ($contacts->isEmpty())
            <p class="text-stone-400 text-sm">Belum ada pesan masuk.</p>
        @else
            <div class="border border-stone-200 rounded-lg bg-white overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-stone-500 border-b border-stone-200">
                            <th class="py-3 px-4 font-medium">Pengirim</th>
                            <th class="py-3 px-4 font-medium">Subjek</th>
                            <th class="py-3 px-4 font-medium whitespace-nowrap">Dikirim</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($contacts as $contact)
                            <tr class="{{ $contact->is_read ? '' : 'bg-stone-50' }}">
                                <td class="py-3 px-4">
                                    <a href="{{ route('dashboard.contacts.show', $contact) }}"
                                        class="text-stone-900 hover:underline {{ $contact->is_read ? '' : 'font-semibold' }}">
                                        {{ $contact->name }}
                                    </a>
                                    <p class="text-xs text-stone-400">{{ $contact->email }}</p>
                                </td>
                                <td class="py-3 px-4 text-stone-600 {{ $contact->is_read ? '' : 'font-medium' }}">
                                    {{ $contact->subject ?: '(Tanpa subjek)' }}
                                </td>
                                <td class="py-3 px-4 text-stone-500 whitespace-nowrap"
                                    title="{{ $contact->created_at->format('d M Y, H:i') }}">
                                    {{ $contact->created_at->diffForHumans() }}
                                </td>
                                <td class="py-3 px-4">
                                    @if ($contact->is_read)
                                        <span
                                            class="text-xs bg-stone-100 text-stone-500 px-2 py-0.5 rounded-full whitespace-nowrap">Sudah
                                            dibaca</span>
                                    @else
                                        <span
                                            class="text-xs bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full whitespace-nowrap">Belum
                                            dibaca</span>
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
    </section>
@endsection
