@php
    $pageOptions = collect($options)->map(fn ($size) => [
        'value' => (string) $size,
        'label' => (string) $size,
    ])->all();
@endphp

<form method="GET" action="{{ url()->current() }}" class="flex items-center justify-end gap-2.5">
    @foreach (request()->except(['per_page', 'page', 'published_page', 'draft_page', 'trashed_page']) as $key => $val)
        @if (is_scalar($val) && $val !== '')
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
        @endif
    @endforeach

    <label for="per_page" class="text-xs text-white/60 whitespace-nowrap">Tampilkan</label>

    <div class="w-20">
        <x-select-dropdown
            id="per_page"
            name="per_page"
            :value="$perPage"
            :options="$pageOptions"
            :autoSubmit="true"
            :compact="true"
            align="right"
        />
    </div>

    <span class="text-xs text-white/60 whitespace-nowrap">item / halaman</span>
</form>
