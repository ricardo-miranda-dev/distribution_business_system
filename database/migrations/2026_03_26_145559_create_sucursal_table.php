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
        Schema::create('sucursal', function (Blueprint $table) {
            $table->id();
            $table->string('emisor', 400)->nullable();
            $table->string('ruc', 20)->nullable();
            $table->string('matriz', 400)->nullable();
            $table->string('sucursal', 200)->nullable(); 
            $table->string('correo', 400)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('lleva_cont', 10)->nullable();
            $table->integer('estado')->nullable();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sucursal');
    }
};
