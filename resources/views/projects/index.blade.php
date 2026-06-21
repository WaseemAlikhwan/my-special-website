@extends('layouts.app')

@section('content')
    <header class="sticky top-0 z-50 border-b border-slate-800/60 bg-slate-950/80 backdrop-blur-md">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="text-lg font-bold text-white">
                {{ portfolio('profile.name') }}
            </a>

            <div class="flex items-center gap-4 sm:gap-6">
                <div class="hidden items-center gap-6 text-sm font-medium text-slate-400 sm:flex">
                    <a href="#portfolio" class="transition hover:text-white">{{ portfolio('nav.portfolio') }}</a>
                    <a href="#contact" class="transition hover:text-white">{{ portfolio('nav.contact') }}</a>
                </div>

                <x-language-switcher />
            </div>
        </nav>
    </header>

    <main>
        <x-hero />

        <x-portfolio-grid :projects="$projects" />

        <x-contact />
    </main>
@endsection
