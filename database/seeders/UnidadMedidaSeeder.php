<?php

namespace Database\Seeders;

use App\Models\UnidadMedida;
use Illuminate\Database\Seeder;

class UnidadMedidaSeeder extends Seeder
{
    public function run(): void
    {
        $unidadesBase = [
            ['nombre' => 'Kilogramo', 'abreviatura' => 'kg', 'tipo' => 'peso'],
            ['nombre' => 'Litro', 'abreviatura' => 'L', 'tipo' => 'volumen'],
            ['nombre' => 'Unidad', 'abreviatura' => 'und', 'tipo' => 'unidad'],
        ];

        foreach ($unidadesBase as $unidad) {
            UnidadMedida::firstOrCreate(
                ['abreviatura' => $unidad['abreviatura']],
                [
                    ...$unidad,
                    'factor_conversion' => 1,
                    'unidad_base_id' => null,
                    'activo' => true,
                ]
            );
        }

        $kg = UnidadMedida::where('abreviatura', 'kg')->first();
        $litro = UnidadMedida::where('abreviatura', 'L')->first();

        $derivadas = [
            [
                'nombre' => 'Gramo',
                'abreviatura' => 'g',
                'tipo' => 'peso',
                'factor_conversion' => 0.001,
                'unidad_base_id' => $kg->id,
            ],
            [
                'nombre' => 'Mililitro',
                'abreviatura' => 'ml',
                'tipo' => 'volumen',
                'factor_conversion' => 0.001,
                'unidad_base_id' => $litro->id,
            ],
        ];

        foreach ($derivadas as $unidad) {
            UnidadMedida::firstOrCreate(
                ['abreviatura' => $unidad['abreviatura']],
                [...$unidad, 'activo' => true]
            );
        }
    }
}
