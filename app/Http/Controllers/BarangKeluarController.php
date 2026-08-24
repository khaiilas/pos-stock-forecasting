<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\StockBarang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BarangKeluarController extends Controller
{
    
    public function index()
    {
        $data = BarangKeluar::with('stokbarang.barang')
            ->whereDate('created_at', Carbon::today())
            ->get();

        $barangkeluars = $data->groupBy(function ($item) {
            return $item->stokbarang->barang->id;
        })->map(function ($items) {

            $first = $items->first();

            return (object)[
                'tanggal' => $first->created_at,
                'nama_barang' => $first->stokbarang->barang->name ?? '-',
                'kode' => $first->stokbarang->barang->code ?? '-',
                'harga' => $first->stokbarang->harga ?? 0,

                'jumlah_keluar' => $items->sum('jumlah_keluar'),

                'total' => $items->sum(function ($i) {
                    return ($i->stokbarang->harga ?? 0) * $i->jumlah_keluar;
                }),
            ];
        });

        return view('pages.barangkeluar.index', compact('barangkeluars'));
    }

    public function create()
    {
        $stokbarangs = StockBarang::with('barang')->get();  // Mengambil data stock barang dengan relasi barang
        return view('pages.barangkeluar.create', compact('stokbarangs'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'stokbarang_id' => 'required|exists:stokbarangs,id',
            'jumlah' => 'required|numeric|min:1',
        ], [
            'stokbarang_id.required' => 'Silahkan pilih barang terlebih dahulu.',
            'stokbarang_id.exists' => 'Barang yang dipilih tidak valid.',
            'jumlah.required' => 'Jumlah barang harus diis.',
        ]);

        $stock = StockBarang::with('barang')->findOrFail($request->stokbarang_id);

        // Cek stok mencukupi
        if ($stock->stock < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        // Kurangi stok
        $stock->stock -= $request->jumlah;
        $stock->save();

        // Simpan barang keluar dengan kode barang dari relasi
        BarangKeluar::create([
            'stokbarang_id' => $stock->id,
            'kode_barang' => $stock->barang->code,
            'jumlah_keluar' => $request->jumlah,
        ]);

        return redirect()->route('barangkeluar.index')->with('success', 'Barang keluar berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        // Cari data barang keluar berdasarkan ID
        $barangKeluar = BarangKeluar::findOrFail($id);
        
        // Ambil data stok barang terkait
        $stokBarang = StockBarang::findOrFail($barangKeluar->stokbarang_id);
        
        // Kembalikan jumlah stok yang keluar ke stok barang
        $stokBarang->increment('stock', $barangKeluar->jumlah_keluar);
        
        // Hapus data barang keluar
        $barangKeluar->delete();
    
        return redirect('/barangkeluar')->with('success', 'Berhasil menghapus data dan mengembalikan stok.');
    }
}