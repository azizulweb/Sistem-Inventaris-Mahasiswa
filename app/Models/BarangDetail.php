<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

    class BarangDetail extends Model
    {
        use HasFactory;

        protected $fillable = [
            'barang_id', 
            'kondisi', 
            'status',
        ];

        public function barang()
        {
            return $this->belongsTo(DataBarang::class, 'barang_id');
        }
    }
