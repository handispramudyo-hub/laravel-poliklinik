<?php

namespace Database\Seeders;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $poliIds = Poli::orderBy('id')->pluck('id')->all();

        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Admin',
                'alamat' => 'Jl. Merdeka No. 1, Tarakan',
                'no_ktp' => '7171010101900001',
                'no_hp' => '08111111111',
                'role' => 'admin',
                'password' => Hash::make('admin'),
            ],
        );

        $dokters = [
            ['nama' => 'Dokter', 'email' => 'dokter@gmail.com', 'no_ktp' => '7171010101850002', 'no_hp' => '08222222222'],
            ['nama' => 'dr. Andi Pratama', 'email' => 'andi.dokter@gmail.com', 'no_ktp' => '7171010101850003', 'no_hp' => '08222222223'],
            ['nama' => 'dr. Budi Santoso', 'email' => 'budi.dokter@gmail.com', 'no_ktp' => '7171010101850004', 'no_hp' => '08222222224'],
            ['nama' => 'dr. Siti Rahmawati', 'email' => 'siti.dokter@gmail.com', 'no_ktp' => '7171010101850005', 'no_hp' => '08222222225'],
            ['nama' => 'dr. Rina Kartika', 'email' => 'rina.dokter@gmail.com', 'no_ktp' => '7171010101850006', 'no_hp' => '08222222226'],
        ];

        foreach ($dokters as $index => $dokter) {
            User::firstOrCreate(
                ['email' => $dokter['email']],
                [
                    'nama' => $dokter['nama'],
                    'alamat' => 'Jl. Gajah Mada No. '.($index + 2).', Tarakan',
                    'no_ktp' => $dokter['no_ktp'],
                    'no_hp' => $dokter['no_hp'],
                    'role' => 'dokter',
                    'id_poli' => $poliIds[$index] ?? null,
                    'password' => Hash::make('dokter'),
                ],
            );
        }

        $pasiens = [
            ['nama' => 'Pasien', 'email' => 'pasien@gmail.com', 'no_ktp' => '7171010101950003', 'no_hp' => '08333333333'],
            ['nama' => 'Siti Aminah', 'email' => 'siti.pasien@gmail.com', 'no_ktp' => '7171010101950004', 'no_hp' => '08333333334'],
            ['nama' => 'Budi Setiawan', 'email' => 'budi.pasien@gmail.com', 'no_ktp' => '7171010101950005', 'no_hp' => '08333333335'],
            ['nama' => 'Andi Saputra', 'email' => 'andi.pasien@gmail.com', 'no_ktp' => '7171010101950006', 'no_hp' => '08333333336'],
            ['nama' => 'Rina Melati', 'email' => 'rina.pasien@gmail.com', 'no_ktp' => '7171010101950007', 'no_hp' => '08333333337'],
        ];

        foreach ($pasiens as $index => $pasien) {
            User::firstOrCreate(
                ['email' => $pasien['email']],
                [
                    'nama' => $pasien['nama'],
                    'alamat' => 'Jl. Pahlawan No. '.($index + 3).', Tarakan',
                    'no_ktp' => $pasien['no_ktp'],
                    'no_hp' => $pasien['no_hp'],
                    'no_rm' => 'RM-'.str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT),
                    'role' => 'pasien',
                    'password' => Hash::make('pasien'),
                ],
            );
        }
    }
}
