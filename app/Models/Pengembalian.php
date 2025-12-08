<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $fillable = [
        'peminjaman_id',
        'tanggal_kembali',
        'status',
        'foto_bukti',
        'kondisi_barang',
        'kode_pengembalian',
        'denda',
        'denda_kondisi',
        'keterangan',
        'surat_bukti'
    ];



    protected static function booted()
    {
        static::creating(function ($pengembalian) {
            $latestId = Pengembalian::max('id') + 1;
            $pengembalian->kode_pengembalian = 'PGM-' . str_pad($latestId, 3, '0', STR_PAD_LEFT);
        });
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
