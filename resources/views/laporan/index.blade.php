@extends('adminlte::page')

@section('title', 'Laporan Peminjaman')

@section('content_header')
<h1 class="fw-bold">📊 Laporan Peminjaman</h1>
@stop

@section('content')

{{-- ================= FILTER ================= --}}
<form method="GET" class="mb-3 row g-2">
    <div class="col-auto">
        <select name="tipe" class="form-control">
            <option value="harian" {{ $tipe=='harian'?'selected':'' }}>Harian</option>
            <option value="mingguan" {{ $tipe=='mingguan'?'selected':'' }}>Mingguan</option>
            <option value="bulanan" {{ $tipe=='bulanan'?'selected':'' }}>Bulanan</option>
            <option value="tahunan" {{ $tipe=='tahunan'?'selected':'' }}>Tahunan</option>
        </select>
    </div>
    <div class="col-auto">
        <input type="date" name="start" value="{{ $start }}" class="form-control">
    </div>
    <div class="col-auto">
        <input type="date" name="end" value="{{ $end }}" class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

{{-- ================= REKAP TABEL ================= --}}
<div class="card">
    <div class="card-header bg-info text-white fw-bold">
        📅 Rekap Peminjaman
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-striped mb-0 text-center">
            <thead class="table-dark">
                <tr>
                    <th>Periode</th>
                    <th>Total Peminjaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($rekap as $r)
                <tr>
                    <td>{{ $r->periode }}</td>
                    <td>{{ $r->total }}</td>
                    <td>
                        <a href="{{ url('laporan/rekap/'.$r->periode) }}" class="btn btn-sm btn-primary">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@stop
