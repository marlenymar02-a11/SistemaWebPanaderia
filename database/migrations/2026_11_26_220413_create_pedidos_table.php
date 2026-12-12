<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 40)->unique();

            $table->foreignId('cliente_id')
                ->nullable()
                ->constrained('clientes')
                ->nullOnDelete();

            $table->string('cliente_nombre', 150);
            $table->string('cliente_celular', 30);
            $table->string('tipo_entrega', 20);
            $table->string('direccion_entrega', 500)->nullable();

            $table->string('modalidad_pago', 20);
            $table->decimal('subtotal', 14, 2);
            $table->decimal('costo_entrega', 14, 2)->default(0);
            $table->decimal('total', 14, 2);
            $table->decimal('adelanto_requerido', 14, 2)->default(0);
            $table->decimal('monto_pagado', 14, 2)->default(0);
            $table->decimal('saldo_pendiente', 14, 2);

            $table->string('estado_pedido', 30)->default('pendiente');
            $table->string('estado_pago', 30)->default('pendiente');
            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->index(['estado_pedido', 'created_at']);
            $table->index(['estado_pago', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};