<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barangs')->insert([
            'gambar' => 'nophoto.jpg',
            'nama_barang' => 'Laptop',
            'id_jenis' => 1,
            'harga_beli' => 1000000,
            'harga_jual' => 1500000,
            'stok' => 100
        ]);
    }
}
