<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('constancia_entrega_archivo', 500)->nullable();
            $table->string('recibido_por', 150)->nullable();
            $table->text('observacion_entrega')->nullable();
            $table->timestamp('entregado_en')->nullable();
            $table->foreignId('entregado_por_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('entregado_por_id');

            $table->dropColumn([
                'constancia_entrega_archivo',
                'recibido_por',
                'observacion_entrega',
                'entregado_en',
            ]);
        });
    }
};