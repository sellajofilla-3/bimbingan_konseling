<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Panggil nama model yang benar (data_siswa)
use App\Models\data_siswa; 
use App\Models\TopikKonseling;

class Konseling extends Model
{
    protected $table = 'konseling'; 
    protected $primaryKey = 'Id_Konseling'; 

    protected $fillable = [
        'Id_Siswa', 
        'Tanggal', 
        'Topik_Konseling',
        'Peristiwa', 
        'Penyelesaian',
        'Respon_Guru', 
        'Keterangan', 
        'Status'
    ];

    // Relasi ke Siswa
    public function siswa()
    {
        // Pakai data_siswa::class, bukan Siswa::class
        return $this->belongsTo(data_siswa::class, 'Id_Siswa', 'Id_Siswa');
    }

    // Relasi ke Topik
    public function topik()
    {
        return $this->belongsTo(TopikKonseling::class, 'Topik_Konseling', 'Id_Topik_Konseling');
    }
}