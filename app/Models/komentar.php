<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class komentar extends Model
{
    protected $fillable = [
        'user_id',
        'buku_id',
        'nama',
        'komentar',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function buku(){
        return $this->belongsTo(buku::class, 'buku_id');
    }
}
