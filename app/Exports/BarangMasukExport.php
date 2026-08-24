<?php

namespace App\Exports;

use App\Models\Barang;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangMasukExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $month;
    protected $year;

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function view(): View
    {
        $barangs = Barang::whereYear('created_at', $this->year)
            ->whereMonth('created_at', $this->month)
            ->get();

        return view('pages.laporan.barangMasuk.excel', [
            'barangs' => $barangs,
            'month' => $this->month,
            'year' => $this->year
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Menghitung jumlah baris data
        $dataCount = Barang::whereYear('created_at', $this->year)
            ->whereMonth('created_at', $this->month)
            ->count();
        $lastRow = 6 + $dataCount;

        return [
            // JUDUL
            1 => ['font' => ['bold' => true, 'size' => 14],'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],

            // SUB JUDUL
            2 => ['font' => ['bold' => true],'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],

            // HEADER KOLOM
            3 => ['font' => ['bold' => true],],

            // BORDER SEMUA DATA
            "A6:F$lastRow" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }
}