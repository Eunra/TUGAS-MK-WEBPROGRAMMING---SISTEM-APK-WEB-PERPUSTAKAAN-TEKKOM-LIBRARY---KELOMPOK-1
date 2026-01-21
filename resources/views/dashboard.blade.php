@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1 class="fw-bold">📊 Dashboard Perpustakaan</h1>
<p class="text-muted">👋 Selamat datang, Admin</p>
@stop

@section('content')

{{-- ================= STATISTIK ================= --}}
<div class="row g-3">
    <div class="col-lg-3 col-6">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <h3 class="card-title">{{ $totalBuku }}</h3>
                <p class="card-text">Total Buku</p>
                <i class="fas fa-book fa-2x float-end"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <h3 class="card-title">{{ $totalKategori }}</h3>
                <p class="card-text">Kategori</p>
                <i class="fas fa-tags fa-2x float-end"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="card bg-info text-white shadow-sm">
            <div class="card-body">
                <h3 class="card-title">{{ $totalAnggota }}</h3>
                <p class="card-text">Anggota</p>
                <i class="fas fa-users fa-2x float-end"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="card bg-warning text-dark shadow-sm">
            <div class="card-body">
                <h3 class="card-title">{{ $bukuDipinjam }}</h3>
                <p class="card-text">Sedang Dipinjam</p>
                <i class="fas fa-exchange-alt fa-2x float-end"></i>
            </div>
        </div>
    </div>
</div>

{{-- ================= GRAFIK + REKAP SAMPING ================= --}}
<div class="row mt-4">
    {{-- Grafik utama --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                📈 Grafik Peminjaman Bulanan
            </div>
            <div class="card-body">
                <canvas id="peminjamanChart" height="150"></canvas>
            </div>
        </div>
    </div>

    {{-- Rekap Bulanan Samping --}}
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white fw-bold">
                📅 Rekap Bulanan
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse($rekapBulanan as $r)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $r->bulan }}
                            <span class="badge bg-primary rounded-pill">{{ $r->total }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">
                            Belum ada data peminjaman
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('peminjamanChart');

const labels = @json($bulan);
const dataPeminjaman = @json($jumlahPeminjaman);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: dataPeminjaman,
            backgroundColor: '#4e73df',
            borderRadius: 6
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});
</script>
@stop
