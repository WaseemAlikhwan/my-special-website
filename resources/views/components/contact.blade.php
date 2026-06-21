<section id="contact" class="mx-auto max-w-6xl px-6 py-20 lg:px-8">
    <div class="overflow-hidden rounded-3xl border border-slate-800/80 bg-slate-900/50 shadow-2xl shadow-black/30 backdrop-blur">
        <div class="grid lg:grid-cols-2">
            {{-- Info & Links --}}
            <div class="border-b border-slate-800/80 p-8 lg:border-b-0 lg:border-s lg:p-12">
                <h2 class="text-3xl font-bold text-white">{{ portfolio('contact.title') }}</h2>
                <p class="mt-4 text-slate-400">
                    {{ portfolio('contact.subtitle') }}
                </p>

                <dl class="mt-8 space-y-4 text-sm">
                    <div>
                        <dt class="font-medium text-slate-500">{{ portfolio('contact.email_label') }}</dt>
                        <dd class="mt-1">
                            <a href="mailto:{{ portfolio_email() }}" dir="ltr" class="text-violet-300 transition hover:text-violet-200">
                                {{ portfolio_email() }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">{{ portfolio('contact.role_label') }}</dt>
                        <dd class="mt-1 text-slate-200">{{ portfolio('profile.role') }}</dd>
                    </div>
                </dl>

                @if (portfolio_professional() !== [])
                    <div class="mt-10">
                        <p class="mb-4 text-sm font-medium text-slate-500">{{ portfolio('contact.professional_heading') }}</p>
                        <x-professional-links />
                    </div>
                @endif

                @if (portfolio_social() !== [])
                    <div class="mt-8">
                        <p class="mb-4 text-sm font-medium text-slate-500">{{ portfolio('contact.social_heading') }}</p>
                        <x-social-links />
                    </div>
                @endif
            </div>

            {{-- Form --}}
            <div class="relative p-8 lg:p-12">
                @if (session('contact_success'))
                    <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                        {{ session('contact_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="relative space-y-5">
                    @csrf

                    <x-honeypot />

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                            {{ portfolio('contact.name_label') }}
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="{{ portfolio('contact.name_placeholder') }}"
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30"
                        >
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-300">
                            {{ portfolio('contact.email_label') }}
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            dir="ltr"
                            placeholder="{{ portfolio('contact.email_placeholder') }}"
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30"
                        >
                    </div>

                    <div>
                        <label for="message" class="mb-2 block text-sm font-medium text-slate-300">
                            {{ portfolio('contact.message_label') }}
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            required
                            placeholder="{{ portfolio('contact.message_placeholder') }}"
                            class="w-full resize-none rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30"
                        >{{ old('message') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-600/20 transition hover:from-violet-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:ring-offset-2 focus:ring-offset-slate-900"
                    >
                        {{ portfolio('contact.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
