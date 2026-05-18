<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Book Social Network</h1>

        {{-- FIX: Comprobamos si el usuario existe para evitar el error "on null" --}}
        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
            User: {{ Auth::user()->name ?? 'Guest' }}
        </span>
    </div>

    {{-- Botón para Crear (Parte de la 'C' del CRUD) --}}
    <div class="mb-6">
        <a href="{{ route('books.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700">
            + Add New Book
        </a>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($books as $book)
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow p-5 flex flex-col justify-between">
                <div>
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $book->title }}</h5>
                    <p class="mb-3 font-normal text-gray-700">Author: <span class="font-semibold">{{ $book->author }}</span></p>
                    <p class="text-sm text-gray-500 mb-4">{{ Str::limit($book->description, 80) }}</p>
                </div>

                <div class="flex items-center justify-between mt-4">
                    {{-- Botón Ver --}}
                    <a href="{{ route('books.show', $book->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                        Details
                    </a>
                    @auth
                    @if(Auth::user()->permisos == 'Admin')
                    {{-- Acciones de CRUD (Editar y Borrar) --}}
                    <div class="flex gap-2">
                        <a href="{{ route('books.edit', $book->id) }}" class="text-yellow-600 hover:text-yellow-800 font-bold text-sm">Edit</a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-sm">Delete</button>
                        </form>
                    </div>
                    @endif
                    @endauth
                </div>
            </div>
        @endforeach
    </div>

    @if($books->isEmpty())
        <div class="text-center py-10 bg-white rounded-lg shadow mt-6">
            <p class="text-gray-500 text-xl italic">No books found in the database. Start by adding one!</p>
        </div>
    @endif
</div>
</body>
</html>
