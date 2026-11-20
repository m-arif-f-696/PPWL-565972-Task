@extends('layouts.app')

@section('title', 'Dashboard Proyek')

@section('content')
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative overflow-hidden"
            role="alert" id="success-alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
            <button class="absolute top-0 right-0 px-4 py-3 text-red-500 hover:text-red-700 cursor-pointer"
                onclick="this.parentElement.style.display='none'">&times;</button>
        </div>
    @endif

    <section class="max-w-4xl mx-auto px-6 py-24">
        @include('partials.confirm')

        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-stone-900">Dashboard</h2>
            <div class="flex gap-2">
                <a href="{{ route('projects.create') }}"
                    class="nav-link-btn bg-stone-900 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">+
                    Tambah Proyek</a>
                <a href="{{ route('projects.index') }}"
                    class="nav-link-btn border border-stone-300 text-stone-600 px-5 py-2.5 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
                    ← Kembali ke Proyek
                </a>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <x-stat-card label="Total Proyek" :value="$totalProjects" :hint="$totalPublished . ' published + ' . $totalDrafts . ' draft'" />
            <x-stat-card label="Published" :value="$totalPublished" color="text-green-600" />
            <x-stat-card label="Draft" :value="$totalDrafts" color="text-amber-600" />
            <x-stat-card label="Kategori" :value="$totalCategories" />
            <x-stat-card label="Teknologi" :value="$totalTechnologies" />
            <x-stat-card label="Skill" :value="$totalSkills" />
            <x-stat-card label="Total Kontak" :value="$totalContacts" />
            <x-stat-card label="Belum Dibaca" :value="$totalUnreadContacts" color="text-red-600" />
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
                                <td class="py-2.5 pr-4 text-stone-900">
                                    <a href="{{ route('projects.detail', $item) }}" class="hover:underline font-medium">
                                        {{ $item->title }}
                                    </a>
                                </td>
                                <td class="py-2.5 pr-4 text-stone-600">{{ $item->category->name ?? '-' }}</td>
                                <td class="py-2.5 pr-4">
                                    <span
                                        class="text-xs px-2 py-0.5 rounded-full {{ $item->status === 'published' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $item->status === 'published' ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="py-2.5 text-right text-stone-500 whitespace-nowrap">
                                    {{ $item->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-stone-400">Belum ada proyek.</td>
                            </tr>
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
                @php $maxCount = max($categories->max('projects_count') ?? 0, 1); @endphp
                <ul class="space-y-3">
                    @forelse ($categories as $category)
                        <li>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-stone-700">{{ $category->name }}</span>
                                <span class="text-stone-400">{{ $category->projects_count }}</span>
                            </div>
                            <div class="h-1.5 bg-stone-100 rounded-full">
                                <div class="h-1.5 bg-stone-900 rounded-full"
                                    style="width: {{ ($category->projects_count / $maxCount) * 100 }}%"></div>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-stone-400">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Search & Filter Status --}}
        <form action="{{ route('dashboard.index') }}" method="GET"
            class="flex flex-col sm:flex-row items-center gap-3 mb-6 w-full">
            <div class="relative flex-1 w-full sm:w-auto">
                <input type="text" name="search" placeholder="Cari proyek..." value="{{ request('search') }}"
                    class="w-full border border-stone-200 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-stone-400">
            </div>

            <select name="status" onchange="this.form.submit()"
                class="w-full sm:w-auto border border-stone-200 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-stone-400 cursor-pointer">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="trashed" {{ request('status') == 'trashed' ? 'selected' : '' }}>Trashed</option>
            </select>

            <button type="submit"
                class="w-full sm:w-auto bg-stone-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
                Cari
            </button>

            @if (request('search') || request('status'))
                <a href="{{ route('dashboard.index') }}"
                    class="w-full sm:w-auto text-center border border-stone-300 text-stone-600 px-4 py-2 rounded-md text-sm font-medium hover:bg-stone-100 transition-colors">
                    Reset
                </a>
            @endif
        </form>

        <div class="mb-6">
            @include('partials.page', ['options' => $options, 'perPage' => $perPage])
        </div>

        {{-- Published --}}
        <div class="mb-12">
            <h3 class="text-md font-semibold uppercase tracking-wide mb-4">Sudah Dipublish</h3>
            @if ($published->isEmpty())
                <p class="text-stone-400 text-sm">Tidak ada proyek yang dipublish.</p>
            @else
                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach ($published as $project)
                        <div class="border border-stone-200 rounded-lg p-5 bg-white flex flex-col justify-between">
                            <div>
                                @if ($project->thumbnail)
                                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                                        class="w-full aspect-video object-cover rounded-md border border-stone-200 mb-3">
                                @endif

                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-semibold text-stone-900">
                                        <a href="{{ route('projects.detail', $project) }}"
                                            class="hover:underline">{{ $project->title }}</a>
                                    </h4>
                                    <span
                                        class="text-xs bg-green-50 text-green-600 px-2 py-0.5 rounded-full">Published</span>
                                </div>
                                <p class="text-sm text-stone-600 mb-3">{{ $project->description }}</p>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @if ($project->tech)
                                        @foreach (array_filter(array_map('trim', explode(',', $project->tech))) as $tech)
                                            <span
                                                class="text-xs bg-stone-100 text-stone-600 px-2 py-1 rounded">{{ $tech }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 pt-3 border-t border-stone-100">
                                <a href="{{ route('projects.gallery.index', $project) }}"
                                    class="text-sm text-stone-600 border border-stone-300 px-3 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                                    Gallery
                                </a>
                                <a href="{{ route('projects.edit', $project) }}"
                                    class="text-sm text-stone-600 border border-stone-300 px-3 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('dashboard.projects.unpublish', $project->id) }}" method="POST"
                                    data-confirm-modal data-confirm-title="Unpublish Proyek"
                                    data-confirm-message="Apakah anda yakin ingin mengunpublish proyek {{ $project->title }}?">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="text-sm text-amber-600 border border-amber-200 px-3 py-1.5 rounded-md hover:bg-amber-50 transition-colors">
                                        Unpublish
                                    </button>
                                </form>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                    data-confirm-modal data-confirm-title="Hapus Proyek"
                                    data-confirm-message="Apakah anda yakin ingin menghapus proyek {{ $project->title }}?">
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

                <div class="mt-6">
                    {{ $published->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                </div>
            @endif
        </div>

        <!-- DRAFT (belum dipublish) -->
        <div class="mb-12">
            <h3 class="text-md font-semibold uppercase tracking-wide mb-4">Belum Dipublish</h3>

            @if ($drafts->isEmpty())
                <p class="text-stone-400 text-sm">Tidak ada draft.</p>
            @else
                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach ($drafts as $project)
                        <div class="border border-stone-200 rounded-lg p-5 bg-white flex flex-col justify-between">
                            <div>
                                @if ($project->thumbnail)
                                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                                        class="w-full aspect-video object-cover rounded-md border border-stone-200 mb-3">
                                @endif

                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-semibold text-stone-900">{{ $project->title }}</h4>
                                    <span class="text-xs bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full">Draft</span>
                                </div>
                                <p class="text-sm text-stone-600 mb-3">{{ $project->description }}</p>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @if ($project->tech)
                                        @foreach (array_filter(array_map('trim', explode(',', $project->tech))) as $tech)
                                            <span
                                                class="text-xs bg-stone-100 text-stone-600 px-2 py-1 rounded">{{ $tech }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 pt-3 border-t border-stone-100">
                                <a href="{{ route('projects.gallery.index', $project) }}"
                                    class="text-sm text-stone-600 border border-stone-300 px-3 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                                    Gallery
                                </a>
                                <a href="{{ route('projects.edit', $project) }}"
                                    class="text-sm text-stone-600 border border-stone-300 px-3 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('dashboard.projects.publish', $project->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="text-sm text-green-600 border border-green-200 px-3 py-1.5 rounded-md hover:bg-green-50 transition-colors">
                                        Publish
                                    </button>
                                </form>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                    data-confirm-modal data-confirm-title="Hapus Proyek"
                                    data-confirm-message="Apakah anda yakin ingin menghapus proyek {{ $project->title }}?">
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

                <div class="mt-6">
                    {{ $drafts->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                </div>
            @endif
        </div>

        <!-- SUDAH DIHAPUS (soft deleted) -->
        <div>
            <h3 class="text-md font-semibold uppercase tracking-wide mb-4">Sudah Dihapus</h3>

            @if ($trashed->isEmpty())
                <p class="text-stone-400 text-sm">Tidak ada proyek yang dihapus.</p>
            @else
                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach ($trashed as $project)
                        <div class="border border-stone-200 rounded-lg p-5 bg-stone-50 opacity-80">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-semibold text-stone-500 line-through">{{ $project->title }}</h4>
                                <span class="text-xs bg-red-50 text-red-500 px-2 py-0.5 rounded-full">Dihapus</span>
                            </div>
                            <p class="text-sm text-stone-500 mb-3">{{ $project->description }}</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                @if ($project->tech)
                                    @foreach (array_filter(array_map('trim', explode(',', $project->tech))) as $tech)
                                        <span
                                            class="text-xs bg-stone-200 text-stone-500 px-2 py-1 rounded">{{ $tech }}</span>
                                    @endforeach
                                @endif
                            </div>
                            <div class="flex gap-2 pt-3 border-t border-stone-200">
                                <form action="{{ route('dashboard.projects.restore', $project->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="text-sm text-stone-700 border border-stone-300 px-3 py-1.5 rounded-md hover:bg-stone-100 transition-colors inline-flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 12a9 9 0 1 0 3-6.7M3 4v5h5" />
                                        </svg>
                                        Restore
                                    </button>
                                </form>

                                <form action="{{ route('dashboard.projects.forceDelete', $project->id) }}" method="POST"
                                    data-confirm-modal data-confirm-title="Hapus Proyek Permanen"
                                    data-confirm-message="Apakah anda yakin ingin menghapus proyek {{ $project->title }} secara permanen?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-sm text-red-600 border border-red-200 px-3 py-1.5 rounded-md hover:bg-red-50 transition-colors">
                                        Delete Permanent
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">
                    {{ $trashed->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
                </div>
            @endif
        </div>

    </section>
@endsection

@push('scripts')
    @include('partials.confirm-script')
@endpush
