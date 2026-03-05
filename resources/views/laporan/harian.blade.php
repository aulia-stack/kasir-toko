@extends('layouts.laporan',['title'=>'Laporan Harian'])
@section('content')

<h1 class="text-center">Laporan Harian</h1>

<p>Tanggal : {{ date('d/m/Y', strtotime( request()->tanggal )) }}</p>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>No. Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Status</th>
            <th>Waktu</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @foreach ($penjualan as $item)
            <tr @if($item->status == 'batal') style="background:#f8d7da" @endif>
                <td>{{ $no++ }}</td>
                <td>{{ $item->nomor_transaksi }}</td>
                <td>{{ $item->nama_pelanggan }}</td>
                <td>{{ $item->nama_kasir }}</td>
                <td>
                    @if($item->status == 'selesai')
                        <span class="badge bg-success">{{ ucwords($item->status) }}</span>
                    @elseif($item->status == 'batal')
                        <span class="badge bg-danger">{{ ucwords($item->status) }}</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ ucwords($item->status) }}</span>
                    @endif
                </td>
                <td>{{ date('H:i:s', strtotime($item->tanggal)) }}</td>
                <td>
                    @if($item->status == 'batal')
                        <s>{{ number_format($item->total, 0, ',', '.') }}</s>
                    @else
                        {{ number_format($item->total, 0, ',', '.') }}
                    @endif
                </td>
            </tr>
        @endforeach

        {{-- Jumlah Total Semua Transaksi Selesai --}}
        <tr>
            <th colspan="6" style="text-align:right;">Jumlah Total</th>
            <th>{{ number_format($penjualan->where('status','!=','batal')->sum('total'), 0, ',', '.') }}</th>
        </tr>
    </tbody>
</table>

<br>

{{-- Kesimpulan --}}
@php
    $jumlah_berhasil = $penjualan->where('status','!=','batal')->count();
    $total_berhasil = $penjualan->where('status','!=','batal')->sum('total');

    $jumlah_batal = $penjualan->where('status','batal')->count();
    $total_batal = $penjualan->where('status','batal')->sum('total');
@endphp

<h4>KESIMPULAN</h4>
<ul>
    <li><b>Transaksi Berhasil:</b> {{ $jumlah_berhasil }} transaksi, Total: {{ number_format($total_berhasil, 0, ',', '.') }}</li>
    <li><b>Transaksi Batal:</b> {{ $jumlah_batal }} transaksi, Total: {{ number_format($total_batal, 0, ',', '.') }}</li>
</ul>

@endsection