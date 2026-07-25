<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    // 1. Nama tabel sesuai database
    protected $table = 'notifikasi'; 

    // 2. Primary Key (Id_Notifikasi)
    protected $primaryKey = 'Id_Notifikasi'; 

    
    protected $fillable = [
        'Id_Siswa',
        'Nama_Surat',
        'Tanggal',
        'File_Pdf',
        'Is_Read',
        'Id_Konseling'
    ];

    // 4. Matikan timestamps
    public $timestamps = false;
}