<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas.detailPeriksas.obat',
            ])
            ->latest()
            ->get();

        return view('pasien.riwayat.index', compact('pendaftarans'));
    }

    public function show(int $id)
    {
        $pendaftaran = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas.detailPeriksas.obat',
            ])
            ->findOrFail($id);

        $periksa = $pendaftaran->periksas->first();

        if (! $periksa) {
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa.');
        }

        return view('pasien.riwayat.show', compact('pendaftaran', 'periksa'));
    }
}
