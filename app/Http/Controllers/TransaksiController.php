<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman; // pastikan model namanya Peminjaman
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi beserta relasi buku & anggota
        $transaksis = Peminjaman::with(['book', 'anggota'])->get();

        return view('transaksi.index', compact('transaksis'));
    }
}
