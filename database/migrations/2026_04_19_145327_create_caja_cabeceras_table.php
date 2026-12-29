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
        Schema::create('caja_cabeceras', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id');
            $table->foreignId('sucursal_id');

            $table->timestamp('fecha_apertura')->useCurrent();
            $table->timestamp('fecha_cierre')->nullable();

            $table->foreignId('usuario_apertura')->nullable();
            $table->foreignId('usuario_cierre')->nullable();

            $table->tinyInteger('estado')->default(1); // 1 abierta, 2 cerrada

            // SNAPSHOT AL CIERRE
            $table->decimal('total_efectivo', 10, 2)->default(0);
            $table->decimal('total_tarjeta', 10, 2)->default(0);
            $table->decimal('total_transferencia', 10, 2)->default(0);

            $table->decimal('total_esperado', 10, 2)->default(0);
            $table->decimal('total_contado', 10, 2)->default(0);

            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caja_cabeceras');
    }
};
