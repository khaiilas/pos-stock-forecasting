<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use App\Models\StockBarang;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'harian');

        $stokbarangCount = StockBarang::count();
        $categoryCount = Category::count();
        $stokbarangs = StockBarang::all();

        if ($filter == 'bulanan') {
            $penjualan = DB::table('barang_keluars')
                ->join('stokbarangs', 'barang_keluars.barang_id', '=', 'stokbarangs.barang_id')
                ->select(
                    DB::raw('MONTH(tanggal) as bulan'),
                    DB::raw('SUM(jumlah_keluar) as total'), // sesuaikan nama kolom kamu
                    DB::raw('SUM(barang_keluars.jumlah_keluar * stokbarangs.harga) as total_pendapatan')
                )
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get();

            $labels = $penjualan->pluck('bulan')->map(function($b){
                return \Carbon\Carbon::create()->month($b)->format('M');
            });

        } else {
            $penjualan = DB::table('barang_keluars')
                ->join('stokbarangs', 'barang_keluars.barang_id', '=', 'stokbarangs.barang_id')
                ->select(
                    DB::raw('DATE(tanggal) as tgl'),
                    DB::raw('SUM(jumlah_keluar) as total'),
                    DB::raw('SUM(barang_keluars.jumlah_keluar * stokbarangs.harga) as total_pendapatan')
                )
                ->where('tanggal', '>=', now()->subDays(30))
                ->groupBy('tgl')
                ->orderBy('tgl')
                ->get();

            $labels = $penjualan->pluck('tgl')->map(function($tgl){
                return \Carbon\Carbon::parse($tgl)->format('d M');
            });
        }

        $dataQty = $penjualan->pluck('total')->toArray();
        $dataPendapatan = $penjualan->pluck('total_pendapatan')->toArray();

        return view('pages.dashboard', compact(
            'stokbarangCount',
            'categoryCount',
            'stokbarangs',
            'labels',
            'dataQty',
            'dataPendapatan'
        ));
    }
}
