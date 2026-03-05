<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;




class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

    \App\Models\User::create([
        'nama' => 'Administrator',
        'username' => 'admin',
        'role' => 'admin',
        'password' => bcrypt('password'),
    ]);

    \App\Models\User::create([
        'nama' => 'Pak Patah Yasin',
        'username' => 'admin 1',
        'role' => 'admin',
        'password' => bcrypt('password'),
    ]);

    \App\Models\User::create([
        'nama' => 'Pak Aldi',
        'username' => 'admin 2',
        'role' => 'admin',
        'password' => bcrypt('password'),
    ]);
    \App\Models\User::create([
        'nama' => 'Petugas',
        'username' => 'petugas',
        'role' => 'petugas',
        'password' => bcrypt('password'),
    ]);

    \App\Models\User::create([
        'nama' => 'Aulia',
        'username' => 'Petugas 1',
        'role' => 'Petugas',
        'password' => bcrypt('password'),
    ]);

    \App\Models\User::create([
        'nama' => 'Bunga',
        'username' => 'Petugas 2',
        'role' => 'Petugas',
        'password' => bcrypt('password'),
    ]);

    \App\Models\User::create([
        'nama' => 'Desi',
        'username' => 'Petugas 3',
        'role' => 'Petugas',
        'password' => bcrypt('password'),
    ]);


    \App\Models\Pelanggan::create([
        'nama' => 'Nabila',
        'alamat' => 'Padaherang',
        'nomor_tlp' => '082288877766'
    ]);

    \App\Models\Pelanggan::create([
        'nama' => 'Aulia',
        'alamat' => 'Kalipucang',
        'nomor_tlp' => '082288866677'
    ]);
    \App\Models\Pelanggan::create([
        'nama' => 'Wanda',
        'alamat' => 'Paleedah',
        'nomor_tlp' => '085864242213'
    ]);

    \App\Models\Pelanggan::create([
        'nama' => 'Bunga',
        'alamat' => 'Sukanagara',
        'nomor_tlp' => '085864242213'
    ]);
    
    \App\Models\Pelanggan::create([
        'nama' => 'Desi',
        'alamat' => 'Gunung Putri',
        'nomor_tlp' => '085864242213'
    ]);
    \App\Models\Kategori::create([
        'nama_kategori' => 'Elektronik',
    ]);

    \App\Models\Kategori::create([
        'nama_kategori' => 'Kecantikan',
    ]);

    \App\Models\Kategori::create([
        'nama_kategori' => 'Kesehatan',
    ]);

    
    \App\Models\Produk::create([
        'kategori_id'=>1,
        'kode_produk'=>'112',
        'nama_produk'=>'Magicom',
        'harga'=>200000,
        'harga_produk'=> 200000 
    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>1,
        'kode_produk'=>'113',
        'nama_produk'=>'Kipas Angin',
        'harga'=>500000,
        'harga_produk'=> 500000 
    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>1,
        'kode_produk'=>'114',
        'nama_produk'=>'Kulkas',
        'harga'=>2000000,
        'harga_produk'=> 2000000 
    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>1,
        'kode_produk'=>'115',
        'nama_produk'=>'Mesin Cuci',
        'harga'=>2000000,
        'harga_produk'=> 2000000 
    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>1,
        'kode_produk'=>'116',
        'nama_produk'=>'Printer',
        'harga'=>1000000,
        'harga_produk'=> 1000000 
    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>2,
        'kode_produk'=>'117',
        'nama_produk'=>'YSL Touche Éclat Glow-Pact Cushion',
        'harga'=>1450000,
        'harga_produk'=> 1450000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>2,
        'kode_produk'=>'118',
        'nama_produk'=>'L’Oreal Paris Elseve Extraordinary Oil',
        'harga'=>150000,
        'harga_produk'=>150000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>2,
        'kode_produk'=>'119',
        'nama_produk'=>'Avoskin Miraculous Refining Toner',
        'harga'=>180000,
        'harga_produk'=> 180000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>2,
        'kode_produk'=>'120',
        'nama_produk'=>'Innisfree Green Tea Seed Serum',
        'harga'=>320000,
        'harga_produk'=> 32000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>2,
        'kode_produk'=>'121',
        'nama_produk'=>'Laneige Water Sleeping Mask',
        'harga'=>350000,
        'harga_produk'=> 350000
    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>3,
        'kode_produk'=>'122',
        'nama_produk'=>'Blackmores Multivitamin',
        'harga'=>250000,
        'harga_produk'=> 250000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>3,
        'kode_produk'=>'123',
        'nama_produk'=>'Blackmores Mega B Complex',
        'harga'=>250000,
        'harga_produk'=> 250000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>3,
        'kode_produk'=>'124',
        'nama_produk'=>'Blackmores Celery 7000',
        'harga'=>170000,
        'harga_produk'=> 170000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>3,
        'kode_produk'=>'125',
        'nama_produk'=>'Blackmores Grape seed',
        'harga'=>245000,
        'harga_produk'=> 245000 

    ]); 

    \App\Models\Produk::create([
        'kategori_id'=>3,
        'kode_produk'=>'126',
        'nama_produk'=>'Blackmores Glucosamine sulfat',
        'harga'=>165000,
        'harga_produk'=> 165000 

    ]); 

    \App\Models\Stok::create([
        'produk_id' => 1,
        'nama_suplier' => 'Cosmos',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 2,
        'nama_suplier' => 'Miyako',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 3,
        'nama_suplier' => 'Samsung',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 4,
        'nama_suplier' => 'LG',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 5,
        'nama_suplier' => 'Canon',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 6,
        'nama_suplier' => 'Sephora',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 7,
        'nama_suplier' => 'Sephora',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 8,
        'nama_suplier' => 'Sephora',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 9,
        'nama_suplier' => 'Sephora',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 10,
        'nama_suplier' => 'Sephora',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);
    
    \App\Models\Stok::create([
        'produk_id' => 11,
        'nama_suplier' => 'Blackmores',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 12,
        'nama_suplier' => 'Blackmores',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);


    \App\Models\Stok::create([
        'produk_id' => 13,
        'nama_suplier' => 'Blackmores',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 14,
        'nama_suplier' => 'Blackmores',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);

    \App\Models\Stok::create([
        'produk_id' => 15,
        'nama_suplier' => 'Blackmores',
        'jumlah' => 100,
        'tanggal' => date('Y-m-d', strtotime('-1 week'))
    ]);


    \App\Models\Produk::where('id', 1)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 2)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 3)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 4)->update([
        'stok' => 100,
    ]);
    
    \App\Models\Produk::where('id', 5)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 6)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 7)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 8)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 9)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 10)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 11)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 12)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 13)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 14)->update([
        'stok' => 100,
    ]);

    \App\Models\Produk::where('id', 15)->update([
        'stok' => 100,
    ]);


    \App\Models\Penjualan::create([
        'user_id' => 1,
        'pelanggan_id' => 1,
        'nomor_transaksi' => date('Ymd') . '0001',
        'tanggal' => date('Y-m-d H:i:s'),
        'subtotal' => 200000,
        'pajak' => 4000,
        'total' =>204000 ,
        'tunai' => 210000,
        'kembalian' => 6000
    ]);

    \App\Models\Penjualan::create([
        'user_id' => 1,
        'pelanggan_id' => 2,
        'nomor_transaksi' => date('Ymd') . '0002',
        'tanggal' => date('Y-m-d H:i:s'),
        'subtotal' => 500000,
        'pajak' => 10000,
        'total' => 510000,
        'tunai' => 515000,
        'kembalian' => 5000
    ]);


    \App\Models\DetilPenjualan::create([
        'penjualan_id' => 1,
        'produk_id' => 1,
        'jumlah' => 1,
        'harga_produk' => 200000,
        'subtotal' => 200000,
    ]);

    \App\Models\DetilPenjualan::create([
        'penjualan_id' => 2,
        'produk_id' => 2,
        'jumlah' => 1,
        'harga_produk' => 500000,
        'subtotal' => 500000,
    ]);

   }
}