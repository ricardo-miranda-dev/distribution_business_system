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
        Schema::create('comprobantes_electronicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->constrained('sucursal')->cascadeOnDelete();
            $table->string('tipo', 2)->default('01');
            $table->unsignedTinyInteger('ambiente');
            $table->string('establecimiento', 3);
            $table->string('punto_emision', 3);
            $table->string('secuencial', 9);
            $table->string('clave_acceso', 49)->unique();
            // generado | firmado | recibido | autorizado | rechazado | pendiente
            $table->string('estado', 20)->default('generado')->index();
            $table->longText('xml_generado')->nullable();
            $table->longText('xml_firmado')->nullable();
            $table->longText('xml_autorizado')->nullable();
            $table->string('numero_autorizacion', 49)->nullable();
            $table->dateTime('fecha_autorizacion')->nullable();
            $table->json('mensajes')->nullable();
            $table->unsignedSmallInteger('intentos')->default(0);
            $table->dateTime('ultimo_intento_at')->nullable();
            $table->timestamps();

            $table->unique(['ambiente', 'tipo', 'establecimiento', 'punto_emision', 'secuencial'], 'comprobante_serie_unica');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes_electronicos');
    }
};
