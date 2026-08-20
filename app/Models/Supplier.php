<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // Pakai $guarded kosong agar SEMUA kolom diizinkan tanpa ribet
    protected $fillable= [
    'nama_suplier',
        'alamat',
        'no_telp',
    
    ];

    // Pastikan nama tabelnya sesuai di database
    protected $table = 'suppliers';
}