@extends('adminlte::page')

@section('title', 'Detail Peminjaman')

@section('content_header')
<h1 class="fw-bold">📄 Detail Peminjaman Periode {{ $periode }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-bordered table-striped mb-0 text-center">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Hari Terlambat</th>
                </tr>
            </thead>
            <tbody>
            @forelse($detail as $i => $d)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $d->anggota->nama }}</td>
                    <td>{{ $d->book->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ $d->tanggal_kembali ? \Carbon\Carbon::parse($d->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
                    <td>{{ ucfirst($d->status) }}</td>
                    <td>{{ $d->is_terlambat ? $d->hari_terlambat.' hari' : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data peminjaman</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
