<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responden', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dosen_id'); // FK to users
            $table->string('nama');
            $table->float('berat_badan');
            $table->float('tinggi_badan');
            $table->string('alamat');
            $table->string('no_rekam_medik');
            $table->timestamps();

            $table->foreign('dosen_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responden');
    }
};
