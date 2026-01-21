@extends('adminlte::page')

@section('title', 'Edit Kategori')

@section('content_header')
<h1 class="fw-bold text-warning">✏️ Edit Kategori</h1>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label fw-bold">Nama Kategori</label>
                <input type="text" name="nama" id="nama" 
                       class="form-control" 
                       value="{{ old('nama', $category->nama) }}" 
                       required>
                @error('nama')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
</div>
@endsection
