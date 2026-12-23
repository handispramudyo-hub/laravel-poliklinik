<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        $polis = [
            ['nama_poli' => 'Poli Umum', 'keterangan' => 'Pemeriksaan umum dan penyakit ringan'],
            ['nama_poli' => 'Poli Anak', 'keterangan' => 'Pelayanan kesehatan anak'],
            ['nama_poli' => 'Poli Kandungan', 'keterangan' => 'Pemeriksaan kehamilan dan kandungan'],
            ['nama_poli' => 'Poli Bedah', 'keterangan' => 'Pemeriksaan dan tindakan bedah'],
            ['nama_poli' => 'Poli Penyakit Dalam', 'keterangan' => 'Penanganan penyakit dalam'],
        ];

        foreach ($polis as $poli) {
            Poli::firstOrCreate(['nama_poli' => $poli['nama_poli']], $poli);
        }
    }
}
