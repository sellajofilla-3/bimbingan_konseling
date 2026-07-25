<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapSimpan extends Model
{
    use HasFactory;

    // 1. 'rekap_simpan'
    protected $table = 'rekap_simpan';

    // 2. Kasih tahu Laravel kalau Primary Key-nya bukan 'id', tapi 'Id_Rekap_Simpan'
    protected $primaryKey = 'Id_Rekap_Simpan';

    // 3. Daftarkan kolom yang boleh diisi (Fillable)
    protected $fillable = [
        'Id_Wali_Kelas',
        'Nama_File',
        'File_Path',
        'Jenis_Rekap'
    ];

   
    public $timestamps = false; 
}