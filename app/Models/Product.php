<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products'; 
 
    // kolom yang boleh diisi secara massal 
    protected $fillable = [ 
        'user_id', 
        'nama', 
        'harga', 
        'stok', 
        'tersedia', 
        'file_foto', 
        'deskripsi' 
    ]; 
 
    // kolom yang nilainya diformat 
    protected $casts = ['tersedia' => 'boolean'];
}
