<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class GuruBK extends Authenticatable
{
    use Notifiable;

    protected $table = 'guru_bk'; 

    
    protected $primaryKey = 'Id_Guru_BK'; 

    protected $fillable = [
        'Username', 
        'Password', 
        'Nama_Guru', 
        'Foto_Profil' 
    ];

    public $timestamps = false;
}