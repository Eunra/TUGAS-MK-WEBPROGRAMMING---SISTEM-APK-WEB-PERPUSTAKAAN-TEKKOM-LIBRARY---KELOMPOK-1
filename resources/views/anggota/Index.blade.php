@extends('adminlte::page')

@section('title', 'Data Anggota')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="fw-bold text-primary mb-0">
        👥 Data Anggota
    </h1>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">
        ➕ Tambah Anggota
    </a>
</div>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggota as $a)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $a->nama }}</td>
                            <td class="text-start">{{ $a->alamat }}</td>
                            <td>
                                <span class="badge bg-info">{{ $a->no_hp }}</span>
                            </td>
                            <td>
                                <!-- Tombol Edit -->
                                <a href="{{ route('anggota.edit', $a->id) }}" class="btn btn-warning btn-sm">
                                    ✏ Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('anggota.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Data anggota masih kosong
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
