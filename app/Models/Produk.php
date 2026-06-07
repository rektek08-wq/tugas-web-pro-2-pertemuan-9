<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\kategori;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'id_kategori',
        'qty',
        'harga_beli',
        'harga_jual'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}