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
        Schema::table('sucursal', function (Blueprint $table) {
            $table->string('nombre_comercial', 300)->nullable();
            $table->string('codigo_establecimiento', 3)->default('001');
            $table->string('punto_emision', 3)->default('001');
            $table->string('direccion_establecimiento', 400)->nullable();
            $table->string('contribuyente_especial', 13)->nullable();
            $table->string('regimen', 40)->nullable();
            // 1 = pruebas, 2 = produccion
            $table->unsignedTinyInteger('ambiente_sri')->default(1);
            // azur | sri  (decide que emisor usa cada sucursal)
            $table->string('proveedor_facturacion', 10)->default('azur');
            // Ruta relativa dentro de storage/app/private (nunca en el repo)
            $table->string('firma_p12_path', 300)->nullable();
            // Se guarda cifrada con el cast 'encrypted' del modelo
            $table->text('firma_p12_clave')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sucursal', function (Blueprint $table) {
            $table->dropColumn([
                'nombre_comercial', 'codigo_establecimiento', 'punto_emision',
                'direccion_establecimiento', 'contribuyente_especial', 'regimen',
                'ambiente_sri', 'proveedor_facturacion', 'firma_p12_path', 'firma_p12_clave',
            ]);
        });
    }
};
