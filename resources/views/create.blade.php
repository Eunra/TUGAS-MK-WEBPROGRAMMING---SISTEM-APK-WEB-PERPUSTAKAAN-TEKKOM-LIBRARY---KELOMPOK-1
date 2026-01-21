@extends('adminlte::page')

@section('title', 'Tambah book')

@section('content_header')
    <h1>Tambah book</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <form action="{{ url('books') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Judul book</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" required>
            </div>

            <div class="form-group">
                <label>category</label>
                <input type="text" name="category" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control" required>
            </div>

            <button class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ url('books') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>
@stop
