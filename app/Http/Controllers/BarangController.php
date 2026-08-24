<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Category;
use App\Models\StockBarang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BarangController extends Controller
{
    
    public function index(Request $request)
    {
        $barangs = Barang::with('category')
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->paginate(10);

        return view('pages.barang.index', [
            'barangs' => $barangs,
        ]);
    }

    public function create()
    {
        $categories = Category::all();

        return view('pages.barang.create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'code' => 'required',
            'stock' => 'required|numeric',
            'category_id' => 'required',
        ], [
            "name.required" => "Nama Barang harus diisi.",
            "code.required" => "Kode harus diisi.",
            "stock.required" => "Stok harus diisi.",
            "category_id.required" => "Kategori harus diisi.",
        ]);

        // Simpan barang baru
        $barang = Barang::create($validated);

        // Cek stokbarangs berdasarkan CODE
        $stokBarang = StockBarang::where('code', $validated['code'])->first();

        if ($stokBarang) {
            // Jika kode sudah ada di stokbarangs, tambahkan stok
            $stokBarang->stock += $validated['stock'];

            // Update barang_id ke yang baru, jika ingin sinkron
            $stokBarang->barang_id = $barang->id;

            $stokBarang->save();
        } else {
            // Jika belum ada, buat data stok baru
            StockBarang::create([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'stock' => $validated['stock'],
                'category_id' => $validated['category_id'],
                'barang_id' => $barang->id
            ]);
        }
        return redirect('/barang')->with('success', 'Berhasil menambahkan Barang');
    }

    public function edit($id)
    {
        $categories = Category::all();
        $barang = Barang::findOrFail($id);
        
        return view('pages.barang.edit', [
            'categories' => $categories,
            'barang' => $barang,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'code' => 'required',
            'stock' => 'required|numeric',
            'category_id' => 'required',
        ],[
            "name.required" => "Nama Barang harus diisi.",
            "code.required" => "Code harus diisi.",
            "stock.required" => "Stock harus diisi.",
            "category_id.required" => "Kategori harus diisi.",
        ]);
        
        // Ambil data barang sebelum diupdate
        $barang = Barang::findOrFail($id);
        $oldStock = $barang->stock;
        
        // Update barang
        Barang::where('id', $id)->update($validated);
        
        // Hitung selisih stok
        $stockDifference = $validated['stock'] - $oldStock;
        
        // Update stok di stokbarangs jika ada perubahan stok
        if ($stockDifference != 0) {
            $stokBarang = StockBarang::where('barang_id', $id)->first();
            
            if ($stokBarang) {
                $stokBarang->stock += $stockDifference;
                $stokBarang->name = $validated['name'];
                $stokBarang->code = $validated['code'];
                $stokBarang->category_id = $validated['category_id'];
                $stokBarang->save();
            } else {
                // Jika belum ada, buat data baru di stokbarangs
                StockBarang::create([
                    'name' => $validated['name'],
                    'code' => $validated['code'],
                    'stock' => $validated['stock'],
                    'category_id' => $validated['category_id'],
                    'barang_id' => $id
                ]);
            }
        }

        return redirect('/barang')->with('success', 'Berhasil mengubah data');
    }

    public function destroy($id)
    {
        // Cari data barang yang akan dihapus
        $barang = Barang::findOrFail($id);
        
        // Cari StockBarang terkait berdasarkan barang_id
        $stokBarang = StockBarang::where('barang_id', $id)->first();
        
        if ($stokBarang) {
            // Kurangi stok yang sudah terlanjur ditambahkan
            $stokBarang->stock -= $barang->stock;
            
            // Pastikan stok tidak menjadi negatif
            if ($stokBarang->stock < 0) {
                $stokBarang->stock = 0;
            }
            
            // Simpan perubahan stok
            $stokBarang->save();
            
            // Set stok barang menjadi 0 daripada menghapusnya
            $barang->stock = 0;
            $barang->save();
            
            return redirect()->back()->with('success', 'Barang masuk berhasil dibatalkan dan stok dikembalikan.');
        }
        
        // Jika tidak ada stokBarang terkait, baru hapus barangnya
        $barang->delete();
        
        return redirect()->back()->with('success', 'Barang masuk berhasil dihapus.');
    }

}
