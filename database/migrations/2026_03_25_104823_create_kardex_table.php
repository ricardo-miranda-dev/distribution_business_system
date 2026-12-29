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
        Schema::create('kardex', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->nullable()->constrained('productos')->nullOnDelete();
            $table->foreignId('lote_producto_id')->nullable()->constrained('lote_productos')->nullOnDelete();
            $table->integer('cantidad')->unsigned();
            $table->unsignedTinyInteger('tipo_transaccion');
            $table->unsignedBigInteger('bodega_origen_id')->nullable();
            $table->unsignedBigInteger('bodega_destino_id')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->string('observacion', 500)->nullable();
            $table->string('referencia_tipo', 50)->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('producto_id');
            $table->index('lote_producto_id');
            $table->index('tipo_transaccion');
            $table->index(['producto_id', 'lote_producto_id']);
            $table->index(['referencia_tipo', 'referencia_id']);
            $table->index(['producto_id', 'tipo_transaccion']);
            $table->index('bodega_origen_id');
            $table->index('bodega_destino_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kardex');
    }
};
