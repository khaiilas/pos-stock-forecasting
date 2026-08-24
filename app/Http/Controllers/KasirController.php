<?php

namespace App\Http\Controllers;

use App\Models\StockBarang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class KasirController extends Controller
{
    // HALAMAN KASIR
    public function index(Request $request)
    {
        $stokbarangs = StockBarang::with('barang')
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhereHas('barang', function ($q) use ($request) {
                        $q->where('code', 'like', '%' . $request->search . '%');
                    });
            })
            ->paginate(10);

        return view('pages.kasir.index', compact('stokbarangs'));
    }

    // PROSES TRANSAKSI
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.stokbarang_id' => 'required|exists:stokbarangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        $transaksi = DB::transaction(function () use ($request) {

            $no_transaksi = 'TRX-' . now()->format('Ymd') . '-' .
                str_pad(Transaksi::whereDate('tanggal', today())->count() + 1, 3, '0', STR_PAD_LEFT);

            $metode = $request->input('metode', 'cash');
            $bayar = (int) ($request->bayar ?? 0);

            $transaksi = Transaksi::create([
                'no_transaksi' => $no_transaksi,
                'tanggal' => now(),
                'total' => 0,
                'user_id' => Auth::id(),
                'metode' => $metode,
                'bayar' => $bayar,
                'kembalian' => 0,
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                $stokbarang = StockBarang::findOrFail($item['stokbarang_id']);

                if ($stokbarang->stock < $item['jumlah']) {
                    throw new \Exception('Stok tidak cukup');
                }

                $harga = $item['harga'] ?? $stokbarang->harga;
                $subtotal = $item['jumlah'] * $harga;

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $stokbarang->barang_id,
                    'stokbarang_id' => $stokbarang->id,
                    'jumlah' => $item['jumlah'],
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                // kurangi stok
                $stokbarang->decrement('stock', $item['jumlah']);

                // simpan histori barang keluar
                BarangKeluar::create([
                    'stokbarang_id' => $stokbarang->id,
                    'kode_barang' => $stokbarang->barang->code,
                    'barang_id' => $stokbarang->barang_id,
                    'tanggal' => now(),
                    'jumlah_keluar' => $item['jumlah'],
                ]);

                $total += $subtotal;
            }

            $kembalian = 0;

            if ($metode == 'cash') {
                if ($bayar < $total) {
                    throw new \Exception('Uang tidak cukup');
                }

                $kembalian = $bayar - $total;
            }

            $transaksi->update([
                'total' => $total,
                'metode' => $metode,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
            ]);

            return $transaksi;
        });

        return redirect()->route('kasir.struk', $transaksi->id);
    }
    
    // HALAMAN STRUK
    public function struk($id)
    {
        $transaksi = Transaksi::with('detailTransaksis.barang')
            ->findOrFail($id);

        return view('pages.kasir.struk', compact('transaksi'));
    }
}