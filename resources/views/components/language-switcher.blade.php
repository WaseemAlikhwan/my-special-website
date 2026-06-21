@props([
    'currentLocale' => app()->getLocale(),
])

<div class="flex items-center gap-1 rounded-xl border border-slate-700/80 bg-slate-900/60 p-1">
    @foreach (config('portfolio.supported_locales', ['ar', 'en']) as $locale)
        <a
            href="{{ route('locale.switch', $locale) }}"
            @class([
                'rounded-lg px-3 py-1.5 text-xs font-semibold transition',
                'bg-violet-600 text-white shadow-sm' => $currentLocale === $locale,
                'text-slate-400 hover:bg-slate-800 hover:text-white' => $currentLocale !== $locale,
            ])
            aria-current="{{ $currentLocale === $locale ? 'true' : 'false' }}"
        >
            {{ config("portfolio.locale_labels.{$locale}", strtoupper($locale)) }}
        </a>
    @endforeach
</div>
