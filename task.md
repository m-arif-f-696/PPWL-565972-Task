Sudah saya sesuaikan dengan modul dan halaman Latihan Mandiri. Saya tetap memakai navbar atas dan `layouts.app` milikmu, jadi tidak membuat sidebar admin, dan nama route mengikuti yang sudah ada (`dashboard.index`, `projects.*`).

**1. Komponen**

`resources/views/components/stat-card.blade.php`

```blade
@props(['label', 'value', 'color' => 'text-stone-900', 'hint' => null])

<div class="border border-stone-200 rounded-lg p-5 bg-white">
  <p class="text-sm text-stone-500">{{ $label }}</p>
  <p class="text-3xl font-bold {{ $color }} mt-1">{{ $value }}</p>
  @if ($hint)
    <p class="text-xs text-stone-400 mt-1">{{ $hint }}</p>
  @endif
</div>
```

`resources/views/components/timeline-item.blade.php` (dipakai halaman Experience dan Education)

```blade
@props(['period', 'title', 'subtitle' => null, 'description' => null])

<div class="border-l-2 border-stone-300 pl-5">
  <p class="text-sm text-stone-400">{{ $period }}</p>
  <h3 class="text-lg font-semibold text-stone-900">{{ $title }}</h3>
  @if ($subtitle)
    <p class="text-stone-600">{{ $subtitle }}</p>
  @endif
  @if ($description)
    <p class="text-sm text-stone-500 mt-1">{{ $description }}</p>
  @endif
</div>
```

**2. Dashboard: statistik**

Sisipkan di `dashboard.blade.php`, tepat di bawah header "Dashboard" dan sebelum section Published. Card Published dan Draft sudah termasuk (Latihan Mandiri), dan hint di card Total menunjukkan indikator Published + Draft = Total.

```blade
{{-- Statistik --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
  <x-stat-card label="Total Proyek" :value="$totalProjects"
               :hint="$totalPublished . ' published + ' . $totalDrafts . ' draft'" />
  <x-stat-card label="Published" :value="$totalPublished" color="text-green-600" />
  <x-stat-card label="Draft" :value="$totalDrafts" color="text-amber-600" />
  <x-stat-card label="Kategori" :value="$totalCategories" />
  <x-stat-card label="Teknologi" :value="$totalTechnologies" />
  <x-stat-card label="Skill" :value="$totalSkills" />
</div>

{{-- Proyek terbaru --}}
<div class="border border-stone-200 rounded-lg bg-white p-5 mb-6">
  <h3 class="font-semibold text-stone-900 mb-4">5 Proyek Terbaru</h3>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-stone-500 border-b border-stone-200">
          <th class="py-2 pr-4 font-medium">Judul</th>
          <th class="py-2 pr-4 font-medium">Kategori</th>
          <th class="py-2 pr-4 font-medium">Status</th>
          <th class="py-2 font-medium text-right">Dibuat</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-stone-100">
        @forelse ($latestProjects as $item)
          <tr>
            <td class="py-2.5 pr-4 text-stone-900">{{ $item->title }}</td>
            <td class="py-2.5 pr-4 text-stone-600">{{ $item->category->name ?? '-' }}</td>
            <td class="py-2.5 pr-4">
              <span class="text-xs px-2 py-0.5 rounded-full {{ $item->status === 'published' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">
                {{ $item->status === 'published' ? 'Published' : 'Draft' }}
              </span>
            </td>
            <td class="py-2.5 text-right text-stone-500 whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="py-4 text-stone-400">Belum ada proyek.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Skill teratas + proyek per kategori --}}
<div class="grid md:grid-cols-2 gap-6 mb-12">
  <div class="border border-stone-200 rounded-lg bg-white p-5">
    <h3 class="font-semibold text-stone-900 mb-4">Skill Teratas</h3>
    <ul class="space-y-3">
      @forelse ($topSkills as $skill)
        <li>
          <div class="flex justify-between text-sm mb-1">
            <span class="text-stone-700">{{ $skill->name }}</span>
            <span class="text-stone-400">{{ $skill->level }}%</span>
          </div>
          <div class="h-1.5 bg-stone-100 rounded-full">
            <div class="h-1.5 bg-stone-900 rounded-full" style="width: {{ $skill->level }}%"></div>
          </div>
        </li>
      @empty
        <li class="text-sm text-stone-400">Belum ada skill.</li>
      @endforelse
    </ul>
  </div>

  <div class="border border-stone-200 rounded-lg bg-white p-5">
    <h3 class="font-semibold text-stone-900 mb-4">Proyek per Kategori</h3>
    @php $maxCount = max($categories->max('projects_count'), 1); @endphp
    <ul class="space-y-3">
      @forelse ($categories as $category)
        <li>
          <div class="flex justify-between text-sm mb-1">
            <span class="text-stone-700">{{ $category->name }}</span>
            <span class="text-stone-400">{{ $category->projects_count }}</span>
          </div>
          <div class="h-1.5 bg-stone-100 rounded-full">
            <div class="h-1.5 bg-stone-900 rounded-full" style="width: {{ ($category->projects_count / $maxCount) * 100 }}%"></div>
          </div>
        </li>
      @empty
        <li class="text-sm text-stone-400">Belum ada kategori.</li>
      @endforelse
    </ul>
  </div>
</div>
```

Di card Published dan Draft pada dashboard, tambahkan thumbnail di bagian atas card dan tombol Gallery di baris tombol:

```blade
@if ($project->thumbnail)
  <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
       class="w-full aspect-video object-cover rounded-md border border-stone-200 mb-3">
@endif

{{-- di dalam baris tombol --}}
<a href="{{ route('projects.gallery.index', $project) }}"
   class="text-sm text-stone-600 border border-stone-300 px-3 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
  Gallery
</a>
```

**3. Form proyek (dengan thumbnail)**

`resources/views/projects/_form.blade.php` dipakai bersama oleh halaman tambah dan edit.

```blade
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

  {{-- field lain milikmu (kategori, status, dll.) taruh di sini --}}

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
    <a href="{{ route('projects.index') }}"
       class="border border-stone-300 px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
      Batal
    </a>
  </div>
</form>
```

`resources/views/projects/create.blade.php`

```blade
@extends('layouts.app')
@section('title', 'Tambah Proyek')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-2">Tambah Proyek</h2>
  <p class="text-stone-500 mb-8">Isi detail proyek yang ingin ditambahkan.</p>
  @include('projects._form')
</section>
@endsection
```

`resources/views/projects/edit.blade.php`

```blade
@extends('layouts.app')
@section('title', 'Edit Proyek')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <div class="flex items-start justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-stone-900 mb-2">Edit Proyek</h2>
      <p class="text-stone-500">Perbarui detail proyek.</p>
    </div>
    <a href="{{ route('projects.gallery.index', $project) }}"
       class="border border-stone-300 text-stone-600 px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
      Kelola Gallery
    </a>
  </div>
  @include('projects._form', ['project' => $project])
</section>
@endsection
```

**4. Gallery di dashboard (tambah, edit caption, hapus)**

Supaya script modal tidak di-copy-paste ke setiap halaman, pindahkan ke satu partial. `resources/views/partials/confirm-script.blade.php`

```blade
<script>
  (() => {
    const modal = document.getElementById('confirm-modal');
    if (!modal) return;

    const overlay = document.getElementById('confirm-overlay');
    const cancelBtn = document.getElementById('confirm-cancel');
    const confirmBtn = document.getElementById('confirm-delete');
    const title = document.getElementById('modal-title');
    const message = document.getElementById('modal-message');
    let pendingForm = null;

    const open = (form) => {
      pendingForm = form;
      title.textContent = form.dataset.confirmTitle || 'Konfirmasi';
      message.textContent = form.dataset.confirmMessage || 'Apakah anda yakin ingin melanjutkan?';
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    };

    const close = () => {
      pendingForm = null;
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-confirm-modal]').forEach(form => {
      form.addEventListener('submit', (e) => { e.preventDefault(); open(form); });
    });

    cancelBtn.addEventListener('click', close);
    overlay.addEventListener('click', close);
    confirmBtn.addEventListener('click', () => pendingForm ? pendingForm.submit() : close());
  })();
</script>
```

`resources/views/projects/gallery.blade.php`

```blade
@extends('layouts.app')
@section('title', 'Gallery — ' . $project->title)

@section('content')
@if (session('success'))
  <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
    <strong class="font-bold">Success!</strong>
    <span class="block sm:inline">{{ session('success') }}</span>
    <button class="absolute top-0 right-0 px-4 py-3 text-red-500 hover:text-red-700" onclick="this.parentElement.style.display='none'">&times;</button>
  </div>
@endif

<section class="max-w-4xl mx-auto px-6 py-24">
  @include('partials.confirm')

  <div class="flex items-start justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-stone-900">Gallery</h2>
      <p class="text-stone-500 mt-1">{{ $project->title }}</p>
    </div>
    <a href="{{ route('dashboard.index') }}" class="text-sm text-stone-500 hover:text-stone-900 transition-colors">
      ← Kembali ke Dashboard
    </a>
  </div>

  @php $count = $project->images->count(); @endphp

  {{-- Upload --}}
  <div class="border border-stone-200 rounded-lg p-5 bg-white mb-8">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold text-stone-900">Tambah Gambar</h3>
      <span class="text-sm {{ $count >= $limit ? 'text-red-600' : 'text-stone-500' }}">{{ $count }} / {{ $limit }} gambar</span>
    </div>

    @if ($count >= $limit)
      <p class="text-sm text-stone-500">Batas {{ $limit }} gambar sudah tercapai. Hapus salah satu gambar untuk menambah yang baru.</p>
    @else
      <form action="{{ route('projects.gallery.store', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <input type="file" name="images[]" multiple accept="image/*"
               class="block w-full text-sm text-stone-600 file:mr-3 file:border-0 file:bg-stone-900 file:text-white file:px-4 file:py-2 file:rounded-md file:text-sm file:font-medium file:cursor-pointer hover:file:bg-stone-700">
        <p class="text-xs text-stone-400">JPG, PNG, atau WEBP. Maks 4 MB per gambar. Sisa slot: {{ $limit - $count }}.</p>
        @error('images') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        @error('images.*') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        <button type="submit"
                class="bg-stone-900 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
          Upload
        </button>
      </form>
    @endif
  </div>

  {{-- Daftar gambar --}}
  @if ($project->images->isEmpty())
    <p class="text-stone-400 text-sm">Belum ada gambar di gallery ini.</p>
  @else
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
      @foreach ($project->images as $image)
        <div class="border border-stone-200 rounded-lg bg-white overflow-hidden">
          <img src="{{ asset('storage/' . $image->image) }}"
               alt="{{ $image->caption ?: $project->title }}"
               class="w-full aspect-[4/3] object-cover">

          <div class="p-3 space-y-2">
            <form action="{{ route('projects.gallery.update', [$project, $image]) }}" method="POST" class="flex gap-2">
              @csrf
              @method('PUT')
              <input type="text" name="caption" value="{{ $image->caption }}" maxlength="150" placeholder="Caption"
                     class="min-w-0 flex-1 border border-stone-300 rounded-md px-2.5 py-1.5 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-400">
              <button type="submit"
                      class="text-sm text-stone-600 border border-stone-300 px-2.5 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                Simpan
              </button>
            </form>

            <form action="{{ route('projects.gallery.destroy', [$project, $image]) }}" method="POST"
                  data-confirm-modal data-confirm-title="Hapus Gambar"
                  data-confirm-message="Apakah anda yakin ingin menghapus gambar ini?">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="text-sm text-red-600 border border-red-200 px-3 py-1.5 rounded-md hover:bg-red-50 transition-colors">
                Delete
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</section>
@endsection

@push('scripts')
  @include('partials.confirm-script')
@endpush
```

**5. Halaman publik**

Card di `projects/index.blade.php`, sekarang dengan thumbnail dan link ke detail (tombol Edit/Delete tetap):

```blade
<div class="border border-stone-200 rounded-lg bg-white overflow-hidden">
  @if ($project->thumbnail)
    <a href="{{ route('projects.detail', $project) }}">
      <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
           class="w-full aspect-video object-cover">
    </a>
  @endif

  <div class="p-5">
    <h3 class="font-semibold text-stone-900 mb-1">
      <a href="{{ route('projects.detail', $project) }}" class="hover:underline">{{ $project->title }}</a>
    </h3>
    <p class="text-sm text-stone-600 mb-3">{{ $project->description }}</p>
    <div class="flex flex-wrap gap-2 mb-4">
      @foreach (explode(',', $project->tech) as $tech)
        <span class="text-xs bg-stone-100 text-stone-600 px-2 py-1 rounded">{{ trim($tech) }}</span>
      @endforeach
    </div>

    {{-- baris tombol Edit / Delete milikmu tetap di sini --}}
  </div>
</div>
```

`resources/views/projects/show.blade.php` adalah detail proyek dengan grid gallery dan lightbox (Alpine bawaan Breeze).

```blade
@extends('layouts.app')
@section('title', $project->title)

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24"
         x-data="{ src: null, caption: null }" @keydown.escape.window="src = null">

  <a href="{{ route('projects.index') }}" class="text-sm text-stone-500 hover:text-stone-900 transition-colors">
    ← Kembali ke Proyek
  </a>

  <h1 class="text-4xl font-bold tracking-tight text-stone-900 mt-4 mb-3">{{ $project->title }}</h1>

  <div class="flex flex-wrap items-center gap-2 mb-6">
    @if ($project->category)
      <span class="text-sm text-stone-500 mr-2">{{ $project->category->name }}</span>
    @endif
    @foreach (explode(',', $project->tech) as $tech)
      <span class="text-xs bg-stone-100 text-stone-600 px-2 py-1 rounded">{{ trim($tech) }}</span>
    @endforeach
  </div>

  @if ($project->thumbnail)
    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
         class="w-full aspect-video object-cover rounded-lg border border-stone-200 mb-8">
  @endif

  <p class="text-stone-600 leading-relaxed max-w-2xl">{{ $project->description }}</p>

  @if ($project->images->isNotEmpty())
    <div class="mt-12">
      <h2 class="text-xl font-semibold text-stone-900 mb-4">Gallery</h2>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach ($project->images as $img)
          <button type="button"
                  @click="src = @js(asset('storage/' . $img->image)); caption = @js($img->caption)"
                  class="block focus:outline-none focus:ring-2 focus:ring-stone-400 rounded-md">
            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->title }}"
                 class="w-full aspect-[4/3] object-cover rounded-md border border-stone-200 hover:border-stone-400 transition-colors">
          </button>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Lightbox --}}
  <div x-show="src" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-stone-900/70" @click="src = null"></div>
    <figure class="relative max-w-3xl w-full">
      <img :src="src" :alt="caption || @js($project->title)"
           class="w-full max-h-[80vh] object-contain rounded-lg bg-white">
      <figcaption x-show="caption" x-text="caption" class="text-sm text-stone-100 mt-2 text-center"></figcaption>
      <button type="button" @click="src = null" aria-label="Tutup"
              class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-white text-stone-700 border border-stone-200 hover:bg-stone-100 transition-colors">
        &times;
      </button>
    </figure>
  </div>
</section>
@endsection
```

`resources/views/experience.blade.php`

```blade
@extends('layouts.app')
@section('title', 'Experience')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-8">Pengalaman</h2>
  <div class="space-y-8">
    @forelse ($experiences as $exp)
      <x-timeline-item
        :period="$exp->start_year . ' — ' . ($exp->end_year ?? 'Sekarang')"
        :title="$exp->position"
        :subtitle="$exp->company"
        :description="$exp->description" />
    @empty
      <p class="text-stone-400 text-sm">Belum ada pengalaman.</p>
    @endforelse
  </div>
</section>
@endsection
```

`resources/views/education.blade.php` (versi dinamis dari halaman Education sebelumnya)

```blade
@extends('layouts.app')
@section('title', 'Education')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-24">
  <h2 class="text-3xl font-bold text-stone-900 mb-8">Pendidikan</h2>
  <div class="space-y-8">
    @forelse ($educations as $edu)
      <x-timeline-item
        :period="$edu->start_year . ' — ' . ($edu->end_year ?? 'Sekarang')"
        :title="$edu->degree"
        :subtitle="$edu->institution"
        :description="$edu->gpa ? 'IPK ' . $edu->gpa : null" />
    @empty
      <p class="text-stone-400 text-sm">Belum ada data pendidikan.</p>
    @endforelse
  </div>
</section>
@endsection
```

**6. Foto profil**

Di `profile/partials/update-profile-information-form.blade.php`, tambahkan `enctype="multipart/form-data"` pada form `profile.update`, lalu tambahkan blok ini sebelum field Nama:

```blade
<div>
  <label for="photo" class="block text-sm font-medium text-stone-700 mb-1.5">Foto Profil</label>
  <div class="flex items-center gap-4">
    <img id="photo-preview" alt="Foto profil"
         @if ($user->photo) src="{{ asset('storage/' . $user->photo) }}" @endif
         class="w-16 h-16 rounded-full object-cover border border-stone-200 {{ $user->photo ? '' : 'hidden' }}">
    <div id="photo-fallback"
         class="w-16 h-16 rounded-full bg-stone-200 text-stone-600 items-center justify-center text-xl font-semibold {{ $user->photo ? 'hidden' : 'flex' }}">
      {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>

    <input type="file" id="photo" name="photo" accept="image/*"
           onchange="const f=this.files[0]; if(f){const p=document.getElementById('photo-preview'); p.src=URL.createObjectURL(f); p.classList.remove('hidden'); document.getElementById('photo-fallback').classList.add('hidden');}"
           class="block text-sm text-stone-600 file:mr-3 file:border-0 file:bg-stone-900 file:text-white file:px-4 file:py-2 file:rounded-md file:text-sm file:font-medium file:cursor-pointer hover:file:bg-stone-700">
  </div>
  <p class="text-xs text-stone-400 mt-1.5">JPG, PNG, atau WEBP. Maks 2 MB, minimal 200×200 px.</p>
  @error('photo') <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p> @enderror
</div>
```

**7. Pendukung: route, controller, dan migration**

Perintah dan kolom yang dibutuhkan selain yang sudah ada di modul:

```bash
php artisan make:migration add_photo_to_users_table      # $table->string('photo')->nullable();
php artisan make:migration add_slug_to_projects_table    # $table->string('slug')->unique()->nullable();
```

Tambahkan `'photo'` ke `$fillable` di `User`, dan pastikan `Project` punya relasi `images()` seperti di modul.

`routes/web.php`

```php
Route::get('/experience', fn () => view('experience', [
    'experiences' => \App\Models\Experience::orderByDesc('start_year')->get(),
]))->name('experience');

Route::get('/education', fn () => view('education', [
    'educations' => \App\Models\Education::orderByDesc('start_year')->get(),
]))->name('education');

// detail publik: daftarkan sebelum resource, dan resource tanpa 'show'
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.detail');
Route::resource('projects', ProjectController::class)->except('show');

Route::middleware('auth')->prefix('projects/{project}/gallery')->name('projects.gallery.')->group(function () {
    Route::get('/', [ProjectGalleryController::class, 'index'])->name('index');
    Route::post('/', [ProjectGalleryController::class, 'store'])->name('store');
    Route::put('{image}', [ProjectGalleryController::class, 'update'])->name('update');
    Route::delete('{image}', [ProjectGalleryController::class, 'destroy'])->name('destroy');
});
```

`ProjectController@show` (draft hanya bisa dilihat kalau sudah login)

```php
public function show(Project $project)
{
    abort_if($project->status !== 'published' && ! auth()->check(), 404);

    $project->load('category', 'images');

    return view('projects.show', compact('project'));
}
```

`app/Http/Controllers/ProjectGalleryController.php` (termasuk edit caption dan batas 10 gambar)

```php
class ProjectGalleryController extends Controller
{
    private const LIMIT = 10;

    public function index(Project $project)
    {
        $project->load('images');

        return view('projects.gallery', ['project' => $project, 'limit' => self::LIMIT]);
    }

    public function store(Request $request, Project $project)
    {
        $remaining = max(self::LIMIT - $project->images()->count(), 0);

        $request->validate([
            'images'   => ['required', 'array', 'max:' . $remaining],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'images.max' => 'Maksimal ' . self::LIMIT . " gambar per project. Sisa slot: {$remaining}.",
        ]);

        $order = (int) $project->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'image'      => $file->store('projects/gallery', 'public'),
                'sort_order' => ++$order,
            ]);
        }

        return back()->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function update(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $image->update($request->validate(['caption' => 'nullable|string|max:150']));

        return back()->with('success', 'Caption diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar dihapus.');
    }
}
```

`DashboardController` (tambahkan variabel ini ke `view()` yang sudah ada, di samping `published`, `drafts`, `trashed`, dan seterusnya)

```php
'totalProjects'     => Project::count(),
'totalPublished'    => Project::published()->count(),
'totalDrafts'       => Project::draft()->count(),
'totalCategories'   => Category::count(),
'totalTechnologies' => Technology::count(),
'totalSkills'       => Skill::count(),
'latestProjects'    => Project::with('category')->latest()->take(5)->get(),
'topSkills'         => Skill::orderByDesc('level')->take(5)->get(),
'categories'        => Category::withCount('projects')->orderByDesc('projects_count')->get(),
```

Foto profil di `ProfileController@update`, ditambah rule validasi di `ProfileUpdateRequest`:

```php
// ProfileUpdateRequest::rules()
'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=200'],

// ProfileController@update, sebelum $request->user()->fill(...)
$data = $request->validated();

if ($request->hasFile('photo')) {
    if ($request->user()->photo) {
        Storage::disk('public')->delete($request->user()->photo);
    }
    $data['photo'] = $request->file('photo')->store('profile-photos', 'public');
}

$request->user()->fill($data);
```

Beberapa asumsi yang perlu kamu cek:

- Tabel `skills` punya kolom `level` (0-100). Kalau namanya lain, ganti `level` di dashboard.
- Tabel `experiences` punya kolom `position`, `company`, `start_year`, `end_year`, `description`. Tabel `educations` punya `degree`, `institution`, `start_year`, `end_year`, `gpa`. Kalau belum ada tabelnya, tampilannya bisa dicek dulu dengan data dummy.
- Status proyek hanya berisi `published` dan `draft`, sehingga Published + Draft = Total.
- Card Messages dari modul tinggal menambah satu `<x-stat-card label="Pesan" :value="$totalMessages" />` dengan `Message::count()`, kalau tabel contacts-mu sudah ada.
- `php artisan storage:link` harus sudah dijalankan, dan semua `store()` memakai disk `'public'` seperti di modul.
