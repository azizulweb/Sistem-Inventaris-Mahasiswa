<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataBarang extends Model
{
    use HasFactory;

    protected $table = 'data_barangs';

    protected $fillable = [
        'kode_barang', 
        'nama_barang',
        'gambar',
        'spesifikasi',      // <- tambahkan ini
        'quantity',
        'satuan',
        'harga_satuan',
        'harga_total',      // <- tambahkan ini
        'organisasi_id',
    ];


    public function barangdetails()
    {
        return $this->hasMany(BarangDetail::class, 'barang_id');
    }

    public function getQuantityAttribute()
    {
        return $this->barangDetails()->count();
    }

    public function organisasi()
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }
    
    public function getHargaTotalAttribute()
    {
        return $this->harga_satuan * $this->quantity;
    }
}
