<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'anio_publicacion' => 'required|digits:4|integer|min:1000|max:' . date('Y'),
        ]);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Libro registrado exitosamente.');
    }
}
