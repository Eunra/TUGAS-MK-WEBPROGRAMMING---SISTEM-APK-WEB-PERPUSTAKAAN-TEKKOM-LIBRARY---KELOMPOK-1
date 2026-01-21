@extends('adminlte::page')

@section('title', 'Data Peminjaman')

@section('content')
<div class="card shadow-sm border-0">

    <div class="card-header bg-primary">
        <h5 class="card-title text-white fw-bold mb-0">
            <i class="fas fa-book-reader me-2"></i> Data Peminjaman Buku
        </h5>

        <div class="card-tools">
            <a href="{{ route('peminjamans.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Peminjaman
            </a>
        </div>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-1"></i>
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                        @php
                            // Hitung tanggal jatuh tempo
                            $tglPinjam = \Carbon\Carbon::parse($p->tanggal_pinjam);
                            $tglJatuhTempo = $p->tanggal_jatuh_tempo
                                ? \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)
                                : $tglPinjam->copy()->addDays(7);

                            // Keterangan terlambat / tepat waktu / belum kembali
                            if ($p->tanggal_kembali) {
                                $tglKembali = \Carbon\Carbon::parse($p->tanggal_kembali);
                                $keterangan = $tglKembali->gt($tglJatuhTempo) ? 'Terlambat' : 'Tepat Waktu';
                            } else {
                                $keterangan = 'Belum Kembali';
                            }
                        @endphp

                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $p->anggota->nama }}</td>
                            <td>{{ $p->book->judul }}</td>
                            <td class="text-center">{{ $tglPinjam->format('d-m-Y') }}</td>
                            <td class="text-center">
                                {{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') : '-' }}
                            </td>
                            <td class="text-center">
                                @if($p->status === 'dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($keterangan === 'Terlambat')
                                    <span class="badge bg-danger">{{ $keterangan }}</span>
                                @elseif($keterangan === 'Tepat Waktu')
                                    <span class="badge bg-success">{{ $keterangan }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $keterangan }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($p->status === 'dipinjam')
                                    <form action="{{ route('peminjamans.kembali', $p->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-undo"></i> Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-1"></i>
                                Belum ada data peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
