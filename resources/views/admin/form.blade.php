@extends('contensio::admin.layout')

@section('title', $link ? 'Edit Social Link' : 'Add Social Link')

@section('content')
<div class="p-6 max-w-2xl">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('contensio-social-links.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="bi bi-arrow-left text-lg"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $link ? 'Edit Social Link' : 'Add Social Link' }}
        </h1>
    </div>

    @if($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
          action="{{ $link ? route('contensio-social-links.update', $link->id) : route('contensio-social-links.store') }}"
          class="space-y-6">
        @csrf
        @if($link) @method('PUT') @endif

        {{-- Platform & URL --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Platform</h2>

            <div>
                <label for="platform" class="block text-sm font-medium text-gray-700 mb-1">
                    Platform <span class="text-red-500">*</span>
                </label>
                <select id="platform" name="platform"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                    @foreach($platforms as $key => $meta)
                    <option value="{{ $key }}" {{ old('platform', $link?->platform ?? '') === $key ? 'selected' : '' }}>
                        {{ $meta['label'] }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="label" class="block text-sm font-medium text-gray-700 mb-1">
                    Label <span class="text-red-500">*</span>
                </label>
                <input id="label" name="label" type="text" required maxlength="150"
                       value="{{ old('label', $link?->label) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                       placeholder="X">
                <p class="mt-1 text-xs text-gray-400">Displayed as the accessible name and in the admin list.</p>
            </div>

            <div>
                <label for="url" class="block text-sm font-medium text-gray-700 mb-1">
                    URL <span class="text-red-500">*</span>
                </label>
                <input id="url" name="url" type="url" required maxlength="500"
                       value="{{ old('url', $link?->url) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                       placeholder="https://x.com/yourhandle">
            </div>

            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">
                    Icon <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-3">
                    <input id="icon" name="icon" type="text" required maxlength="50"
                           value="{{ old('icon', $link?->icon ?? 'bi-twitter-x') }}"
                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400 font-mono"
                           placeholder="bi-twitter-x">
                    <span class="text-2xl text-gray-600 w-8 text-center" id="icon-preview">
                        <i class="bi {{ old('icon', $link?->icon ?? 'bi-twitter-x') }}"></i>
                    </span>
                </div>
                <p class="mt-1 text-xs text-gray-400">
                    Bootstrap Icons class name (e.g. <code class="font-mono">bi-twitter-x</code>).
                    Auto-filled when you select a known platform.
                    Browse icons at <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener noreferrer" class="text-ember-600 hover:underline">icons.getbootstrap.com</a>.
                </p>
            </div>
        </div>

        {{-- Options --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Options</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0"
                           value="{{ old('sort_order', $link?->sort_order ?? $nextOrder) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                    <p class="mt-1 text-xs text-gray-400">Lower numbers appear first.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <div class="flex items-center gap-6 mt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="active"
                                   class="text-ember-500 focus:ring-ember-400"
                                   {{ old('status', $link?->status ?? 'active') === 'active' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="inactive"
                                   class="text-ember-500 focus:ring-ember-400"
                                   {{ old('status', $link?->status) === 'inactive' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">Inactive</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('contensio-social-links.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
            <button type="submit"
                    class="bg-ember-500 hover:bg-ember-600 text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                {{ $link ? 'Save changes' : 'Add link' }}
            </button>
        </div>

    </form>
</div>

<script>
const platformData = @json($platforms);

const platformSelect = document.getElementById('platform');
const labelInput     = document.getElementById('label');
const iconInput      = document.getElementById('icon');
const iconPreview    = document.getElementById('icon-preview');

function updateIconPreview() {
    const cls = iconInput.value.trim();
    iconPreview.innerHTML = cls ? '<i class="bi ' + cls + '"></i>' : '';
}

platformSelect.addEventListener('change', function () {
    const p = platformData[this.value];
    if (p) {
        labelInput.value = p.label;
        iconInput.value  = p.icon;
        updateIconPreview();
    }
});

iconInput.addEventListener('input', updateIconPreview);
</script>
@endsection
