<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockBarang extends Model
{
    use HasFactory;
    
    protected $table = 'stokbarangs';

    protected $guarded = [];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id'); 
    }

    public function barangkeluar()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function kurangiStok($jumlah)
    {
        $this->decrement('stock', $jumlah);
    }
}
