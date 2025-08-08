<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function organisasis()
    {
        return $this->hasMany(Organisasi::class);
    }
}
