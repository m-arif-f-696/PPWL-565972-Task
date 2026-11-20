@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="max-w-4xl mx-auto px-6 py-24">
        <h2 class="text-3xl font-bold text-stone-900 mb-2">Hubungi Saya</h2>
        <p class="text-stone-500 mb-8">Punya pertanyaan atau ingin berkolaborasi? Kirim pesan lewat form di bawah ini.</p>

        @if (session('success'))
            <div class="max-w-xl bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md relative mb-6"
                role="alert" id="success-alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
                <button type="button" class="absolute top-0 right-0 px-4 py-3 text-green-700 hover:text-green-900"
                    onclick="this.parentElement.style.display='none'" aria-label="Tutup">&times;</button>
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="max-w-xl space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                    class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">
                @error('name')
                    <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-stone-700 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    autocomplete="email"
                    class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">
                @error('email')
                    <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="block text-sm font-medium text-stone-700 mb-1.5">Subjek</label>
                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                    class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">
                @error('subject')
                    <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-stone-700 mb-1.5">Pesan</label>
                <textarea id="message" name="message" rows="5" required
                    class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="bg-stone-900 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
                    Kirim Pesan
                </button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
    <script>
        // Sembunyikan notifikasi sukses setelah 5 detik
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => successAlert.style.display = 'none', 5000);
        }
    </script>
@endpush
