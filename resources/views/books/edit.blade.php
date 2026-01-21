@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5>Edit Buku</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control"
                        value="{{ $book->judul }}" required>
                </div>

                <div class="mb-3">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="form-control"
                        value="{{ $book->penulis }}" required>
                </div>

                                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control"
                        value="{{ $book->stok }}" min="0" required>
                </div>

                <button class="btn btn-success">💾 Update</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">⬅ Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
