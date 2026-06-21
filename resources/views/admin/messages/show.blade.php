@extends('admin.layouts.app')

@section('title', 'Message')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.messages.index') }}" class="text-sm text-blue-600 hover:underline">← Back to messages</a>
    </div>

    <div class="max-w-2xl rounded-lg bg-white p-6 shadow">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h1 class="text-xl font-bold">{{ $message->name }}</h1>
            <a href="mailto:{{ $message->email }}" dir="ltr" class="text-sm text-blue-600 hover:underline">{{ $message->email }}</a>
            <p class="mt-1 text-xs text-gray-500">{{ $message->created_at->format('F d, Y \a\t H:i') }}</p>
        </div>

        <div class="whitespace-pre-wrap text-sm leading-relaxed text-gray-700">{{ $message->message }}</div>

        <div class="mt-6 flex gap-3">
            <a href="mailto:{{ $message->email }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Reply via Email</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50">Delete</button>
            </form>
        </div>
    </div>
@endsection
