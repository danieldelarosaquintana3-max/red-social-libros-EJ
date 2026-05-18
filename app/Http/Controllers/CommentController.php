<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $book->comments()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return redirect()->route('books.show', $book->id)->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment)
    {
        // Autorización: solo el dueño o admin
        $this->authorize('delete', $comment);

        $comment->delete();
        return redirect()->back()->with('success', 'Comment deleted.');
    }
}
