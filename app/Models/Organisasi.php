<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'nama_organisasi',
        'logo',
        'deskripsi',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_organisasi');
    }

    public function barang()
    {
        return $this->hasMany(DataBarang::class);
    }
}
