@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Create New Post</h1>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <strong>Whoops!</strong> Please fix the following issues:
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('posts.store') }}">
            @csrf

            <!-- Title -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2" for="title">Title</label>
                <input type="text" name="title" id="title"
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                    value="{{ old('title') }}" required>
            </div>

            <!-- Content -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2" for="content">Content</label>
                <textarea name="content" id="content" rows="6"
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required>{{ old('content') }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex items-center space-x-4">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
                    Save
                </button>
                <a href="{{ route('posts.index') }}"
                    class="px-4 py-2 bg-gray-300 text-gray-800 font-semibold rounded hover:bg-gray-400 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection