<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->foreignId('pago_pedido_id')
                ->nullable()
                ->unique()
                ->constrained('pago_pedidos')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->dropForeign(['pago_pedido_id']);
            $table->dropUnique(['pago_pedido_id']);
            $table->dropColumn('pago_pedido_id');
        });
    }
};
