<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Category;
use App\Models\Anggota;
use App\Models\Peminjaman;

class HomeController extends Controller
{
    public function index()
    {
        $totalBuku     = Book::count();
        $totalKategori = Category::count();
        $totalAnggota  = Anggota::count();
        $bukuDipinjam  = Peminjaman::where('status', 'dipinjam')->count();

        $rekapBulanan = DB::table('peminjamans')
            ->select(
                DB::raw("strftime('%m-%Y', tanggal_pinjam) as bulan"),
                DB::raw("COUNT(*) as total")
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $bulan = $rekapBulanan->pluck('bulan');
        $jumlahPeminjaman = $rekapBulanan->pluck('total');

        return view('dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalAnggota',
            'bukuDipinjam',
            'rekapBulanan',
            'bulan',
            'jumlahPeminjaman'
        ));
    }

    public function rekapBulanan($bulan)
    {
        $data = Peminjaman::whereRaw(
                "strftime('%m-%Y', tanggal_pinjam) = ?",
                [$bulan]
            )
            ->with(['anggota', 'book'])
            ->get();

        return view('rekap.bulanan', compact('data', 'bulan'));
    }
}
