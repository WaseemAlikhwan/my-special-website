<section id="hero" class="mx-auto flex min-h-[85vh] max-w-6xl flex-col justify-center px-6 py-20 lg:px-8">
    <div class="max-w-3xl">
        <p class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-500/30 bg-violet-500/10 px-4 py-1.5 text-sm font-medium text-violet-300">
            <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
            {{ portfolio('hero.availability') }}
        </p>

        <h1 class="text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
            {{ portfolio('hero.greeting') }}
            <span class="bg-gradient-to-r from-violet-400 via-cyan-300 to-indigo-400 bg-clip-text text-transparent">
                {{ portfolio('profile.name') }}
            </span>
        </h1>

        <p class="mt-4 text-xl font-medium text-slate-300">
            {{ portfolio('profile.role') }}
        </p>

        <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-400">
            {{ portfolio('profile.bio') }}
        </p>

        <div class="mt-10 flex flex-wrap gap-4">
            <a
                href="#portfolio"
                class="inline-flex items-center justify-center rounded-xl bg-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:bg-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:ring-offset-2 focus:ring-offset-slate-950"
            >
                {{ portfolio('hero.cta_portfolio') }}
            </a>
            <a
                href="#contact"
                class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-900/60 px-6 py-3 text-sm font-semibold text-slate-200 backdrop-blur transition hover:border-slate-500 hover:bg-slate-800/80 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 focus:ring-offset-slate-950"
            >
                {{ portfolio('hero.cta_contact') }}
            </a>
        </div>

        @if (portfolio_professional() !== [])
            <div class="mt-8">
                <x-professional-links />
            </div>
        @endif
    </div>
</section>
