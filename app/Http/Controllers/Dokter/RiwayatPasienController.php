<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Periksa;
use Illuminate\Support\Facades\Auth;

class RiwayatPasienController extends Controller
{
    public function index()
    {
        $riwayatPasien = Periksa::whereHas('daftarPoli.jadwalPeriksa', function ($query): void {
            $query->where('id_dokter', Auth::id());
        })
            ->with([
                'daftarPoli.pasien',
                'daftarPoli.jadwalPeriksa.dokter',
                'detailPeriksas.obat',
            ])
            ->latest('tgl_periksa')
            ->get();

        return view('dokter.riwayat-pasien.index', compact('riwayatPasien'));
    }

    public function show(int $id)
    {
        $periksa = Periksa::where('id', $id)
            ->whereHas('daftarPoli.jadwalPeriksa', function ($query): void {
                $query->where('id_dokter', Auth::id());
            })
            ->with([
                'daftarPoli.pasien',
                'daftarPoli.jadwalPeriksa.dokter.poli',
                'detailPeriksas.obat',
            ])
            ->firstOrFail();

        return view('dokter.riwayat-pasien.show', compact('periksa'));
    }
}
