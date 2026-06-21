@extends('admin.layouts.app')

@section('title', 'Edit Project')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Edit Project</h1>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg bg-white p-6 shadow">
        @csrf
        @method('PUT')
        @include('admin.projects._form', ['project' => $project])
        <button type="submit" class="mt-6 rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Update</button>
    </form>
@endsection
