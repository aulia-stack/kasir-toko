@extends('layouts.main')

@section('title', 'Pelanggan')

@section('content')
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="card-title">Ubah Pelanggan</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('pelanggan.update', ['pelanggan' => $pelanggan->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pelanggan->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <x-textarea name="alamat" label="Alamat" value="{{ old('alamat', $pelanggan->alamat) }}"></x-textarea>
                <div class="form-group">
                    <label for="nomor_tlp">Nomor HP</label>
                    <input type="text" name="nomor_tlp" id="nomor_tlp" class="form-control @error('nomor_tlp') is-invalid @enderror" value="{{ old('nomor_tlp', $pelanggan->nomor_tlp) }}">
                    @error('nomor_tlp')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Update Pelanggan</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection