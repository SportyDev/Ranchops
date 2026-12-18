<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animales', function (Blueprint $table) {
            $table->id();
            $table->string('arete')->unique();
            $table->string('foto')->nullable();
            $table->string('nombre')->nullable();
            $table->string('raza');
            $table->string('sexo')->default('hembra');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('estado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animales');
    }
};
