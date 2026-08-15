<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsTemplateExport implements FromArray, WithHeadings
{
    /**
     * Baris Header / Judul Kolom di Excel
     */
    public function headings(): array
    {
        return [
            'nama',
            'kelas',
            'nisn',
            'jenis_kelamin',
            'tanggal_lahir',
            'alamat',
        ];
    }

    /**
     * Contoh Baris Data (Sebagai Panduan Pengisian)
     */
    public function array(): array
    {
        return [
            [
                'Ahmad Fauzi',
                'Kelas 1',
                '0012345678',
                'L',
                '2018-05-12',
                'Jl. Pemuda No. 12',
            ],
            [
                'Siti Nurhaliza',
                'Kelas 1',
                '0087654321',
                'P',
                '2018-08-20',
                'Jl. Mawar No. 5',
            ],
        ];
    }
}
