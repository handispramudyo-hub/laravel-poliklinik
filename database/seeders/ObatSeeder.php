<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            ['nama_obat' => 'Paracetamol', 'kemasan' => 'Strip', 'harga' => 15000, 'stok' => 50],
            ['nama_obat' => 'Ambroksol', 'kemasan' => 'Botol', 'harga' => 25000, 'stok' => 30],
            ['nama_obat' => 'Ibuprofen', 'kemasan' => 'Strip', 'harga' => 20000, 'stok' => 40],
            ['nama_obat' => 'Vitamin C', 'kemasan' => 'Botol', 'harga' => 18000, 'stok' => 60],
            ['nama_obat' => 'Amoxicillin', 'kemasan' => 'Strip', 'harga' => 35000, 'stok' => 25],
        ];

        foreach ($obats as $obat) {
            Obat::firstOrCreate(['nama_obat' => $obat['nama_obat']], $obat);
        }
    }
}
