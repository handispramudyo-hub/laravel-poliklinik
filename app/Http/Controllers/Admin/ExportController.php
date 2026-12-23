<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ExportController extends Controller
{
    public function dokterExcel()
    {
        return Excel::download(new DokterExport, 'data-dokter.xlsx');
    }

    public function dokterPdf()
    {
        $dokters = User::where('role', 'dokter')->with('poli')->get();

        return $this->pdf('Data Dokter', ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'], $dokters->map(
            fn (User $dokter): array => [
                $dokter->nama,
                $dokter->email,
                $dokter->no_ktp ?? '-',
                $dokter->no_hp ?? '-',
                $dokter->alamat ?? '-',
                $dokter->poli->nama_poli ?? '-',
            ],
        )->all(), 'data-dokter.pdf');
    }

    public function pasienExcel()
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')->get();

        return $this->pdf('Data Pasien', ['Nama Pasien', 'No. RM', 'Email', 'No. KTP', 'No. HP', 'Alamat'], $pasiens->map(
            fn (User $pasien): array => [
                $pasien->nama,
                $pasien->no_rm ?? '-',
                $pasien->email,
                $pasien->no_ktp ?? '-',
                $pasien->no_hp ?? '-',
                $pasien->alamat ?? '-',
            ],
        )->all(), 'data-pasien.pdf');
    }

    public function obatExcel()
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function obatPdf()
    {
        $obats = Obat::all();

        return $this->pdf('Data Obat', ['Nama Obat', 'Kemasan', 'Harga', 'Stok'], $obats->map(
            fn (Obat $obat): array => [
                $obat->nama_obat,
                $obat->kemasan ?? '-',
                'Rp '.number_format($obat->harga, 0, ',', '.'),
                (string) $obat->stok,
            ],
        )->all(), 'data-obat.pdf');
    }

    private function pdf(string $title, array $headers, array $rows, string $filename)
    {
        return PDF::loadView('admin.exports.pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
        ])
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }
}
