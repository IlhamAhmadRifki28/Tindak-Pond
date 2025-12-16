<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Katagori extends Model
{
    use HasFactory;
    protected $table = 'katagori';
    protected $fillable = ['nama_katagori'];

    public function produk()
    {
        return $this->hasMany(Produk::class, 'katagori_id');
    }
}
