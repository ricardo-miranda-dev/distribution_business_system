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
        Schema::create('accounts', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Jerarquía
            |--------------------------------------------------------------------------
            */

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Tipo de cuenta
            |--------------------------------------------------------------------------
            */

            $table->foreignId('account_type_id')
                ->constrained('account_types');

            /*
            |--------------------------------------------------------------------------
            | Código contable
            |--------------------------------------------------------------------------
            */

            $table->string('code',30)->unique();

            /*
            |--------------------------------------------------------------------------
            | Nombre
            |--------------------------------------------------------------------------
            */

            $table->string('name',150);

            /*
            |--------------------------------------------------------------------------
            | Descripción
            |--------------------------------------------------------------------------
            */

            $table->text('description')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Nivel jerárquico
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('level');

            /*
            |--------------------------------------------------------------------------
            | ¿Acepta movimientos?
            |--------------------------------------------------------------------------
            */

            $table->boolean('allows_entries')->default(false);

            /*
            |--------------------------------------------------------------------------
            | ¿Requiere centro de costo?
            |--------------------------------------------------------------------------
            */

            $table->boolean('requires_cost_center')->default(false);

            /*
            |--------------------------------------------------------------------------
            | Estado
            |--------------------------------------------------------------------------
            */

            $table->boolean('status')->default(true);

            $table->boolean('is_system')->default(false);

            $table->timestamps();
            
            $table->index('parent_id');

            $table->index('account_type_id');

            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
