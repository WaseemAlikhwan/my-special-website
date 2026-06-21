<dialog
    id="project-gallery-dialog"
    class="project-gallery-dialog fixed inset-0 z-[100] m-0 h-full max-h-none w-full max-w-none border-0 bg-transparent p-0 backdrop:bg-slate-950/90 open:flex open:items-center open:justify-center"
    aria-labelledby="project-gallery-title"
>
    <div class="relative mx-auto flex h-full w-full max-w-5xl flex-col px-4 py-6 sm:px-6 sm:py-10">
        <div class="mb-4 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <h2 id="project-gallery-title" class="truncate text-lg font-semibold text-white sm:text-xl"></h2>
                <p id="project-gallery-counter" class="mt-1 text-sm text-slate-400"></p>
            </div>

            <button
                type="button"
                id="project-gallery-close"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-700 bg-slate-900/80 text-slate-300 transition hover:border-slate-600 hover:text-white"
                aria-label="Close"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="relative flex min-h-0 flex-1 items-center justify-center">
            <button
                type="button"
                id="project-gallery-prev"
                class="absolute start-0 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-700 bg-slate-900/90 text-white transition hover:border-violet-500/50 hover:bg-slate-800 disabled:pointer-events-none disabled:opacity-30 sm:h-12 sm:w-12"
                aria-label="Previous"
            >
                <svg class="h-5 w-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <figure class="mx-12 flex max-h-[70vh] w-full items-center justify-center sm:mx-16">
                <img
                    id="project-gallery-image"
                    src=""
                    alt=""
                    class="max-h-[70vh] w-auto max-w-full rounded-xl border border-slate-800 object-contain shadow-2xl shadow-black/40"
                >
            </figure>

            <button
                type="button"
                id="project-gallery-next"
                class="absolute end-0 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-700 bg-slate-900/90 text-white transition hover:border-violet-500/50 hover:bg-slate-800 disabled:pointer-events-none disabled:opacity-30 sm:h-12 sm:w-12"
                aria-label="Next"
            >
                <svg class="h-5 w-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <div id="project-gallery-thumbs" class="mt-4 flex gap-2 overflow-x-auto pb-1"></div>
    </div>
</dialog>
