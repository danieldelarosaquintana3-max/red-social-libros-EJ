<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $book->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
<div class="max-w-4xl mx-auto bg-white p-10 rounded-2xl shadow-lg">
    <div class="flex flex-col md:flex-row gap-8">
        {{-- Portada genérica --}}
        <div class="w-full md:w-1/3 bg-blue-500 h-64 rounded-lg flex items-center justify-center text-white text-4xl shadow-inner">
            <img>
        </div>

        <div class="flex-1">
            <a href="{{ route('books.index') }}" class="text-blue-500 text-sm font-bold uppercase tracking-widest">← Back to Gallery</a>
            <h1 class="text-4xl font-black text-gray-900 mt-2">{{ $book->title }}</h1>
            <p class="text-xl text-gray-600 italic">by {{ $book->author }}</p>

            <div class="mt-6">
                <h3 class="font-bold text-gray-800 uppercase text-xs tracking-wider">Synopsis</h3>
                <p class="text-gray-700 mt-2 leading-relaxed text-lg">
                    {{ $book->description }}
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex gap-10">
                <div>
                    <p class="text-gray-400 text-xs uppercase">Genre</p>
                    <p class="font-bold text-gray-700">{{ $book->genre ?? 'Unknown' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase">Pages</p>
                    <p class="font-bold text-gray-700">{{ $book->pages ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- SECCIÓN DE COMENTARIOS --}}
    <div class="mt-12 border-t pt-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Comments</h2>

        {{-- Mostrar mensaje de éxito --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulario para añadir comentario (solo usuarios logueados) --}}
        @auth
            <div class="bg-gray-50 p-4 rounded-lg mb-8">
                <form action="{{ route('comments.store', $book->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="content" class="block text-gray-700 text-sm font-bold mb-2">Add your comment</label>
                        <textarea name="content" id="content" rows="3" required
                                  class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                  placeholder="Write something..."></textarea>
                        @error('content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                            class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-lg text-sm transition">
                        Post Comment
                    </button>
                </form>
            </div>
        @else
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8">
                <p class="text-yellow-700 text-sm">
                    <a href="{{ route('login') }}" class="font-bold underline">Log in</a> to leave a comment.
                </p>
            </div>
        @endauth

        {{-- Listado de comentarios --}}
        @if($book->comments->count() > 0)
            <div class="space-y-6">
                @foreach($book->comments as $comment)
                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $comment->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                            @can('delete', $comment)
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Delete this comment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                                </form>
                            @endcan
                        </div>
                        <p class="text-gray-700 mt-2">{{ $comment->content }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic">No comments yet. Be the first!</p>
        @endif
    </div>
</div>
</body>
</html>
