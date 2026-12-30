<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // Ini adalah Eloquent ORM yang mengizinkan kolom-kolom ini diisi data dari form
    protected $fillable = [
        'isi_laporan',
        'foto',
        'kategori_ai',
        'urgensi_ai',
        'status',
    ];
}
