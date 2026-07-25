<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelanggaranSiswa extends Model
{
    // 1. Nama tabel sesuai di database
    protected $table = 'pelanggaran_siswa'; 

    // 2. Primary Key sesuai di database
    protected $primaryKey = 'Id_Pelanggaran_Siswa'; 

    // 3. Kolom-kolom yang bisa diisi (Fillable)
    protected $fillable = [
        'Id_Siswa', 
        'Id_Data_Pelanggaran', 
        'Tanggal', 
        'Sanksi', 
        'File',
        'poin_tercatat',
    ];

    // 4. Matikan timestamps jika tidak ada kolom created_at/updated_at
    public $timestamps = false;

    /**
     * Relasi ke tabel DataPelanggaran
     * Ini yang membuat grafik di dashboard bisa menampilkan Nama Pelanggaran, bukan ID.
     */
    public function dataPelanggaran()
    {
        return $this->belongsTo(DataPelanggaran::class, 'Id_Data_Pelanggaran', 'Id_Data_Pelanggaran');
    }

    /**
     * Relasi ke tabel Siswa (Tambahan jika nanti Kakak butuh)
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'Id_Siswa', 'Id_Siswa');
    }
}