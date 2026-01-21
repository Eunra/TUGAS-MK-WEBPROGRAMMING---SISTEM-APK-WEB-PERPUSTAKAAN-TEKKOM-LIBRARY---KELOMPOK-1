<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'anggota_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
    ];

    // ================= RELASI =================
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // ================= LOGIC PEMINJAMAN =================

    // 🔥 Jatuh tempo = 7 hari
    public function getTanggalJatuhTempoAttribute()
    {
        return $this->tanggal_pinjam->copy()->addDays(7);
    }

    // 🔥 Apakah terlambat
    public function getIsTerlambatAttribute()
    {
        if ($this->status !== 'dipinjam') {
            return false;
        }

        if ($this->tanggal_kembali) {
            return $this->tanggal_kembali->gt($this->tanggal_jatuh_tempo);
        }

        return now()->gt($this->tanggal_jatuh_tempo);
    }

    // 🔥 Hitung jumlah hari terlambat
    public function getHariTerlambatAttribute()
    {
        if (!$this->is_terlambat) {
            return 0;
        }

        $tanggalAcuan = $this->tanggal_kembali ?? now();

        return $this->tanggal_jatuh_tempo->diffInDays($tanggalAcuan);
    }
}
