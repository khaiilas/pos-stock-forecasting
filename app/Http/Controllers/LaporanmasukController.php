<?php

namespace App\Http\Controllers;

use App\Exports\BarangMasukExport;
use App\Models\Barang;
use App\Models\BarangKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanmasukController extends Controller
{
    public function barangmasuk(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('created_at', $request->month)
                ->whereYear('created_at', $request->year);
        }

        $barangs = $query->paginate(10); // gunakan query yang sudah difilter

        return view('pages.laporan.barangMasuk.barangmasuk', compact('barangs'));
    }

    public function exportPdf(Request $request) 
    {
        \Carbon\Carbon::setLocale('id');

        if (!$request->month || !$request->year) {
            return redirect('/barangMasuk')->with('error', 'Bulan dan Tahun harus diisi untuk export PDF.');
        }

        $month = $request->month;
        $year = $request->year;

        // Ambil data berdasarkan bulan dan tahun
        $barangs = Barang::whereMonth('created_at', $request->month)
                 ->whereYear('created_at', $request->year)
                 ->get();


        $pdf = Pdf::loadView('pages.laporan.barangMasuk.pdf', compact('barangs', 'request'));
        return $pdf->download('Laporan Barang Masuk '.now()->translatedFormat('F-Y').'.pdf');
    }
    
    public function exportExcel(Request $request)
    {
        \Carbon\Carbon::setLocale('id');

        $month = $request->month;
        $year = $request->year;
        
        $fileName = 'Laporan Barang Masuk ' . now()->translatedFormat('F-Y') . '.xlsx';
    
        return Excel::download(new BarangMasukExport($month, $year), $fileName);
    }    

    // public function barangkeluar(Request $request)
    // {
    //     if ($request->month && $request->year) {
    //         $stokbarangs = BarangKeluar::with(['stokbarang.barang.category'])
    //             ->whereYear('created_at', $request->year)
    //             ->whereMonth('created_at', $request->month)
    //             ->latest()
    //             ->paginate(10);
                
    //         return view('pages.laporan.barangKeluar.barangkeluar', compact('stokbarangs'));
    //     }
    
    // return view('pages.laporan.barangKeluar.barangkeluar', ['stokbarangs' => collect()]);
    // }   
}
