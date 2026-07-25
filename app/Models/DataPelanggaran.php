<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPelanggaran extends Model
{
    // 1. Nama tabel di database
    protected $table = 'data_pelanggaran'; 

    // 2. Primary Key sesuai screenshot (Id_Data_Pelanggaran)
    protected $primaryKey = 'Id_Data_Pelanggaran'; 

    // 3. Daftar kolom agar bisa diisi datanya nanti
    protected $fillable = [
        'Jenis_Pelanggaran', 
        'Pelanggaran', 
        'Poin'
    ];

    // 4. Matikan timestamps
    public $timestamps = false;
}