<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();

            $table->foreignId('producto_id')
                ->nullable()
                ->constrained('productos')
                ->restrictOnDelete();

            $table->foreignId('insumo_id')
                ->nullable()
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->foreignId('produccion_id')
                ->nullable()
                ->constrained('producciones')
                ->nullOnDelete();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('tipo', 20);

            $table->string('origen', 30)->default('produccion');

            $table->decimal('cantidad', 14, 4);

            $table->decimal('stock_anterior', 14, 4);

            $table->decimal('stock_nuevo', 14, 4);

            $table->string('observacion', 500)->nullable();

            $table->timestamps();

            $table->index(['producto_id', 'created_at']);

            $table->index(['insumo_id', 'created_at']);

            $table->index(['produccion_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};