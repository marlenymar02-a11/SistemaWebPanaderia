<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_costos_insumos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('insumo_id')
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('costo_anterior', 14, 4);
            $table->decimal('costo_nuevo', 14, 4);
            $table->string('observacion', 500)->nullable();

            $table->timestamps();

            $table->index(['insumo_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_costos_insumos');
    }
};
