@extends('admin.layouts.app')

@section('title', 'Add Project')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Add Project</h1>

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg bg-white p-6 shadow">
        @csrf
        @include('admin.projects._form')
        <button type="submit" class="mt-6 rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Create</button>
    </form>
@endsection
