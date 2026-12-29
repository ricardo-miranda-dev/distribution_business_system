<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cubiculos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('zona', 50)->nullable();
            $table->foreignId('tipo_vehiculo_id')
                  ->nullable()
                  ->constrained('tipos_vehiculo')
                  ->nullOnDelete();
            $table->enum('estado', ['libre', 'ocupado', 'mantenimiento'])->default('libre');
            $table->timestamps();
            $table->index(['estado', 'tipo_vehiculo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cubiculos');
    }
};