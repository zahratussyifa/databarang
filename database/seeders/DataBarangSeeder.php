<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\data_barang;

class DataBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
            'kategori_id' => 1,
            'kode_barang' => 'B001',
            'nama_barang' => 'Laptop Asus',
            'harga' => 7500000
            ],
            [
            'kategori_id' => 2,
            'kode_barang' => 'B002',
            'nama_barang' => 'Mouse Logitech',
            'harga' => 1500000
            ],
            [
            'kategori_id' => 3,
            'kode_barang' => 'B003',
            'nama_barang' => 'Keyboard Mechanical',
            'harga' => 3500000
            ],
        ];
        foreach ($data as $item) {
            data_barang::create($item);
        }
    }
}
