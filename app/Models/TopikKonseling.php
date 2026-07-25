<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopikKonseling extends Model
{
    protected $table = 'topik_konseling'; 
    protected $primaryKey = 'Id_Topik_Konseling'; 

    protected $fillable = [
        'Nama_Topik'
    ];

    public $timestamps = false;
}