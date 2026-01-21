<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota'; // ⬅️ INI KUNCINYA

    protected $fillable = [
        'nama',
        'nim',
        'alamat',
        'no_hp'
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
