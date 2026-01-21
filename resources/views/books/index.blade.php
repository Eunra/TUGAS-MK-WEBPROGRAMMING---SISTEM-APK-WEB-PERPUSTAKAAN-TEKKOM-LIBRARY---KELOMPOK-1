@extends('adminlte::page')

@section('title', 'Data Buku')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="fw-bold text-primary mb-0">📘 Data Buku</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
</div>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th width="80">Stok</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start fw-semibold">{{ $b->judul }}</td>
                        <td class="text-start">{{ $b->penulis }}</td>
                        <td>
                            <span class="badge bg-info text-dark px-3 py-2">
                                {{ optional($b->category)->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($b->stok > 0)
                                <span class="badge bg-success px-3 py-2">
                                    {{ $b->stok }}
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2">
                                    Habis
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('books.edit', $b->id) }}"
                               class="btn btn-sm btn-warning me-1">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('books.destroy', $b->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus buku?')"
                                        class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-muted py-4">
                            📭 Data buku masih kosong
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
