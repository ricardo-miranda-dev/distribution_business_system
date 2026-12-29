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
        Schema::create('caja_detalles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('caja_id')->constrained('caja_cabeceras');

            $table->string('forma_pago'); // EFECTIVO, TARJETA, TRANSFERENCIA
            $table->string('tipo_movimiento'); // INGRESO, EGRESO

            $table->decimal('monto_sistema', 10, 2)->default(0);
            $table->decimal('monto_contado', 10, 2)->default(0);

            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caja_detalles');
    }
};
