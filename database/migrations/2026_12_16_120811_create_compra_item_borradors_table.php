<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras_item_borrador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();

            // Datos específicos de compra
            $table->integer('cantidad')->unsigned();
            $table->string('codigo_lote', 100);
            $table->date('fecha_vencimiento');
            $table->string('ubicacion', 255);
            $table->decimal('precio_compra', 10, 4);
            $table->decimal('precio_venta', 10, 4);

            // Orden y trazabilidad
            $table->unsignedInteger('orden_fila')->default(1);
            // 1 = pendiente, 2 = error, 3 = procesado
            $table->tinyInteger('estado')->default(1)->index();
            $table->text('error_detalle')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'estado', 'orden_fila'], 'cib_user_estado_orden_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compras_item_borrador');
    }
};