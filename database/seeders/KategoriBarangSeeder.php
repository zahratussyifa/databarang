<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('kategori_barang')->truncate();

        DB::table('kategori_barang')->insert([
            [
            'id' => '1',
            'nama_kategori' => 'Laptop'
            ],
            [
                'id' => '2',
                'nama_kategori' => 'Mouse'
            ],
            [
                'id' => '3',
                'nama_kategori' => 'Keyboard'
            ],
        ]);
    }
}
