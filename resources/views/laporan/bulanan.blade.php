@extends('layouts.laporan', ['title' => 'Laporan Bulanan'])

@section('content')
    <h1 class="text-center">Laporan Bulanan</h1>
    <p>Bulan : {{ $bulan }} {{ request()->tahun }}</p>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Transaksi Berhasil</th>
                <th>Transaksi Batal</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($penjualan as $key => $row)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->tgl }}</td>
                <td>{{ $row->transaksi_selesai }}</td>
                <td>{{ $row->transaksi_batal }}</td>
                <td>{{ number_format($row->total_selesai, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Jumlah Total</th>
                <th class="table-success fw-bold">{{ $totalBerhasilCount }}</th>
                <th class="table-danger fw-bold">{{ $totalBatalCount }}</th>
                <th>{{ number_format($totalBerhasilSum, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    {{-- Tambahan Kesimpulan --}}
    <h4>Kesimpulan</h4>
    <ul>
        <li>
            Transaksi Berhasil: {{ $totalBerhasilCount }}
            (Total Rp {{ number_format($totalBerhasilSum, 0, ',', '.') }})
        </li>
        <li>
            Transaksi Batal: {{ $totalBatalCount }}
            (Total Rp {{ number_format($totalBatalSum, 0, ',', '.') }})
        </li>
    </ul>
@endsection