@extends('admin.layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="rounded-lg bg-white p-8 shadow">
        <h1 class="mb-6 text-xl font-bold">Admin Login</h1>

        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm"
                >
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit" class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                Login
            </button>
        </form>
    </div>
@endsection
