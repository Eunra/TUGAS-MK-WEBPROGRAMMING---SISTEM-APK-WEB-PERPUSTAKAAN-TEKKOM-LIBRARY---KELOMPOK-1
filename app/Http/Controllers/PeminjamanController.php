<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Book;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['book', 'anggota'])->get();
        return view('transaksi.index', compact('peminjamans'));
    }

    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        $anggota = Anggota::all();

        return view('transaksi.create', compact('books', 'anggota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $book = Book::findOrFail($request->book_id);

        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'book_id' => $book->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        $book->decrement('stok');

        return redirect()->route('peminjamans.index')
            ->with('success', 'Buku berhasil dipinjam');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->update([
                'status' => 'kembali',
                'tanggal_kembali' => now(),
            ]);

            $peminjaman->book->increment('stok');
        }

        return redirect()->back()->with('success', 'Buku dikembalikan');
    }
}

