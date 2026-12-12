<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentaciones_insumo', function (Blueprint $table) {
            $table->id();

            $table->foreignId('insumo_id')
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->string('nombre', 100);
            $table->string('tipo_contenido', 20)->default('medida');

            // Para presentaciones de contenido directo: saco de 50 kg.
            $table->decimal('cantidad_contenido', 14, 4)->nullable();

            $table->foreignId('unidad_medida_id')
                ->nullable()
                ->constrained('unidades_medida')
                ->restrictOnDelete();

            // Para presentaciones compuestas: caja con 20 unidades.
            $table->decimal('unidades_por_presentacion', 14, 4)->nullable();

            // Peso de cada unidad individual, expresado en gramos.
            $table->decimal('gramos_por_unidad', 14, 4)->nullable();

            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(
                ['insumo_id', 'nombre'],
                'presentaciones_insumo_nombre_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentaciones_insumo');
    }
};