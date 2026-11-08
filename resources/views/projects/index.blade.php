@extends('layouts.app')

@section('title', 'Projects')

@section('content')
  @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative overflow-hidden" role="alert" id="success-alert">
      <strong class="font-bold">Success!</strong>
      <span class="block sm:inline">{{ session('success') }}</span>
      <button class="absolute top-0 right-0 px-4 py-3 text-red-500 hover:text-red-700 cursor-pointer" onclick="this.parentElement.style.display='none'">&times;</button>
      <div class="absolute bottom-0 left-0 h-1 bg-green-500 w-0 progress-bar-grow"></div>
    </div>
  @endif

  <section id="projects" class="page max-w-4xl mx-auto px-6 py-24">
    @include('partials.confirm')
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-3xl font-bold text-stone-900">Proyek</h2>
      </div>
      @auth
        <div>
          <a href="{{ route('projects.create') }}" class="bg-stone-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-stone-700 transition-colors">
            + Tambah Proyek
          </a>
        </div>
      @endauth
    </div>

    @if($projects->isEmpty())
      <p class="text-stone-500">Belum ada proyek.</p>
    @else
      <div class="grid sm:grid-cols-2 gap-6">
        @foreach ($projects as $project)
          <div class="border border-stone-200 rounded-lg bg-white overflow-hidden flex flex-col justify-between">
            <div>
              @if ($project->thumbnail)
                <a href="{{ route('projects.detail', $project) }}">
                  <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                       class="w-full aspect-video object-cover">
                </a>
              @endif

              <div class="p-5">
                <div class="flex items-center gap-2 mb-1">
                  <h3 class="font-semibold text-stone-900">
                    <a href="{{ route('projects.detail', $project) }}" class="hover:underline">{{ $project->title }}</a>
                  </h3>
                  @if($project->category)
                    <span class="text-xs bg-stone-100 text-stone-600 px-2 py-0.5 rounded">{{ $project->category->name }}</span>
                  @endif
                </div>
                <p class="text-sm text-stone-600 mb-3">{{ $project->description }}</p>
                <div class="flex flex-wrap gap-2 mb-4">
                  @if ($project->tech)
                    @foreach (array_filter(array_map('trim', explode(',', $project->tech))) as $tech)
                      <span class="text-xs bg-stone-100 text-stone-600 px-2 py-1 rounded">{{ $tech }}</span>
                    @endforeach
                  @endif
                </div>
              </div>
            </div>

            @auth
              <div class="p-5 pt-0 border-t border-stone-100 flex items-center justify-between mt-auto">
                <a href="{{ route('projects.gallery.index', $project) }}"
                   class="text-xs text-stone-600 border border-stone-300 px-2.5 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                  Gallery ({{ $project->images->count() }})
                </a>
                <div class="flex gap-2">
                  <a href="{{ route('projects.edit', $project) }}"
                     class="text-xs text-stone-600 border border-stone-300 px-2.5 py-1.5 rounded-md hover:bg-stone-100 transition-colors">
                    Edit
                  </a>
                  <form action="{{ route('projects.destroy', $project) }}" method="POST"
                        data-confirm-modal data-confirm-title="Hapus Proyek"
                        data-confirm-message="Apakah anda yakin ingin menghapus proyek {{ $project->title }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs text-red-600 border border-red-200 px-2.5 py-1.5 rounded-md hover:bg-red-50 transition-colors">
                      Delete
                    </button>
                  </form>
                </div>
              </div>
            @endauth
          </div>
        @endforeach
      </div>

      <!-- Pagination -->
      <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-8">
        @include('partials.page', ['options' => $options, 'perPage' => $perPage])
        {{ $projects->onEachSide(1)->withQueryString()->links('pagination::tailwind') }}
      </div>
    @endif
  </section>
@endsection

@push('scripts')
  @include('partials.confirm-script')
  <script>
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
      setTimeout(() => {
        successAlert.style.display = 'none';
      }, 5000);
    }
  </script>
@endpush

