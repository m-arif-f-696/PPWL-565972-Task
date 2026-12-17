@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="site-wrap py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-5 space-y-6">
                <p class="font-mono text-xs text-ember-soft uppercase tracking-wider">Kontak Langsung</p>
                <h1 class="text-4xl sm:text-5xl font-normal tracking-[-0.025em] text-white">Hubungi Saya</h1>
                <p class="text-base text-white/70 leading-relaxed">
                    Punya kebutuhan proyek web, pertanyaan teknis, atau rencana kolaborasi? Kirim pesan lewat formulir di samping dan pesan akan tersimpan langsung di sistem.
                </p>

                <dl class="divide-y divide-white/10 border-t border-b border-white/10 text-sm pt-2">
                    <div class="py-4 flex justify-between gap-4">
                        <dt class="font-mono text-xs text-white/55">Lokasi</dt>
                        <dd class="text-white">Yogyakarta, Indonesia</dd>
                    </div>
                    <div class="py-4 space-y-1">
                        <dt class="font-mono text-xs text-white/55">Topik Relevan</dt>
                        <dd class="text-white/75">Pengembangan aplikasi Laravel, antarmuka web, dan diskusi proyek tim.</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-7">
                @if (session('success'))
                    <div class="mb-6 border-l-2 border-ember-soft bg-[#181310] px-4 py-3 flex items-center justify-between gap-4"
                         role="status" id="success-alert">
                        <p class="text-sm text-white">
                            <strong class="font-medium text-ember-soft">Terkirim:</strong> {{ session('success') }}
                        </p>
                        <button type="button"
                                class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center text-white/65 hover:text-white rounded-control"
                                onclick="this.parentElement.style.display='none'"
                                aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-white/85 mb-2">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                                   placeholder="Nama Anda"
                                   class="w-full min-h-[44px] bg-[#181310] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                            @error('name')
                                <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-white/85 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="email@example.com"
                                   class="w-full min-h-[44px] bg-[#181310] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                            @error('email')
                                <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-white/85 mb-2">Subjek</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                               placeholder="Ringkasan topik pesan"
                               class="w-full min-h-[44px] bg-[#181310] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
                        @error('subject')
                            <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-white/85 mb-2">Pesan</label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="Tulis detail kebutuhan atau pertanyaan Anda..."
                                  class="w-full bg-[#181310] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="hero-cta min-h-[44px] px-6 py-2.5 text-sm font-medium">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => successAlert.style.display = 'none', 5000);
        }
    </script>
@endpush
