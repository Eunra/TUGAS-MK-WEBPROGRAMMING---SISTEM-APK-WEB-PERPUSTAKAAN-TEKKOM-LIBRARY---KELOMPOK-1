@extends('adminlte::page')

@section('title', 'Rekap Bulanan')

@section('content_header')
    <h1>📅 Rekap Peminjaman Bulan {{ $bulan }}</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $i => $d)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $d->anggota->nama ?? '-' }}</td>
                        <td>{{ $d->book->judul ?? '-' }}</td>
                        <td>{{ $d->tanggal_pinjam }}</td>
                        <td>
                            <span class="badge bg-{{ $d->status == 'dipinjam' ? 'warning' : 'success' }}">
                                {{ ucfirst($d->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">
    ⬅ Kembali ke Dashboard
</a>
@endsection
