<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ankle_angles_auto', function (Blueprint $table) {
            $table->id();

            // foreign key relationship
            $table->unsignedBigInteger('responden_id');
            $table->unsignedBigInteger('dosen_id');

            // kolom data sensor (mengikuti struktur aplikasi desktop)
            $table->dateTime('timestamp');
            $table->float('angle');       

            $table->float('heel_x');      
            $table->float('heel_y');      

            $table->float('ankle_x');     
            $table->float('ankle_y');     

            $table->float('toe_x');       
            $table->float('toe_y');       

            $table->timestamps(); // created_at & updated_at

            // foreign keys
            $table->foreign('responden_id')->references('id')->on('responden')->onDelete('cascade');
            $table->foreign('dosen_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ankle_angles_auto');
    }
};
