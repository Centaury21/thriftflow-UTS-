<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_produk',
        'merek',
        'ukuran',
        'harga',
        'deskripsi',
        'foto',
        'status'
    ];

     public function pesanan()
     {
         return $this->hasMany(Booking::class);
     }

}
