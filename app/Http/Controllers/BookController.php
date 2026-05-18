<?php


namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // List all books
    public function index() {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create() {
        return view('books.create'); // Tienes que crear esta vista
    }

    public function show($id) {
        $book = Book::findOrFail($id);
        return view('books.show', compact('book'));
    }

    public function edit($id) {
        $book = Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, $id) {
        $book = Book::findOrFail($id);
        $book->update($request->all());
        return redirect()->route('books.show', $book->id)->with('success', 'Book updated.');
    }

    public function destroy($id) {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('books.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required',
            'description' => 'required',
        ]);

        Book::create($request->all());

        // 3. Redirigimos al índice con un mensaje de éxito
        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }
}
