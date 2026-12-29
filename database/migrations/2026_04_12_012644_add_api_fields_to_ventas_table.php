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
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('clave_acceso', 49)->nullable();
            $table->string('estado_api', 20)->nullable();
            $table->text('error_api')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn('clave_acceso');
            $table->dropColumn('estado_api');
            $table->dropColumn('error_api');
        });
    }
};
