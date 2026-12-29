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
        Schema::table('secuencias', function (Blueprint $table) {

            $table->unsignedBigInteger('sucursal_id')
                  ->nullable()
                  ->after('id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('secuencias', function (Blueprint $table) {

            $table->dropColumn('sucursal_id');

        });
    }
};
