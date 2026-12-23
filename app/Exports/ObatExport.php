<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ObatExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function collection()
    {
        return Obat::all()->map(fn (Obat $obat): array => [
            'nama_obat' => $obat->nama_obat,
            'kemasan' => $obat->kemasan,
            'harga' => $obat->harga,
            'stok' => $obat->stok,
        ]);
    }

    public function headings(): array
    {
        return ['Nama Obat', 'Kemasan', 'Harga', 'Stok'];
    }
}
