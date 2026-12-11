<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ObatExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Enumerable
    {
        return Obat::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kemasan',
            'Harga',
            'Stok',
        ];
    }

    public function map($obat): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $obat->nama_obat,
            $obat->kemasan ?? '-',
            $obat->harga,
            $obat->stok ?? 0,
        ];
    }
}
