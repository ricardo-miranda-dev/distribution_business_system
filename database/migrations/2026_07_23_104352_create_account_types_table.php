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
        Schema::create('account_types', function (Blueprint $table) {

            $table->id();

            // Código corto único
            $table->string('code',10)->unique();

            // Nombre del tipo
            $table->string('name',100);

            // D = Deudora | H = Acreedora
            $table->enum('nature',['D','H']);

            // Activo/Inactivo
            $table->boolean('status')->default(true);

            $table->unsignedTinyInteger('order')->default(0);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_types');
    }
};
