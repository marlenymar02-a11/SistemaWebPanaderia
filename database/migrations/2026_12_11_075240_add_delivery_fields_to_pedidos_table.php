<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->time('hora_entrega_solicitada')
                ->nullable()
                ->after('fecha_entrega');

            $table->time('hora_entrega_acordada')
                ->nullable()
                ->after('hora_entrega_solicitada');

            $table->foreignId('repartidor_id')
                ->nullable()
                ->after('hora_entrega_acordada')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('estado_entrega', 30)
                ->default('pendiente_preparacion')
                ->after('repartidor_id');

            $table->index(['estado_entrega', 'fecha_entrega']);
            $table->index('repartidor_id');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropIndex(['estado_entrega', 'fecha_entrega']);
            $table->dropConstrainedForeignId('repartidor_id');

            $table->dropColumn([
                'hora_entrega_solicitada',
                'hora_entrega_acordada',
                'estado_entrega',
            ]);
        });
    }
};