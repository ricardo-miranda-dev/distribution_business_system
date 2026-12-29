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
        Schema::create('secuencias', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('factura')->default(1);

            $table->unsignedBigInteger('recibo_cobro')->default(1);

            $table->unsignedBigInteger('nota_venta')->default(1);

            $table->unsignedBigInteger('cotizacion')->default(1);

            $table->unsignedBigInteger('nota_credito')->default(1);

            $table->unsignedBigInteger('nota_debito')->default(1);

            $table->unsignedBigInteger('retencion')->default(1);

            $table->unsignedBigInteger('guia_remision')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secuencias');
    }
};
