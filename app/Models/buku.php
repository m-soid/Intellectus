<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'penulis',
        'bahasa',
        'asal',
        'isi',
        'deskripsi',
        'gambar',
    ];

    public function orders()
    {
        return $this->hasMany(order::class, 'buku_id');
    }

    public function komentars()
    {
        return $this->hasMany(order::class, 'buku_id');
    }
}
