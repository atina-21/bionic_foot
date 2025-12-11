<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring', function (Blueprint $table) {
            $table->id();

            // foreign key
            $table->unsignedBigInteger('responden_id');
            $table->unsignedBigInteger('dosen_id');

            // sensor data baru
            $table->float('angle',);
            $table->float('voltage',);
            $table->float('weights',);
            $table->float('temperature',);

            $table->dateTime('timestamp', 3)->nullable();

            $table->timestamps();

            $table->foreign('responden_id')->references('id')->on('responden')->onDelete('cascade');
            $table->foreign('dosen_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring');
    }
};
