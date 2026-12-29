<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarifas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('tipo_vehiculo_id')
                  ->nullable()
                  ->constrained('tipos_vehiculo')
                  ->nullOnDelete();
            $table->decimal('valor_hora', 10, 2);
            $table->integer('minutos_tolerancia')->default(10);
            $table->integer('fraccion_minima_horas')->default(1);
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            $table->integer('prioridad')->default(0);
            $table->boolean('activa')->default(true);
            $table->timestamps();
            $table->index(['activa', 'tipo_vehiculo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarifas');
    }
};