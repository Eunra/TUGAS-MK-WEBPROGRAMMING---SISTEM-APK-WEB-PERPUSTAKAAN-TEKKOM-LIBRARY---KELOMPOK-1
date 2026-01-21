<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'stok' => $request->stok,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // =========================
    // ✏️ EDIT
    // =========================
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    // =========================
    // 🔄 UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $book->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'stok' => $request->stok,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diupdate');
    }

    // =========================
    // 🗑 DELETE
    // =========================
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}