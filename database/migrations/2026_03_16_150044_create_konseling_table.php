<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('konseling', function (Blueprint $table) {
            $table->id('Id_Konseling'); 
            $table->unsignedBigInteger('Id_Siswa');
            $table->date('Tanggal');
            $table->string('Topik_Konseling');
            $table->text('Peristiwa');
            $table->text('Penyelesaian')->nullable();
            $table->text('Keterangan')->nullable();
            $table->string('Status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('konseling');
    }
};