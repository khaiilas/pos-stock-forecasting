<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Category;
use App\Models\StockBarang;
use Illuminate\Http\Request;

class StockBarangController extends Controller
{
    public function index(Request $request)
{
    // Membuat query untuk stok barang
    $query = StockBarang::with('category');

    // Jika ada pencarian
    if ($request->has('search') && $request->search != '') {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('code', 'like', '%' . $request->search . '%');
        });
    }

    // Jika ada filter status
    if ($request->has('status') && $request->status != '') {
        if ($request->status == 'aman') {
            $query->where('stock', '>', 10);
        } elseif ($request->status == 'menipis') {
            $query->whereBetween('stock', [1, 10]);
        } elseif ($request->status == 'habis') {
            $query->where('stock', '=', 0);
        }
    }

    // Jika ada filter kategori
    if ($request->has('kategori') && $request->kategori != '') {
        $kategori = $request->kategori;

        $query->whereHas('category', function ($q) use ($kategori) {
            $q->where('name', $kategori);
        });
    }

    // Hasil akhir dengan pagination
    $stokbarangs = $query->orderBy('created_at', 'asc')->paginate(10);

    // Mengirimkan data stokbarangs ke view
    return view('pages.stokbarang.index', compact('stokbarangs'));
}


    public function create()
    {
        $barangs = Barang::all();
        $categories = Category::all();

        return view('pages.stokbarang.create', [
            'categories' => $categories,
            'barangs' => $barangs,
        ]);
    }

    public function edit($id)
    {
        $categories = Category::all();
        $stokbarang = StockBarang::findOrFail($id);
        
        return view('pages.stokbarang.edit', [
            'categories' => $categories,
            'stokbarang' => $stokbarang,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string',
            'jumlah' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'barang_id' => 'required|exists:barangs,id',
            'harga' => 'required|numeric|min:0'
        ]);

        $stok = StockBarang::where('code', $request->code)->first();

        if ($stok) {
            // Tambah stok lama dengan stok baru
            $stok->stock += $request->jumlah;
            $stok->save();

            // Sinkron ke tabel barangs
            $barang = Barang::findOrFail($stok->barang_id);
            $barang->stock += $request->jumlah;
            $barang->save();
        } else {
            // Buat data stok baru
            $stok = StockBarang::create([
                'name' => $request->name,
                'code' => $request->code,
                'stock' => $request->jumlah,
                'category_id' => $request->category_id,
                'barang_id' => $request->barang_id,
                'harga' => $request->harga,
            ]);

            // Sinkron ke tabel barangs
            $barang = Barang::findOrFail($stok->barang_id);
            $barang->stock += $request->jumlah;
            $barang->save();
        }

        // Catat ke tabel barang_masuks sebagai histori
        BarangMasuk::create([
            'barang_id' => $stok->barang_id,
            'jumlah' => $request->jumlah,
        ]);

        return redirect()->back()->with('success', 'Stok barang berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'code' => 'required',
            'stock' => 'required|numeric',
            'category_id' => 'required',
            'harga' => 'required|numeric|min:0'
        ],[
            "name.required" => "Nama Barang harus diisi.",
            "code.required" => "Kode harus diisi.",
            "stock.required" => "Stok harus diisi.",
            "category_id.required" => "Kategori harus diisi.",
            "harga" => "Harga barang harus diisi."
        ]);
        
        // Ambil data stok barang sebelum diupdate
        $stokBarang = StockBarang::findOrFail($id);
        $oldStock = $stokBarang->stock;
        
        // Update stok barang
        StockBarang::where('id', $id)->update($validated);
        
        // Hitung selisih stok
        $stockDifference = $validated['stock'] - $oldStock;
        
        // Jika ada penambahan stok, catat sebagai barang masuk
        if ($stockDifference > 0) {
            BarangMasuk::create([
                'barang_id' => $stokBarang->barang_id,
                'jumlah' => $stockDifference
            ]);
            
            // Update stok di tabel barangs
            $barang = Barang::find($stokBarang->barang_id);
            $barang->stock += $stockDifference;
            $barang->save();
        }
    
        return redirect('/stokbarang')->with('success', 'Berhasil mengubah data.');
    }

    public function destroy($id)
    {
        $stok = StockBarang::findOrFail($id);
        $stok->delete();

        return redirect()->route('stokbarang.index')->with('success', 'Data stok berhasil dihapus.');
    }
}
