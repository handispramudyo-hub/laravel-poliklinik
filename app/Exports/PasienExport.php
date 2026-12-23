<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PasienExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'pasien')
            ->get()
            ->map(fn (User $pasien): array => [
                'nama' => $pasien->nama,
                'no_rm' => $pasien->no_rm,
                'email' => $pasien->email,
                'no_ktp' => $pasien->no_ktp,
                'no_hp' => $pasien->no_hp,
                'alamat' => $pasien->alamat,
            ]);
    }

    public function headings(): array
    {
        return ['Nama Pasien', 'No. RM', 'Email', 'No. KTP', 'No. HP', 'Alamat'];
    }
}
