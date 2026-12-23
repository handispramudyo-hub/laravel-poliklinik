<?php

namespace Database\Seeders;

use App\Models\JadwalPeriksa;
use App\Models\User;
use Illuminate\Database\Seeder;

class JadwalPeriksaSeeder extends Seeder
{
    public function run(): void
    {
        $jadwals = [
            ['dokter' => 0, 'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00'],
            ['dokter' => 1, 'hari' => 'Selasa', 'jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00'],
            ['dokter' => 2, 'hari' => 'Rabu', 'jam_mulai' => '13:00:00', 'jam_selesai' => '17:00:00'],
            ['dokter' => 3, 'hari' => 'Kamis', 'jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00'],
            ['dokter' => 4, 'hari' => 'Jumat', 'jam_mulai' => '13:00:00', 'jam_selesai' => '17:00:00'],
            ['dokter' => 0, 'hari' => 'Sabtu', 'jam_mulai' => '08:00:00', 'jam_selesai' => '11:00:00'],
            ['dokter' => 1, 'hari' => 'Minggu', 'jam_mulai' => '09:00:00', 'jam_selesai' => '12:00:00'],
            ['dokter' => 2, 'hari' => 'Senin', 'jam_mulai' => '13:00:00', 'jam_selesai' => '17:00:00'],
        ];

        $dokters = User::where('role', 'dokter')->orderBy('id')->get();

        if ($dokters->isEmpty()) {
            return;
        }

        foreach ($jadwals as $jadwal) {
            $dokter = $dokters[$jadwal['dokter']] ?? $dokters[0];

            JadwalPeriksa::firstOrCreate(
                [
                    'id_dokter' => $dokter->id,
                    'hari' => $jadwal['hari'],
                ],
                [
                    'jam_mulai' => $jadwal['jam_mulai'],
                    'jam_selesai' => $jadwal['jam_selesai'],
                ],
            );
        }
    }
}
