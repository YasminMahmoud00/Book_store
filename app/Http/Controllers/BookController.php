<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // دالة عرض كل الكتب أو كتاب محدد
    public function index(Request $request)
    {
        $books = Book::all(); // كل الكتب

        $selectedBook = null;

        if ($request->has('book_id')) {
            $selectedBook = Book::find($request->book_id);
        }

        return view('books.index', compact('books', 'selectedBook'));
    }


    public function show($id)
{
    $book = Book::findOrFail($id);
    return view('books.show', compact('book'));
}
}

