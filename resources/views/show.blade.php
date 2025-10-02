@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

        <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>

        <p class="text-sm text-gray-500 mb-6">
            Published on {{ $post->created_at->format('F d, Y') }}
        </p>

        <div class="prose max-w-none text-gray-700">
            {!! nl2br(e($post->content)) !!}
        </div>

        <div class="mt-8 flex space-x-4">
            <a href="{{ route('posts.index') }}"
                class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">
                ← Back to Posts
            </a>

            <a href="{{ route('posts.edit', $post->id) }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                Edit
            </a>


        </div>
    </div>
@endsection