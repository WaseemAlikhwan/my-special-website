@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Dashboard</h1>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-white p-5 shadow">
            <p class="text-sm text-gray-500">Total Projects</p>
            <p class="text-3xl font-bold">{{ $projectCount }}</p>
        </div>
        <a href="{{ route('admin.messages.index') }}" class="rounded-lg bg-white p-5 shadow hover:bg-gray-50">
            <p class="text-sm text-gray-500">Unread Messages</p>
            <p class="text-3xl font-bold">{{ $unreadMessagesCount }}</p>
        </a>
        <a href="{{ route('admin.projects.create') }}" class="rounded-lg bg-white p-5 shadow hover:bg-gray-50">
            <p class="text-sm text-gray-500">Quick Action</p>
            <p class="font-semibold text-gray-900">+ Add Project</p>
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="rounded-lg bg-white p-5 shadow hover:bg-gray-50">
            <p class="text-sm text-gray-500">Quick Action</p>
            <p class="font-semibold text-gray-900">Edit Site Content</p>
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg bg-white p-5 shadow">
            <h2 class="mb-4 font-semibold">Recent Messages</h2>
            @if ($recentMessages->isEmpty())
                <p class="text-sm text-gray-500">No messages yet.</p>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($recentMessages as $message)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <div>
                                <span @class(['font-medium' => ! $message->is_read])>{{ $message->name }}</span>
                                <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:underline">View</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="rounded-lg bg-white p-5 shadow">
            <h2 class="mb-4 font-semibold">Recent Projects</h2>
            @if ($recentProjects->isEmpty())
                <p class="text-sm text-gray-500">No projects yet.</p>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($recentProjects as $project)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <span>{{ $project->translate('title', 'en') }}</span>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-blue-600 hover:underline">Edit</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
