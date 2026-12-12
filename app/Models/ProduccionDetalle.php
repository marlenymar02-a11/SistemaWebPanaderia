<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduccionDetalle extends Model
{
    protected $fillable = [
        'produccion_id',
        'receta_detalle_id',
        'insumo_id',
        'unidad_medida',
        'cantidad_requerida',
        'cantidad_consumida',
        'costo_unitario',
        'costo_total',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_requerida' => 'decimal:4',
            'cantidad_consumida' => 'decimal:4',
            'costo_unitario' => 'decimal:4',
            'costo_total' => 'decimal:4',
        ];
    }

    public function produccion(): BelongsTo
    {
        return $this->belongsTo(Produccion::class);
    }

    public function recetaDetalle(): BelongsTo
    {
        return $this->belongsTo(RecetaDetalle::class);
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }
}