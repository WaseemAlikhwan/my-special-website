<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-56 shrink-0 bg-gray-900 p-4 text-white md:block">
            <p class="mb-6 px-2 text-sm font-bold">Portfolio Admin</p>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" @class(['block rounded px-3 py-2', 'bg-gray-800' => request()->routeIs('admin.dashboard')])>Dashboard</a>
                <a href="{{ route('admin.projects.index') }}" @class(['block rounded px-3 py-2', 'bg-gray-800' => request()->routeIs('admin.projects.*')])>Projects</a>
                <a href="{{ route('admin.messages.index') }}" @class(['block rounded px-3 py-2', 'bg-gray-800' => request()->routeIs('admin.messages.*')])>
                    Messages
                    @if (($unreadMessagesCount ?? 0) > 0)
                        <span class="ms-1 rounded-full bg-violet-500 px-1.5 py-0.5 text-xs">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.settings.edit') }}" @class(['block rounded px-3 py-2', 'bg-gray-800' => request()->routeIs('admin.settings.*')])>Site Settings</a>
                <a href="{{ route('home') }}" target="_blank" class="block rounded px-3 py-2 text-gray-400 hover:text-white">View Site ↗</a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-8 px-2">
                @csrf
                <button type="submit" class="text-sm text-gray-400 hover:text-white">Logout</button>
            </form>
        </aside>

        <div class="flex flex-1 flex-col">
            <header class="border-b border-gray-200 bg-white px-6 py-4 md:hidden">
                <p class="font-bold">Portfolio Admin</p>
                <div class="mt-2 flex flex-wrap gap-3 text-sm">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.projects.index') }}">Projects</a>
                    <a href="{{ route('admin.messages.index') }}">Messages</a>
                    <a href="{{ route('admin.settings.edit') }}">Settings</a>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
