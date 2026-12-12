<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracion_pedidos', function (Blueprint $table) {
            $table->json('horario_recepcion')->nullable();
            $table->json('horario_recojo')->nullable();
            $table->json('horario_delivery')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('configuracion_pedidos', function (Blueprint $table) {
            $table->dropColumn([
                'horario_recepcion',
                'horario_recojo',
                'horario_delivery',
            ]);
        });
    }
};