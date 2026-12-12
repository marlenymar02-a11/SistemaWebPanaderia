<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionPedido extends Model
{
    protected $table = 'configuracion_pedidos';

    protected $fillable = [
        'maximo_sin_adelanto',
        'monto_desde_adelanto',
        'adelanto_minimo_intermedio',
        'porcentaje_adelanto',
        'permitir_pagos_parciales',
        'permitir_efectivo',
        'permitir_yape',
        'costo_delivery',
        'delivery_activo',
        'pedidos_activos',
        'horario_recepcion',
        'horario_recojo',
        'horario_delivery',
    ];

    protected function casts(): array
    {
        return [
            'maximo_sin_adelanto' => 'decimal:2',
            'monto_desde_adelanto' => 'decimal:2',
            'adelanto_minimo_intermedio' => 'decimal:2',
            'porcentaje_adelanto' => 'decimal:2',
            'permitir_pagos_parciales' => 'boolean',
            'permitir_efectivo' => 'boolean',
            'permitir_yape' => 'boolean',
            'costo_delivery' => 'decimal:2',
            'delivery_activo' => 'boolean',
            'pedidos_activos' => 'boolean',
            'horario_recepcion' => 'array',
            'horario_recojo' => 'array',
            'horario_delivery' => 'array',
        ];
    }
}