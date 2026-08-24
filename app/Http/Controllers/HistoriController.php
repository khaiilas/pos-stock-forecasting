<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\User;

class HistoriController extends Controller
{
   public function index(Request $request)
{
    $query = Transaksi::with('user');

    // FILTER TANGGAL
    if ($request->tanggal) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    // FILTER BULAN
    if ($request->bulan) {
        $query->whereYear('tanggal', substr($request->bulan, 0, 4))
              ->whereMonth('tanggal', substr($request->bulan, 5, 2));
    }

    $transaksis = $query->orderBy('tanggal', 'desc')->get();

    return view('pages.histori.index', compact('transaksis'));
}
}