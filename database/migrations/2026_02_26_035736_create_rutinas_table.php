<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutinas', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('instructor_id')->constrained('instructores')->onDelete('cascade');
            
            $table->string('nombre_rutina');
            $table->integer('dias_semana');
            $table->string('objetivo');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutinas');
    }
};