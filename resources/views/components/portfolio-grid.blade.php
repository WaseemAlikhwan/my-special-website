<section id="portfolio" class="mx-auto max-w-6xl px-6 py-20 lg:px-8">
    <div class="mb-12 text-center">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">{{ portfolio('portfolio.title') }}</h2>
        <p class="mx-auto mt-4 max-w-2xl text-slate-400">
            {{ portfolio('portfolio.subtitle') }}
        </p>
    </div>

    @if ($projects->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-700 bg-slate-900/40 p-12 text-center">
            <p class="text-slate-400">{{ portfolio('portfolio.empty') }}</p>
        </div>
    @else
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @php
                    $galleryUrls = collect($project->gallery_images)->map(fn (string $path) => asset($path))->values();
                @endphp

                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-800/80 bg-slate-900/50 shadow-xl shadow-black/20 backdrop-blur transition hover:-translate-y-1 hover:border-violet-500/40 hover:shadow-violet-500/10">
                    <div class="relative aspect-video overflow-hidden bg-slate-800">
                        @if ($project->hasGallery())
                            <button
                                type="button"
                                class="project-gallery-open block h-full w-full cursor-zoom-in text-start"
                                data-gallery-title="{{ $project->localized_title }}"
                                data-gallery-images='@json($galleryUrls)'
                                aria-label="{{ portfolio('portfolio.view_gallery') }} — {{ $project->localized_title }}"
                            >
                                <img
                                    src="{{ asset($project->image) }}"
                                    alt="{{ $project->localized_title }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </button>
                        @else
                            <img
                                src="{{ asset($project->image) }}"
                                alt="{{ $project->localized_title }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                        @endif

                        @if ($galleryUrls->count() > 1)
                            <span class="pointer-events-none absolute end-3 top-3 rounded-lg border border-white/10 bg-slate-950/70 px-2 py-1 text-xs font-medium text-white backdrop-blur">
                                {{ $galleryUrls->count() }}
                            </span>
                        @endif

                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 transition group-hover:opacity-100"></div>
                    </div>

                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-lg font-semibold text-white">{{ $project->localized_title }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-400">
                            {{ $project->localized_description }}
                        </p>

                        @if ($project->tags_list)
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($project->tags_list as $tag)
                                    <span class="rounded-lg border border-slate-700 bg-slate-800/80 px-2.5 py-1 text-xs font-medium text-slate-300">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                            @if ($project->hasGallery())
                                <button
                                    type="button"
                                    class="project-gallery-open inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-600/50 bg-slate-800/80 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-slate-500 hover:bg-slate-800"
                                    data-gallery-title="{{ $project->localized_title }}"
                                    data-gallery-images='@json($galleryUrls)'
                                >
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ portfolio('portfolio.view_gallery') }}
                                </button>
                            @endif

                            @if ($project->hasLivePreview())
                                <a
                                    href="{{ $project->project_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-violet-500/30 bg-violet-500/10 px-4 py-2.5 text-sm font-semibold text-violet-300 transition hover:bg-violet-500/20"
                                >
                                    {{ portfolio('portfolio.view_project') }}
                                    <svg class="h-4 w-4 shrink-0 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @endif

                            @unless ($project->hasPreviewActions())
                                <span class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-700 bg-slate-800/50 px-4 py-2.5 text-sm text-slate-500">
                                    {{ portfolio('portfolio.coming_soon') }}
                                </span>
                            @endunless
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <x-project-gallery-modal />
    @endif
</section>
