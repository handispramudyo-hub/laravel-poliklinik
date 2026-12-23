<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DokterExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'dokter')
            ->with('poli')
            ->get()
            ->map(fn (User $dokter): array => [
                'nama' => $dokter->nama,
                'email' => $dokter->email,
                'no_ktp' => $dokter->no_ktp,
                'no_hp' => $dokter->no_hp,
                'alamat' => $dokter->alamat,
                'poli' => $dokter->poli->nama_poli ?? '-',
            ]);
    }

    public function headings(): array
    {
        return ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'];
    }
}
