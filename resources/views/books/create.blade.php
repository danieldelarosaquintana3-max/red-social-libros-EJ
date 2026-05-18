<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Book</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md">
    <h1 class="text-2xl font-bold mb-6">Add New Book to Library</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700">Title</label>
            <input type="text" name="title" class="w-full border rounded-lg p-2 @error('title') border-red-500 @enderror" value="{{ old('title') }}">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Author</label>
            <input type="text" name="author" class="w-full border rounded-lg p-2 @error('author') border-red-500 @enderror" value="{{ old('author') }}">
            @error('author') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Description</label>
            <textarea name="description" class="w-full border rounded-lg p-2 @error('description') border-red-500 @enderror " rows="4">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-gray-700">Genre</label>
                <input type="text" name="genre" class="w-full border rounded-lg p-2">
            </div>
            <div>
                <label class="block text-gray-700">Pages</label>
                <input type="number" name="pages" class="w-full border rounded-lg p-2">
            </div>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('books.index') }}" class="text-gray-500 py-2">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700">
                Save Book
            </button>
        </div>
    </form>
</div>
</body>
</html>
