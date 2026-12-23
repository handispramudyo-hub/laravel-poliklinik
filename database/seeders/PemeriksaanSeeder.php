<?php

namespace Database\Seeders;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\User;
use Illuminate\Database\Seeder;

class PemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        $pasiens = User::where('role', 'pasien')->orderBy('id')->get();
        $jadwals = JadwalPeriksa::orderBy('id')->get();
        $obats = Obat::orderBy('id')->get();

        if ($pasiens->isEmpty() || $jadwals->isEmpty() || $obats->isEmpty()) {
            return;
        }

        $keluhans = [
            'Demam dan sakit kepala',
            'Batuk berdahak',
            'Sakit perut',
            'Nyeri sendi',
            'Sering pusing',
        ];

        $catatans = [
            'Minum obat 3 kali sehari dan banyak minum air.',
            'Istirahat cukup, hindari makanan pedas.',
            'Kontrol kembali jika keluhan belum membaik.',
            'Lanjutkan obat sampai habis.',
            'Perbanyak istirahat dan konsumsi vitamin.',
        ];

        foreach (range(0, 7) as $index) {
            $pasien = $pasiens[$index % $pasiens->count()];
            $jadwal = $jadwals[$index] ?? $jadwals[0];

            $daftar = DaftarPoli::firstOrCreate(
                [
                    'id_pasien' => $pasien->id,
                    'id_jadwal' => $jadwal->id,
                ],
                [
                    'keluhan' => $keluhans[$index % count($keluhans)],
                    'no_antrian' => 1,
                ],
            );

            $selectedObats = array_unique([
                $obats[$index % $obats->count()]->id,
                $obats[($index + 1) % $obats->count()]->id,
            ]);

            $totalObat = $obats->whereIn('id', $selectedObats)->sum('harga');

            $periksa = Periksa::firstOrCreate(
                ['id_daftar_poli' => $daftar->id],
                [
                    'tgl_periksa' => now()->subDays(7 - $index)->setTime(9 + ($index % 8), 0),
                    'catatan' => $catatans[$index % count($catatans)],
                    'biaya_periksa' => $totalObat + 150000,
                ],
            );

            foreach ($selectedObats as $idObat) {
                DetailPeriksa::firstOrCreate([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $idObat,
                ]);
            }
        }
    }
}
