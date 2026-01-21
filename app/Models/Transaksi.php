<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    public $timestamps = false;

    protected $fillable = [
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'id_user',
        'id_book'
    ];

    public function user()
    {
        return $this->belongsTo(user::class, 'id_user');
    }

    public function book()
    {
        return $this->belongsTo(book::class, 'id_book');
    }
}
