
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unidades_medida', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 100)->unique();
            $table->string('abreviatura', 15)->unique();

            // peso, volumen, longitud o unidad
            $table->string('tipo', 30);

            // Factor de conversión respecto a la unidad base
            $table->decimal('factor_conversion', 15, 6)->default(1);

            // Permite relacionar gramos con kilogramos, por ejemplo
            $table->foreignId('unidad_base_id')
                ->nullable()
                ->constrained('unidades_medida')
                ->restrictOnDelete();

            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unidades_medida');
    }
};
