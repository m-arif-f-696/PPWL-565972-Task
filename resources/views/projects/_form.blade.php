@php $isEdit = isset($project) && $project->exists; @endphp

<form action="{{ $isEdit ? route('projects.update', $project) : route('projects.store') }}"
      method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label for="title" class="block text-sm font-medium text-white/85 mb-1.5">Judul Proyek</label>
        <input type="text" id="title" name="title" value="{{ old('title', $project->title ?? '') }}" required
               class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white focus:border-white focus:ring-1 focus:ring-white" />
        @error('title') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-white/85 mb-1.5">Deskripsi</label>
        <textarea id="description" name="description" rows="4" required
                  class="w-full bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white focus:border-white focus:ring-1 focus:ring-white">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="tech" class="block text-sm font-medium text-white/85 mb-1.5">Teknologi</label>
        <input type="text" id="tech" name="tech" value="{{ old('tech', $project->tech ?? '') }}"
               placeholder="Pisahkan dengan koma, contoh: Laravel, Tailwind CSS"
               class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white" />
        @error('tech') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    @php
        $formCategories = collect([['value' => '', 'label' => 'Pilih Kategori (opsional)']])
            ->merge(collect($categories ?? [])->map(fn ($c) => ['value' => (string) $c->id, 'label' => $c->name]))
            ->all();

        $formStatuses = [
            ['value' => 'draft', 'label' => 'Draft'],
            ['value' => 'published', 'label' => 'Published'],
        ];
    @endphp

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="category_id" class="block text-sm font-medium text-white/85 mb-1.5">Kategori</label>
            <x-select-dropdown
                id="category_id"
                name="category_id"
                :value="old('category_id', $project->category_id ?? '')"
                :options="$formCategories"
                placeholder="Pilih Kategori (opsional)"
            />
            @error('category_id') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-white/85 mb-1.5">Status</label>
            <x-select-dropdown
                id="status"
                name="status"
                :value="old('status', $project->status ?? 'draft')"
                :options="$formStatuses"
                placeholder="Draft"
            />
            @error('status') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="link" class="block text-sm font-medium text-white/85 mb-1.5">Link Proyek (opsional)</label>
        <input type="url" id="link" name="link" value="{{ old('link', $project->link ?? '') }}"
               placeholder="https://..."
               class="w-full min-h-[44px] bg-[#140F0C] border border-white/15 rounded-control px-3.5 py-2.5 text-sm text-white placeholder-white/45 focus:border-white focus:ring-1 focus:ring-white" />
        @error('link') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="thumbnail" class="block text-sm font-medium text-white/85 mb-1.5">Thumbnail</label>

        <img id="thumb-preview" alt="Pratinjau thumbnail" width="320" height="180"
             @if ($isEdit && $project->thumbnail) src="{{ asset('storage/' . $project->thumbnail) }}" @endif
             class="w-full max-w-xs aspect-video object-cover rounded-control border border-white/15 mb-3 bg-canvas {{ $isEdit && $project->thumbnail ? '' : 'hidden' }}">

        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
               onchange="const f=this.files[0]; if(f){const p=document.getElementById('thumb-preview'); p.src=URL.createObjectURL(f); p.classList.remove('hidden');}"
               class="block w-full text-sm text-white/65 file:mr-3 file:border-0 file:bg-white file:text-neutral-950 file:px-4 file:py-2 file:rounded-control file:text-sm file:font-medium file:cursor-pointer hover:file:bg-neutral-200">
        <p class="text-xs text-white/55 mt-2">
            JPG, PNG, atau WEBP. Maks 2 MB, minimal 400x300 px.
            @if ($isEdit) Kosongkan jika tidak ingin mengganti. @endif
        </p>
        @error('thumbnail') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit"
                class="hero-cta min-h-[44px] px-6 py-2.5 text-sm font-medium">
            Simpan Proyek
        </button>
        <a href="{{ route('dashboard.index') }}"
           class="min-h-[44px] inline-flex items-center border border-white/20 px-5 py-2.5 rounded-control text-sm text-white hover:border-white/50 transition-colors">
            Batal
        </a>
    </div>
</form>
