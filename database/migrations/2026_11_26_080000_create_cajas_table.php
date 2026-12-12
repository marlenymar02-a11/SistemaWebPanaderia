<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->foreignId('usuario_apertura_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('usuario_cierre_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('monto_apertura', 14, 2)->default(0);
            $table->decimal('monto_esperado', 14, 2)->default(0);
            $table->decimal('monto_cierre', 14, 2)->nullable();
            $table->decimal('diferencia', 14, 2)->nullable();
            $table->string('estado', 20)->default('abierta');
            $table->timestamp('abierta_en')->nullable();
            $table->timestamp('cerrada_en')->nullable();
            $table->string('observaciones', 500)->nullable();
            $table->timestamps();
            $table->index(['estado', 'fecha']);
        });
    }
    public function down(): void { Schema::dropIfExists('cajas'); }
};