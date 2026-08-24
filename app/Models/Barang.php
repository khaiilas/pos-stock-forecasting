<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'barangs';
    protected $guarded = [];
    protected $dates = ['deleted_at'];

    public function category() {
        return $this->belongsTo(Category::class);
    }
    
    public function barangMasuks() {
        return $this->hasMany(BarangMasuk::class);
    }
}
