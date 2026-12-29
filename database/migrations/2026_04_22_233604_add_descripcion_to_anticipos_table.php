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
        Schema::table('anticipos', function (Blueprint $table) {
            $table->string('descripcion')->after('monto');
        });
    }

    
    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('anticipos', function (Blueprint $table) {
            $table->dropColumn('descripcion');
        });
    }

};
