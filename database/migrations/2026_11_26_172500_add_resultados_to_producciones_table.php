<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('producciones', function (Blueprint $table) {
            $table->decimal('cantidad_elaborada', 14, 4)
                ->nullable()
                ->after('cantidad_producir');

            $table->decimal('cantidad_defectuosa', 14, 4)
                ->nullable()
                ->after('cantidad_elaborada');
        });
    }

    public function down(): void
    {
        Schema::table('producciones', function (Blueprint $table) {
            $table->dropColumn([
                'cantidad_elaborada',
                'cantidad_defectuosa',
            ]);
        });
    }
};