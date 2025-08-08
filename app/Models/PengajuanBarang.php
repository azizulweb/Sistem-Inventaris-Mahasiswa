<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanBarang extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_barang';

    protected $primaryKey = 'id_pengajuan';

    protected $fillable = [
        'user_id', // Gantilah id_organisasi menjadi user_id
        'nama_barang',
        'organisasi',
        'gambar',
        'spesifikasi',
        'quantity',
        'satuan',
        'harga_satuan',
        'harga_total',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organisasi()
    {
        return $this->belongsTo(Organisasi::class);
    }
}
