<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PoliController extends Controller
{
    public function get()
    {
        return view('pasien.daftar', [
            'user' => Auth::user(),
            'polis' => Poli::all(),
            'jadwals' => JadwalPeriksa::with('dokter', 'dokter.poli')->get(),
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
        ]);

        $jadwal = JadwalPeriksa::with('dokter')->findOrFail($validated['id_jadwal']);

        if ((int) $jadwal->dokter->id_poli !== (int) $validated['id_poli']) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jadwal yang dipilih tidak sesuai dengan poli.');
        }

        DB::transaction(function () use ($validated, $jadwal): void {
            JadwalPeriksa::whereKey($jadwal->id)->lockForUpdate()->first();

            $maxAntrian = DaftarPoli::where('id_jadwal', $jadwal->id)->max('no_antrian');

            DaftarPoli::create([
                'id_pasien' => Auth::id(),
                'id_jadwal' => $jadwal->id,
                'keluhan' => $validated['keluhan'] ?? null,
                'no_antrian' => ((int) $maxAntrian) + 1,
            ]);
        });

        return redirect()
            ->route('pasien.riwayat.index')
            ->with('success', 'Berhasil mendaftar ke poli.');
    }
}
