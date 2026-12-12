<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 40)->unique();

            $table->foreignId('proveedor_id')
                ->constrained('proveedores')
                ->restrictOnDelete();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('fecha_compra');

            $table->string('tipo_documento', 30)->nullable();
            $table->string('numero_documento', 50)->nullable();

            $table->text('observaciones')->nullable();

            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);

            $table->string('estado', 20)->default('pendiente');

            $table->dateTime('confirmada_en')->nullable();
            $table->dateTime('anulada_en')->nullable();
            $table->text('motivo_anulacion')->nullable();

            $table->timestamps();

            $table->index(['estado', 'fecha_compra']);
            $table->index('proveedor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};