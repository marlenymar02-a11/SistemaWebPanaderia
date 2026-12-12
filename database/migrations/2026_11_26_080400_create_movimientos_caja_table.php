<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
            $table->foreignId('venta_id')->nullable()->constrained('ventas')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('tipo', 20);
            $table->string('concepto', 180);
            $table->decimal('monto', 14, 2);
            $table->string('medio', 40)->nullable();
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->index(['caja_id', 'tipo']);
        });
    }
    public function down(): void { Schema::dropIfExists('movimientos_caja'); }
};