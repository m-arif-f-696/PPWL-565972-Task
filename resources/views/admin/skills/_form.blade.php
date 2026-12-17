@php $isEdit = isset($skill) && $skill->exists; @endphp

<form action="{{ $isEdit ? route('dashboard.skills.update', $skill) : route('dashboard.skills.store') }}"
      method="POST"
      class="max-w-xl space-y-6"
      x-data="{ level: {{ (int) old('level', $skill->level ?? 80) }} }">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label for="skill-name" class="block text-sm font-medium text-white/85 mb-1.5">Nama Skill</label>
        <input type="text"
               id="skill-name"
               name="name"
               value="{{ old('name', $skill->name ?? '') }}"
               required
               placeholder="Contoh: PHP & Laravel"
               class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">
        @error('name') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="skill-description" class="block text-sm font-medium text-white/85 mb-1.5">Deskripsi Singkat (opsional)</label>
        <textarea id="skill-description"
                  name="description"
                  rows="3"
                  placeholder="Contoh: Pengembangan REST API, Eloquent ORM, dan sistem autentikasi."
                  class="w-full bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white">{{ old('description', $skill->description ?? '') }}</textarea>
        @error('description') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label for="skill-level-input" class="block text-sm font-medium text-white/85">Tingkat Penguasaan (%)</label>
            <span class="font-mono text-xs text-ember-soft" x-text="level + '%'"></span>
        </div>

        <div class="grid sm:grid-cols-12 gap-4 items-center">
            <div class="sm:col-span-8">
                <input type="range"
                       aria-label="Geser tingkat penguasaan"
                       min="0"
                       max="100"
                       x-model.number="level"
                       class="w-full accent-[#E04F1F]">
            </div>
            <div class="sm:col-span-4">
                <input type="number"
                       id="skill-level-input"
                       name="level"
                       min="0"
                       max="100"
                       x-model.number="level"
                       required
                       class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2 text-sm text-white text-center font-mono focus:border-white focus:ring-1 focus:ring-white">
            </div>
        </div>

        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ([50 => 'Dasar (50%)', 75 => 'Menengah (75%)', 85 => 'Mahir (85%)', 95 => 'Ahli (95%)'] as $preset => $label)
                <button type="button"
                        @click="level = {{ $preset }}"
                        :class="Number(level) === {{ $preset }} ? 'border-ember-soft text-white bg-white/10' : 'border-white/15 text-white/65 hover:text-white'"
                        class="min-h-[34px] px-2.5 py-1 rounded-control border text-xs transition-colors">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @error('level') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="hero-cta min-h-[44px] px-6 py-2.5 text-sm font-medium">
            Simpan Skill
        </button>
        <a href="{{ route('dashboard.skills.index') }}"
           class="min-h-[44px] inline-flex items-center border border-white/20 px-5 py-2.5 rounded-control text-sm text-white hover:border-white/50 transition-colors">
            Batal
        </a>
    </div>
</form>
