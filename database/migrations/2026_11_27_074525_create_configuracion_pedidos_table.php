<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_pedidos', function (Blueprint $table) {
            $table->id();

            $table->decimal('maximo_sin_adelanto', 14, 2)->default(30);
            $table->decimal('monto_desde_adelanto', 14, 2)->default(50);
            $table->decimal('adelanto_minimo_intermedio', 14, 2)->default(10);
            $table->decimal('porcentaje_adelanto', 5, 2)->default(50);

            $table->boolean('permitir_pagos_parciales')->default(true);
            $table->boolean('permitir_efectivo')->default(true);
            $table->boolean('permitir_yape')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_pedidos');
    }
};