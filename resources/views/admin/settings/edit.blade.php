@extends('admin.layouts.app')

@section('title', 'Site Settings')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">Site Settings</h1>
    <p class="mb-6 text-sm text-gray-500">Control all public site content in Arabic and English.</p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-8">
        @csrf
        @method('PUT')

        <section class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">Contact Email</h2>
            <input type="email" name="email" value="{{ old('email', $settings['email']) }}" required class="w-full max-w-md rounded border border-gray-300 px-3 py-2 text-sm">
        </section>

        <section class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">Professional Links</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($professionalPlatforms as $platform => $label)
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-500">{{ $label }}</label>
                        <input
                            type="url"
                            name="social[{{ $platform }}]"
                            value="{{ old("social.{$platform}", $settings['social'][$platform] ?? '') }}"
                            placeholder="https://..."
                            class="w-full rounded border border-gray-300 px-3 py-2 text-sm"
                            dir="ltr"
                        >
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">Social Links</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($socialPlatforms as $platform => $label)
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-500">{{ $label }}</label>
                        <input
                            type="url"
                            name="social[{{ $platform }}]"
                            value="{{ old("social.{$platform}", $settings['social'][$platform] ?? '') }}"
                            placeholder="https://..."
                            class="w-full rounded border border-gray-300 px-3 py-2 text-sm"
                            dir="ltr"
                        >
                    </div>
                @endforeach
            </div>
        </section>

        @foreach ($schema as $group => $fields)
            <section class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 font-semibold capitalize">{{ str_replace('_', ' ', $group) }}</h2>

                @foreach ($locales as $locale)
                    <div class="mb-6 last:mb-0">
                        <h3 class="mb-3 text-sm font-medium text-gray-500">{{ $localeLabels[$locale] ?? strtoupper($locale) }}</h3>
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach ($fields as $field => $type)
                                <div @class(['md:col-span-2' => $type === 'textarea'])>
                                    <label class="mb-1 block text-xs font-medium text-gray-500">{{ $field }}</label>
                                    @if ($type === 'textarea')
                                        <textarea name="{{ $group }}[{{ $locale }}][{{ $field }}]" rows="3" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">{{ old("{$group}.{$locale}.{$field}", $settings[$group][$locale][$field] ?? '') }}</textarea>
                                    @else
                                        <input type="text" name="{{ $group }}[{{ $locale }}][{{ $field }}]" value="{{ old("{$group}.{$locale}.{$field}", $settings[$group][$locale][$field] ?? '') }}" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>
        @endforeach

        <button type="submit" class="rounded bg-gray-900 px-6 py-2 text-sm font-medium text-white hover:bg-gray-800">Save Settings</button>
    </form>
@endsection
