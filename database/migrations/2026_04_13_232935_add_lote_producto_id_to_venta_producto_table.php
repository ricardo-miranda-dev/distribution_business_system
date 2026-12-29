<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('producto_venta', function (Blueprint $table) {
            //$table->unsignedBigInteger('lote_producto_id')->nullable()->after('producto_id');          
            $table->foreign('lote_producto_id')
                ->references('id')
                ->on('lote_productos')
                ->onDelete('cascade');
            $table->unique(['venta_id', 'producto_id', 'lote_producto_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('producto_venta', function (Blueprint $table) {
            $table->dropUnique(['venta_id', 'producto_id', 'lote_producto_id']);
            $table->dropForeign(['lote_producto_id']);
            $table->dropColumn('lote_producto_id');
        });
    }
};
