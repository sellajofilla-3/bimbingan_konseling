<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKonseling extends Model
{
    // 1. Nama tabel sesuai database
    protected $table = 'data_konseling'; 

    // 2. Primary Key sesuai screenshot kakak
    protected $primaryKey = 'Id_Data_Konseling'; 

    // 3. Kolom-kolom yang bisa diisi
    protected $fillable = [
        'Id_Siswa', 
        'Id_Topik_Konseling', 
        'Tanggal', 
        'Peristiwa', 
        'Penyelesaian',
        'Keterangan',
         'File_Pdf'
    ];

    // 4. Matikan timestamps
    public $timestamps = false;
}