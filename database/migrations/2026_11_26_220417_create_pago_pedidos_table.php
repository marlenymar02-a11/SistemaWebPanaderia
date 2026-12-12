<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pago_pedidos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pedido_id')
                ->constrained('pedidos')
                ->cascadeOnDelete();

            $table->foreignId('medio_pago_id')
                ->constrained('medios_pago')
                ->restrictOnDelete();

            $table->string('tipo_pago', 20);
            $table->decimal('monto', 14, 2);
            $table->string('estado', 20)->default('pendiente');
            $table->string('comprobante_archivo', 500)->nullable();
            $table->string('referencia', 100)->nullable();
            $table->timestamp('pagado_en')->nullable();
            $table->text('observacion')->nullable();

            $table->timestamps();

            $table->index(['pedido_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pago_pedidos');
    }
};