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
        Schema::create('stock_lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_producto_id')->constrained('lote_productos')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->constrained('sucursal')->cascadeOnDelete();
            $table->string('ubicacion',100);
            $table->integer('cantidad')->default(0);
            $table->timestamps();

            $table->unique(['lote_producto_id', 'sucursal_id', 'ubicacion']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_lotes');
    }
};
