<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Nama Class HARUS sama dengan nama file: wali_kelas
class wali_kelas extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'wali_kelas'; 
    protected $primaryKey = 'Id_Wali_Kelas'; 

    protected $fillable = [
        'Nama_Lengkap', 
        'Mengampu_Kelas', 
        'Username', 
        'Password',
        'Foto_Profil'
    ];

    public $timestamps = false; 

    public function getAuthPassword()
    {
        return $this->Password;
    }
}