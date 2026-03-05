<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;


class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.form');
    }

    public function harian(Request $request)
    {
        $penjualan = DB::table('penjualans')
        ->join('users', 'users.id', '=', 'penjualans.user_id')
        ->leftJoin('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
        ->whereDate('penjualans.tanggal', $request->tanggal)
        ->select(
            'penjualans.nomor_transaksi',
            'penjualans.status',
            'penjualans.tanggal',
            'users.nama as nama_kasir',
            DB::raw("COALESCE(pelanggans.nama, 'Pelanggan') as nama_pelanggan"),
            'penjualans.total'
        )
        ->orderBy('penjualans.id')
        ->get();

    return view('laporan.harian', [
        'penjualan' => $penjualan
    ]);
    }

    public function bulanan(Request $request)
{
    $penjualan = Penjualan::select(
            DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') as tgl"),
            DB::raw("SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END) as total_selesai"),
            DB::raw("COUNT(CASE WHEN status = 'selesai' THEN id END) as transaksi_selesai"),
            DB::raw("COUNT(CASE WHEN status = 'batal' THEN id END) as transaksi_batal")
        )
        ->whereMonth('tanggal', $request->bulan)
        ->whereYear('tanggal', $request->tahun)
        ->groupBy('tgl')
        ->get();

    // Total transaksi berhasil
    $totalBerhasil = Penjualan::whereMonth('tanggal', $request->bulan)
        ->whereYear('tanggal', $request->tahun)
        ->where('status', 'selesai');

    $totalBerhasilCount = $totalBerhasil->count();
    $totalBerhasilSum   = $totalBerhasil->sum('total');

    // Total transaksi batal
    $totalBatal = Penjualan::whereMonth('tanggal', $request->bulan)
        ->whereYear('tanggal', $request->tahun)
        ->where('status', 'batal');

    $totalBatalCount = $totalBatal->count();
    $totalBatalSum   = $totalBatal->sum('total');

    $nama_bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $bulan = $nama_bulan[$request->bulan - 1] ?? null;

    return view('laporan.bulanan', [
        'penjualan' => $penjualan,
        'bulan'     => $bulan,
        'totalBerhasilCount' => $totalBerhasilCount,
        'totalBerhasilSum'   => $totalBerhasilSum,
        'totalBatalCount'    => $totalBatalCount,
        'totalBatalSum'      => $totalBatalSum,
    ]);
}
}