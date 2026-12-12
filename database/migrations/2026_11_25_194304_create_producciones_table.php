<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producciones', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 30)->unique();

            $table->foreignId('receta_id')
                ->constrained('recetas')
                ->restrictOnDelete();

            $table->foreignId('producto_id')
                ->constrained('productos')
                ->restrictOnDelete();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('cantidad_producir', 14, 4);

            $table->decimal('rendimiento_receta', 14, 4);

            $table->string('estado', 20)->default('pendiente');

            $table->text('observaciones')->nullable();

            $table->timestamp('fecha_produccion')->nullable();

            $table->timestamps();

            $table->index(['estado', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producciones');
    }
};