@extends('admin.layouts.app')

@section('title', 'Messages')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Contact Messages</h1>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">From</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Message</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Date</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($messages as $message)
                    <tr @class(['bg-blue-50/50' => ! $message->is_read])>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $message->name }}</p>
                            <p class="text-gray-500" dir="ltr">{{ $message->email }}</p>
                        </td>
                        <td class="max-w-xs truncate px-4 py-3 text-gray-600">{{ str($message->message)->limit(60) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $message->created_at->format('M d, Y H:i') }}</td>
                        <td class="space-x-2 px-4 py-3 text-right">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:underline">View</a>
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Delete this message?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
