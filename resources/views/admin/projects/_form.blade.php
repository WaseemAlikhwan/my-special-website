@props([
    'project' => null,
])

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Title (Arabic)</label>
        <input type="text" name="title_ar" value="{{ old('title_ar', $project?->translate('title', 'ar')) }}" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Title (English)</label>
        <input type="text" name="title_en" value="{{ old('title_en', $project?->translate('title', 'en')) }}" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
    </div>
</div>

<div class="mt-4 grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Description (Arabic)</label>
        <textarea name="description_ar" rows="4" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">{{ old('description_ar', $project?->translate('description', 'ar')) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Description (English)</label>
        <textarea name="description_en" rows="4" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">{{ old('description_en', $project?->translate('description', 'en')) }}</textarea>
    </div>
</div>

<div class="mt-4">
    <label class="mb-1 block text-sm font-medium">Cover Image {{ $project ? '(leave empty to keep current)' : '' }}</label>
    <p class="mb-2 text-xs text-gray-500">Shown on the portfolio card and as the first image in the gallery.</p>
    <input type="file" name="image" accept="image/*" @required(!$project) class="w-full text-sm">
    @if ($project)
        <img src="{{ asset($project->image) }}" alt="" class="mt-2 h-20 rounded object-cover">
    @endif
</div>

<div class="mt-4">
    <label class="mb-1 block text-sm font-medium">Gallery Images</label>
    <p class="mb-2 text-xs text-gray-500">Optional extra screenshots. Users can browse them in a lightbox.</p>
    <input type="file" name="gallery[]" accept="image/*" multiple class="w-full text-sm">

    @if ($project && ($project->gallery ?? []) !== [])
        <div class="mt-3 grid grid-cols-3 gap-3 sm:grid-cols-4">
            @foreach ($project->gallery as $galleryImage)
                <label class="relative block overflow-hidden rounded border border-gray-200">
                    <img src="{{ asset($galleryImage) }}" alt="" class="h-20 w-full object-cover">
                    <span class="absolute inset-x-0 bottom-0 bg-black/60 px-1 py-0.5 text-center text-[10px] text-white">
                        <input type="checkbox" name="remove_gallery[]" value="{{ $galleryImage }}" class="me-1">
                        Remove
                    </span>
                </label>
            @endforeach
        </div>
    @endif
</div>

<div class="mt-4 grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Live Preview URL</label>
        <p class="mb-2 text-xs text-gray-500">Link to the deployed project. Leave empty if not hosted yet.</p>
        <input type="url" name="project_url" value="{{ old('project_url', $project?->project_url) }}" placeholder="https://..." class="w-full rounded border border-gray-300 px-3 py-2 text-sm" dir="ltr">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Tags</label>
        <input type="text" name="tags" value="{{ old('tags', $project?->tags) }}" placeholder="Laravel, Vue, Tailwind" class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
    </div>
</div>
