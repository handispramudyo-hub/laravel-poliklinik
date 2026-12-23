<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId): void {
                $query->where('id_dokter', $dokterId);
            })
            ->join('jadwal_periksa', 'daftar_poli.id_jadwal', '=', 'jadwal_periksa.id')
            ->orderBy('jadwal_periksa.hari')
            ->orderBy('jadwal_periksa.jam_mulai')
            ->orderBy('daftar_poli.no_antrian')
            ->select('daftar_poli.*')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create(int $id)
    {
        $daftarPoli = DaftarPoli::where('id', $id)
            ->whereHas('jadwalPeriksa', function ($query): void {
                $query->where('id_dokter', Auth::id());
            })
            ->with(['pasien', 'periksas'])
            ->firstOrFail();

        if ($daftarPoli->periksas->isNotEmpty()) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa.');
        }

        $obats = Obat::all();

        return view('dokter.periksa-pasien.create', compact('daftarPoli', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json' => 'required|json',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer|min:0',
        ]);

        $daftarPoli = DaftarPoli::where('id', $validated['id_daftar_poli'])
            ->whereHas('jadwalPeriksa', function ($query): void {
                $query->where('id_dokter', Auth::id());
            })
            ->firstOrFail();

        $obatIds = json_decode($validated['obat_json'], true);

        Validator::make(
            ['obat_ids' => $obatIds],
            ['obat_ids' => 'required|array|min:1', 'obat_ids.*' => 'exists:obat,id'],
        )->validate();

        $sudahDiperiksa = DB::transaction(function () use ($daftarPoli, $validated, $obatIds): bool {
            $daftarPoli = DaftarPoli::whereKey($daftarPoli->id)->lockForUpdate()->firstOrFail();

            if (Periksa::where('id_daftar_poli', $daftarPoli->id)->exists()) {
                return true;
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $daftarPoli->id,
                'tgl_periksa' => now(),
                'catatan' => $validated['catatan'] ?? null,
                'biaya_periksa' => (int) $validated['biaya_periksa'] + 150000,
            ]);

            foreach (array_unique($obatIds) as $idObat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $idObat,
                ]);
            }

            return false;
        });

        if ($sudahDiperiksa) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa.');
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}
