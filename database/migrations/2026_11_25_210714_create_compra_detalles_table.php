<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compra_detalles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('compra_id')
                ->constrained('compras')
                ->cascadeOnDelete();

            $table->foreignId('insumo_id')
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->foreignId('presentacion_id')
                ->nullable()
                ->constrained('presentaciones_insumo')
                ->nullOnDelete();

            // Datos históricos de la presentación.
            $table->string('presentacion_nombre', 100);
            $table->string('tipo_contenido', 20);

            $table->decimal('cantidad_presentaciones', 14, 4);

            $table->decimal('cantidad_contenido', 14, 4)->nullable();

            $table->foreignId('unidad_medida_id')
                ->nullable()
                ->constrained('unidades_medida')
                ->nullOnDelete();

            $table->string('unidad_medida_nombre', 100)->nullable();
            $table->string('unidad_medida_abreviatura', 15)->nullable();

            $table->decimal('unidades_por_presentacion', 14, 4)->nullable();
            $table->decimal('gramos_por_unidad', 14, 4)->nullable();

            // Cantidad convertida a la unidad base del insumo.
            $table->decimal('cantidad_base', 14, 4);

            // Precio pagado por cada presentación comercial.
            $table->decimal('costo_presentacion', 14, 4);

            // Costo calculado por unidad base del insumo.
            $table->decimal('costo_unitario_base', 14, 4);

            $table->decimal('subtotal', 14, 2);

            $table->timestamps();

            $table->index(['compra_id', 'insumo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compra_detalles');
    }
};