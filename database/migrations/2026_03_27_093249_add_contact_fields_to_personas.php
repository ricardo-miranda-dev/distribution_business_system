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
        
        Schema::table('personas', function (Blueprint $table) {
            $table->string('ciudad', 100)->nullable()->after('direccion');
            $table->string('telefono', 20)->nullable()->after('ciudad');
            $table->string('correo', 100)->nullable()->after('telefono');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropColumn('ciudad');
            $table->dropColumn('telefono');
            $table->dropColumn('correo');
        });
    }
};
