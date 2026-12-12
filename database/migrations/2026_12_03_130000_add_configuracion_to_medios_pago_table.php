<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medios_pago', function (Blueprint $table) {
            $table->text('instrucciones')->nullable();
            $table->boolean('requiere_comprobante')->default(false);
            $table->boolean('pago_al_recibir')->default(false);
        });

        DB::table('medios_pago')->where('nombre', 'Efectivo')->update([
            'pago_al_recibir' => true,
        ]);

        DB::table('medios_pago')->where('nombre', 'Yape')->update([
            'requiere_comprobante' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('medios_pago', function (Blueprint $table) {
            $table->dropColumn([
                'instrucciones',
                'requiere_comprobante',
                'pago_al_recibir',
            ]);
        });
    }
};