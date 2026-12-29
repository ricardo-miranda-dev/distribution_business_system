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
        Schema::table('producto_cotizacion', function (Blueprint $table) {
            $table->unsignedInteger('orden_fila')
                    ->default(1)
                    ->index()
                    ->after('lote_producto_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto_cotizacion', function (Blueprint $table) {
            $table->dropColumn('orden_fila');
        });
    }
};
