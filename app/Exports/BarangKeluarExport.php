<?php

namespace App\Exports;

use App\Models\BarangKeluar;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangKeluarExport implements FromView, ShouldAutoSize, WithStyles
{
    protected ?string $filter;
    protected ?string $tanggal;
    protected ?string $month;
    protected ?string $year;

    public function __construct($filter, $tanggal, $month, $year)
    {
        $this->filter = $filter;
        $this->tanggal = $tanggal;
        $this->month = $month;
        $this->year = $year;
    }

    public function view(): View
    {
        $query = BarangKeluar::with('stokbarang.barang');

        if ($this->filter == 'harian' && $this->tanggal) {

            $query->whereDate('created_at', $this->tanggal);

        } elseif ($this->filter == 'bulanan') {

            $query->whereMonth('created_at', $this->month)
                ->whereYear('created_at', $this->year);
        }

        $barangs = $query->get();

        return view('pages.laporan.barangKeluar.excel', [
            'barangs' => $barangs,
            'filter' => $this->filter,
            'tanggal' => $this->tanggal,
            'month' => $this->month,
            'year' => $this->year
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $query = BarangKeluar::query();

        if ($this->filter == 'harian' && $this->tanggal) {
            $query->whereDate('created_at', $this->tanggal);

        } elseif ($this->filter == 'bulanan') {
            $query->whereMonth('created_at', $this->month)
                ->whereYear('created_at', $this->year);
        }

        $dataCount = $query->count();
        $lastRow = 4 + $dataCount;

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
            "A4:G$lastRow" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }

}