<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('activo')->default(true)->after('password');
            $table->timestamp('desactivado_at')->nullable();
            $table->foreignId('desactivado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('motivo_desactivacion', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['desactivado_por']);
            $table->dropColumn([
                'activo',
                'desactivado_at',
                'desactivado_por',
                'motivo_desactivacion',
            ]);
        });
    }
};