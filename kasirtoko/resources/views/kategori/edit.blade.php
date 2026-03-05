@extends('layouts.main')

@section('title', 'Kategori')

@section('content')
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="card-title">Ubah Kategori</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('kategori.update', ['kategori' => $kategori->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
                    @error('nama_kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Update Kategori</button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection