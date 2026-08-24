<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use function Symfony\Component\Clock\now;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluars';

    protected $fillable = [
        'stokbarang_id',
        'kode_barang',
        'barang_id',
        'tanggal',
        'jumlah_keluar'
    ];

    public function stokbarang()
    {
        return $this->belongsTo(StockBarang::class, 'stokbarang_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    protected $casts = [
        'tanggal' => 'date',
    ];
}