<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_barras', 50)->unique();
            $table->string('placa', 20)->index();

            $table->foreignId('tipo_vehiculo_id')
                  ->constrained('tipos_vehiculo')
                  ->restrictOnDelete();

            $table->foreignId('cubiculo_id')
                  ->nullable()
                  ->constrained('cubiculos')
                  ->nullOnDelete();

            $table->foreignId('tarifa_id')
                  ->nullable()
                  ->constrained('tarifas')
                  ->nullOnDelete();

            $table->dateTime('fecha_hora_ingreso');
            $table->dateTime('fecha_hora_salida')->nullable();
            $table->integer('minutos_totales')->nullable();
            $table->integer('horas_cobradas')->nullable();
            $table->decimal('tarifa_aplicada', 10, 2);
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('recargo', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->nullable();

            $table->enum('metodo_pago', [
                'efectivo',
                'transferencia',
                'tarjeta_credito',
                'tarjeta_debito',
            ])->nullable();

            $table->enum('estado', ['abierto', 'cerrado', 'anulado'])->default('abierto');
            $table->text('motivo_anulacion')->nullable();

            $table->foreignId('user_ingreso_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('user_salida_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('user_anulacion_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->index(['estado', 'fecha_hora_ingreso']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};