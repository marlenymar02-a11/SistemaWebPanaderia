<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->unique()->constrained('ventas')->restrictOnDelete();
            $table->string('serie', 10)->default('T001');
            $table->unsignedBigInteger('correlativo');
            $table->string('numero', 30)->unique();
            $table->timestamp('emitido_en');
            $table->timestamps();
            $table->unique(['serie', 'correlativo']);
        });
    }
    public function down(): void { Schema::dropIfExists('comprobantes'); }
};