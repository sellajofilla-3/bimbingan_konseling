<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class data_siswa extends Authenticatable
{
    use Notifiable;

    protected $table = 'data_siswa'; 
    protected $primaryKey = 'Id_Siswa'; 

    protected $fillable = [
        'Nama_Siswa', 'NISN', 'Kelas', 'Jenis_Kelamin', 
        'Tanggal_Lahir', 'Alamat', 'Foto_Profil', 'Password'
    ];

    public $timestamps = false;

    public function getAuthPassword()
    {
        return $this->Password;
        
    }
    public function notifikasi()
    {
        // Id_Siswa adalah foreign key di tabel notifikasi
        // Id_Siswa (kedua) adalah primary key di tabel data_siswa
        return $this->hasMany(Notifikasi::class, 'Id_Siswa', 'Id_Siswa');
    }
}