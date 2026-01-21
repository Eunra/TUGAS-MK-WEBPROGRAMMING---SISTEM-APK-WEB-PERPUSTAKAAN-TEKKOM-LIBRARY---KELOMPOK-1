<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // ================= REKAP FLEXIBLE =================
    public function index(Request $request)
    {
        $tipe  = $request->input('tipe', 'bulanan'); // default bulanan
        $start = $request->input('start');
        $end   = $request->input('end');

        // ================= SQLITE FRIENDLY =================
        $column = match($tipe) {
            'harian'   => "strftime('%Y-%m-%d', tanggal_pinjam)",
            'mingguan' => "strftime('%W-%Y', tanggal_pinjam)",
            'bulanan'  => "strftime('%Y-%m', tanggal_pinjam)",
            'tahunan'  => "strftime('%Y', tanggal_pinjam)",
            default    => "strftime('%Y-%m', tanggal_pinjam)",
        };

        $query = Peminjaman::select(
            DB::raw("$column as periode"),
            DB::raw("COUNT(*) as total")
        );

        if ($start && $end) {
            $query->whereBetween('tanggal_pinjam', [$start, $end]);
        }

        $rekap = $query->groupBy('periode')
                       ->orderBy('periode', 'desc')
                       ->get();

        return view('laporan.index', compact('rekap', 'tipe', 'start', 'end'));
    }

    // ================= DETAIL PER PERIODE =================
    public function rekapDetail($periode)
    {
        // Dapatkan semua peminjaman di periode tertentu
        $detail = Peminjaman::with('anggota', 'book')
            ->whereRaw("strftime('%Y-%m-%d', tanggal_pinjam) = ? OR
                        strftime('%W-%Y', tanggal_pinjam) = ? OR
                        strftime('%Y-%m', tanggal_pinjam) = ? OR
                        strftime('%Y', tanggal_pinjam) = ?", 
                        [$periode, $periode, $periode, $periode])
            ->get();

        return view('laporan.rekap_detail', compact('detail', 'periode'));
    }
}
