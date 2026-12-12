<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->foreignId('pedido_id')
                ->nullable()
                ->after('produccion_id')
                ->constrained('pedidos')
                ->nullOnDelete();

            $table->index(['pedido_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->dropIndex(['pedido_id', 'producto_id']);
            $table->dropConstrainedForeignId('pedido_id');
        });
    }
};