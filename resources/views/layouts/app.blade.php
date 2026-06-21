<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ portfolio_direction() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ portfolio('meta.description') }}">

    <title>{{ $title ?? portfolio('profile.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 end-0 h-96 w-96 translate-x-1/4 rounded-full bg-violet-600/20 blur-3xl rtl:-translate-x-1/4"></div>
        <div class="absolute top-1/3 start-0 h-80 w-80 -translate-x-1/4 rounded-full bg-cyan-500/10 blur-3xl rtl:translate-x-1/4"></div>
        <div class="absolute bottom-0 end-1/4 h-72 w-72 rounded-full bg-indigo-500/10 blur-3xl"></div>
    </div>

    <div class="relative">
        @yield('content')
    </div>

    <footer class="border-t border-slate-800/80 py-8 text-center text-sm text-slate-500">
        <p>&copy; {{ date('Y') }} {{ portfolio('profile.name') }}. {{ portfolio('footer.rights') }}</p>
        @if (portfolio_links() !== [])
            <div class="mt-4 flex justify-center">
                <x-link-icons :links="portfolio_links()" size="sm" />
            </div>
        @endif
    </footer>
</body>
</html>
