@php
    $isEdit = isset($experience) && $experience->exists;
    $currentYear = (int) date('Y') + 1;
    $yearOptions = collect(range($currentYear, 2015))->map(fn ($y) => [
        'value' => (string) $y,
        'label' => (string) $y,
    ])->all();

    $endYearOptions = collect([['value' => '', 'label' => 'Sekarang (Masih berlangsung)']])
        ->merge($yearOptions)
        ->all();
@endphp

<form action="{{ $isEdit ? route('dashboard.experiences.update', $experience) : route('dashboard.experiences.store') }}"
      method="POST"
      class="max-w-2xl space-y-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="exp-position" class="block text-sm font-medium text-white/85 mb-1.5">Posisi / Peran</label>
            <input type="text"
                   id="exp-position"
                   name="position"
                   value="{{ old('position', $experience->position ?? '') }}"
                   required
                   placeholder="Contoh: Full-stack Web Developer"
                   class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
            @error('position') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="exp-company" class="block text-sm font-medium text-white/85 mb-1.5">Perusahaan / Instansi</label>
            <input type="text"
                   id="exp-company"
                   name="company"
                   value="{{ old('company', $experience->company ?? '') }}"
                   required
                   placeholder="Contoh: Digital Creative Agency"
                   class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
            @error('company') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="exp-start-year" class="block text-sm font-medium text-white/85 mb-1.5">Tahun Mulai</label>
            <x-select-dropdown
                id="exp-start-year"
                name="start_year"
                :value="old('start_year', $experience->start_year ?? date('Y'))"
                :options="$yearOptions"
                placeholder="Pilih tahun mulai"
            />
            @error('start_year') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="exp-end-year" class="block text-sm font-medium text-white/85 mb-1.5">Tahun Selesai</label>
            <x-select-dropdown
                id="exp-end-year"
                name="end_year"
                :value="old('end_year', $experience->end_year ?? '')"
                :options="$endYearOptions"
                placeholder="Sekarang (Masih berlangsung)"
            />
            @error('end_year') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="exp-description" class="block text-sm font-medium text-white/85 mb-1.5">Deskripsi Tanggung Jawab (opsional)</label>
        <textarea id="exp-description"
                  name="description"
                  rows="4"
                  placeholder="Ringkas tanggung jawab utama, stack yang dipakai, dan hasil yang dikerjakan."
                  class="w-full bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">{{ old('description', $experience->description ?? '') }}</textarea>
        @error('description') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="hero-cta min-h-[44px] px-6 py-2.5 text-sm font-medium">
            Simpan Pengalaman
        </button>
        <a href="{{ route('dashboard.experiences.index') }}"
           class="min-h-[44px] inline-flex items-center border border-white/20 px-5 py-2.5 rounded-control text-sm text-white hover:border-white/50 transition-colors">
            Batal
        </a>
    </div>
</form>
