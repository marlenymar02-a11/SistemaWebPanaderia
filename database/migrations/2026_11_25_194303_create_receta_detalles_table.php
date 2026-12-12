<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receta_detalles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('receta_id')
                ->constrained('recetas')
                ->cascadeOnDelete();

            $table->foreignId('insumo_id')
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->decimal('cantidad', 14, 4);

            $table->timestamps();

            $table->unique(
                ['receta_id', 'insumo_id'],
                'receta_detalles_receta_insumo_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receta_detalles');
    }
};