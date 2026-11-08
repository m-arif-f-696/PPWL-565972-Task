@php $isEdit = isset($project) && $project->exists; @endphp

<form action="{{ $isEdit ? route('projects.update', $project) : route('projects.store') }}"
      method="POST" enctype="multipart/form-data" class="max-w-xl space-y-6">
  @csrf
  @if ($isEdit) @method('PUT') @endif

  <div>
    <label for="title" class="block text-sm font-medium text-stone-700 mb-1.5">Judul Proyek</label>
    <input type="text" id="title" name="title" value="{{ old('title', $project->title ?? '') }}" required
           class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400" />
    @error('title') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="description" class="block text-sm font-medium text-stone-700 mb-1.5">Deskripsi</label>
    <textarea id="description" name="description" rows="4" required
              class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="tech" class="block text-sm font-medium text-stone-700 mb-1.5">Teknologi</label>
    <input type="text" id="tech" name="tech" value="{{ old('tech', $project->tech ?? '') }}"
           placeholder="Pisahkan dengan koma, contoh: HTML, Tailwind"
           class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400" />
    @error('tech') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="category_id" class="block text-sm font-medium text-stone-700 mb-1.5">Kategori</label>
    <select id="category_id" name="category_id"
            class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 bg-white focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">
      <option value="">Pilih Kategori (opsional)</option>
      @foreach ($categories ?? [] as $category)
        <option value="{{ $category->id }}" {{ old('category_id', $project->category_id ?? '') == $category->id ? 'selected' : '' }}>
          {{ $category->name }}
        </option>
      @endforeach
    </select>
    @error('category_id') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="link" class="block text-sm font-medium text-stone-700 mb-1.5">Link Proyek (opsional)</label>
    <input type="url" id="link" name="link" value="{{ old('link', $project->link ?? '') }}"
           placeholder="https://..."
           class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400" />
    @error('link') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="status" class="block text-sm font-medium text-stone-700 mb-1.5">Status</label>
    <select id="status" name="status"
            class="w-full border border-stone-300 rounded-md px-3.5 py-2.5 text-stone-800 bg-white focus:outline-none focus:ring-2 focus:ring-stone-400 focus:border-stone-400">
      <option value="draft" {{ old('status', $project->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
      <option value="published" {{ old('status', $project->status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
    </select>
    @error('status') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="thumbnail" class="block text-sm font-medium text-stone-700 mb-1.5">Thumbnail</label>

    <img id="thumb-preview" alt="Pratinjau thumbnail"
         @if ($isEdit && $project->thumbnail) src="{{ asset('storage/' . $project->thumbnail) }}" @endif
         class="w-full max-w-xs aspect-video object-cover rounded-md border border-stone-200 mb-3 {{ $isEdit && $project->thumbnail ? '' : 'hidden' }}">

    <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
           onchange="const f=this.files[0]; if(f){const p=document.getElementById('thumb-preview'); p.src=URL.createObjectURL(f); p.classList.remove('hidden');}"
           class="block w-full text-sm text-stone-600 file:mr-3 file:border-0 file:bg-stone-900 file:text-white file:px-4 file:py-2 file:rounded-md file:text-sm file:font-medium file:cursor-pointer hover:file:bg-stone-700">
    <p class="text-xs text-stone-400 mt-1.5">
      JPG, PNG, atau WEBP. Maks 2 MB, minimal 400×300 px.
      @if ($isEdit) Kosongkan jika tidak ingin mengganti. @endif
    </p>
    @error('thumbnail') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div class="flex gap-3 pt-2">
    <button type="submit"
            class="bg-stone-900 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
      Simpan Proyek
    </button>
    <a href="{{ route('dashboard.index') }}"
       class="border border-stone-300 px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
      Batal
    </a>
  </div>
</form>

