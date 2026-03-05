@extends('layouts.main')

@section('title', 'Pelanggan')

@section('content')
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="card-title">Buat Pelanggan Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <x-textarea name="alamat" label="Alamat"></x-textarea>
                <div class="form-group">
                    <label for="nomor_tlp">Nomor HP</label>
                    <input type="text" name="nomor_tlp" id="nomor_tlp" class="form-control @error('nomor_tlp') is-invalid @enderror" value="{{ old('nomor_tlp') }}">
                    @error('nomor_tlp')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection