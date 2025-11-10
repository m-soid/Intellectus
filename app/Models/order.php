<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;
use App\Models\buku;

class order extends Model
{
    protected $fillable = [
        'user_id',
        'buku_id',
        'nama_pemesan',
        'jumlah',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function buku(){
        return $this->belongsTo(buku::class, 'buku_id');
    }
}
