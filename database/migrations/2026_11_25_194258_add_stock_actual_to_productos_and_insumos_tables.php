<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->decimal('stock_actual', 14, 4)
                ->default(0)
                ->after('precio_presentacion');
        });

        Schema::table('insumos', function (Blueprint $table) {
            $table->decimal('stock_actual', 14, 4)
                ->default(0)
                ->after('costo_unitario');
        });
    }

    public function down(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->dropColumn('stock_actual');
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('stock_actual');
        });
    }
};