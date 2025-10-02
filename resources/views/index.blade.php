@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">All Posts</h1>
        <a href="{{ route('posts.create') }}"
            class="inline-block px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded hover:bg-blue-700 transition">
            + Add New Post
        </a>
    </div>

    @if($posts->count())
        <div class="space-y-6">
            @foreach($posts as $post)
                <div class="p-5 bg-white rounded shadow hover:shadow-md transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-semibold text-blue-600 hover:underline">
                                <a href="{{ route('posts.show', $post->id) }}">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            <p class="text-gray-700 mb-3">
                                {{ Str::limit($post->content, 200) }}
                            </p>

                            <p class="text-sm text-gray-500 mb-2">
                                Published on {{ $post->created_at->format('M d, Y') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <!-- Delete Form -->
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 cursor-pointer text-white text-sm font-medium px-2 py-1 rounded">
                                    Delete
                                </button>
                            </form>
                            <!-- add view button -->
                            <a href="{{ route('posts.show', $post->id) }}"
                                class="bg-blue-500 cursor-pointer text-white text-sm font-medium px-2 py-1 rounded">
                                View
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">No posts found. <a href="{{ route('posts.create') }}"
                class="text-blue-600 hover:underline">Create one?</a></p>
    @endif
@endsection