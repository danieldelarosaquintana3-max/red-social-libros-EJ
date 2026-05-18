<?php

namespace App\Repositories;

use App\Models\Book;

class BookRepository {
    public function getAll() {
        return Book::all(); // Esto es el equivalente a SELECT * FROM books
    }
}
