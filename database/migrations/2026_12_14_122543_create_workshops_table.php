<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('workshops', function (Blueprint $table) {
        $table->id('id_workshop');
        $table->longText('gambar');
        $table->string('tema');
        $table->string('pembicara');
        $table->string('lokasi');
        $table->date('tanggal');
        $table->string('penyelenggara');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
