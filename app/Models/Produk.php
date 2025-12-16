<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk'; 
    protected $fillable = [
        'nama_produk',
        'kode_produk',
        'katagori_id',
        'harga_jual',
        'gambar',
    ];

    public function katagori()
    {
        return $this->belongsTo(Katagori::class, 'katagori_id');
    }

}
