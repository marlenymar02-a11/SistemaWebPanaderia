<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pedido_detalles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pedido_id')
                ->constrained('pedidos')
                ->cascadeOnDelete();

            $table->foreignId('producto_id')
                ->constrained('productos')
                ->restrictOnDelete();

            $table->string('producto_nombre', 150);
            $table->decimal('cantidad', 12, 3);
            $table->decimal('cantidad_presentacion', 12, 3);
            $table->string('unidad_medida', 50);
            $table->decimal('precio_unitario', 14, 2);
            $table->decimal('subtotal', 14, 2);

            $table->timestamps();

            $table->index('producto_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_detalles');
    }
};