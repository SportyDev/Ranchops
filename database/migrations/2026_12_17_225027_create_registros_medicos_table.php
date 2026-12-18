<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_medicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->nullable()->constrained('animales')->cascadeOnDelete();
            $table->string('lote_nombre')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('fecha');
            $table->enum('categoria', ['enfermedad', 'vacuna', 'revision']);
            $table->string('diagnostico_tratamiento');
            $table->enum('estado', ['activo', 'programado', 'completado']);
            $table->string('veterinario')->nullable();
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_medicos');
    }
};
