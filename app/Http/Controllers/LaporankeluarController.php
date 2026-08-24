<?php

namespace App\Http\Controllers;

use App\Exports\BarangKeluarExport;
use App\Models\BarangKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporankeluarController extends Controller
{
    public function barangkeluar(Request $request)
    {
        $query = BarangKeluar::with('stokbarang.barang');

        // FILTER HARIAN
        if ($request->filter == 'harian' && $request->filled('tanggal')) {

            $query->whereDate('created_at', $request->tanggal);

        }

        // FILTER BULANAN
        elseif ($request->filter == 'bulanan'
            && $request->filled('month')
            && $request->filled('year')) {

            $query->whereMonth('created_at', $request->month)
                ->whereYear('created_at', $request->year);
        }

        // AMBIL SEMUA DATA UNTUK TOTAL
        $allData = (clone $query)->get();

        $totalQty = $allData->sum('jumlah_keluar');

        $totalUang = $allData->sum(function ($item) {
            return ($item->stokbarang->harga ?? 0) * $item->jumlah_keluar;
        });

        // PAGINATION
        $barangkeluars = $query->latest()->paginate(10);

        return view('pages.laporan.barangKeluar.barangkeluar', compact(
            'barangkeluars',
            'totalQty',
            'totalUang'
        ));
    }

    public function exportPdf(Request $request)
    {
        \Carbon\Carbon::setLocale('id');

        $query = BarangKeluar::with('stokbarang.barang');

        // FILTER HARIAN
        if ($request->filter == 'harian' && $request->filled('tanggal')) {

            $query->whereDate('created_at', $request->tanggal);

        }

        // FILTER BULANAN
        elseif ($request->filter == 'bulanan'
            && $request->filled('month')
            && $request->filled('year')) {

            $query->whereMonth('created_at', $request->month)
                ->whereYear('created_at', $request->year);
        }

        $barangs = $query->get();

        $pdf = Pdf::loadView('pages.laporan.barangKeluar.pdf', [
            'barangs' => $barangs,
            'request' => $request
        ]);

        return $pdf->download('barangKeluar.pdf');
    }
    
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new BarangKeluarExport(
                $request->filter,
                $request->tanggal,
                $request->month,
                $request->year
            ),
            'Laporan-Barang-Keluar.xlsx'
        );
    }
}
