<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produccion_detalles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produccion_id')
                ->constrained('producciones')
                ->cascadeOnDelete();

            $table->foreignId('receta_detalle_id')
                ->nullable()
                ->constrained('receta_detalles')
                ->nullOnDelete();

            $table->foreignId('insumo_id')
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->string('unidad_medida', 30);

            $table->decimal('cantidad_requerida', 14, 4);

            $table->decimal('cantidad_consumida', 14, 4)->nullable();

            $table->decimal('costo_unitario', 14, 4)->nullable();

            $table->decimal('costo_total', 14, 4)->nullable();

            $table->timestamps();

            $table->index(['produccion_id', 'insumo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produccion_detalles');
    }
};