<!-- resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Blog</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('posts.index') }}" class="text-xl font-bold text-blue-600">My Blog</a>
            <div class="space-x-4">
                <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-blue-600">Home</a>
                <a href="{{ route('posts.create') }}" class="text-gray-700 hover:text-blue-600">Add New Post</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto mt-8 px-4">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-10 border-t py-4 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} My Blog. All rights reserved.
    </footer>

</body>

</html>