@extends('adminlte::page')

@section('title', 'Tambah Peminjaman')

@section('content_header')
    <h1 class="fw-bold text-primary">➕ Tambah Peminjaman</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                Form Peminjaman Buku
            </div>

            <div class="card-body">
                <form action="{{ route('peminjamans.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Anggota</label>
                        <select name="anggota_id" class="form-control" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggota as $a)
                                <option value="{{ $a->id }}">{{ $a->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Buku</label>
                        <select name="book_id" class="form-control" required>
                            @foreach($books as $b)
                                <option value="{{ $b->id }}">
                                    {{ $b->judul }} (stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary">
                            ⬅ Kembali
                        </a>
                        <button class="btn btn-primary">
                            💾 Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
