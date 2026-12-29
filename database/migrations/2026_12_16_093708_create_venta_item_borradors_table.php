<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas_item_borrador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('lote_producto_id')->constrained('lote_productos')->cascadeOnDelete();
            $table->integer('cantidad')->unsigned();
            $table->decimal('precio_venta', 10, 2);
            $table->decimal('descuento', 8, 2)->default(0);
            $table->unsignedInteger('orden_fila')->default(1);

            // =========================
            // TRAZABILIDAD
            // =========================
            // 1 = pendiente, 2 = error, 3 = procesado
            $table->tinyInteger('estado')->default(1)->index();
            $table->text('error_detalle')->nullable();

            $table->timestamps();

            // Solo índices simples para consultas frecuentes
            $table->index(['user_id', 'estado', 'orden_fila'], 'vib_user_estado_orden_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas_item_borrador');
    }
};