<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompraDetalle extends Model
{
    protected $table = 'compra_detalles';

    protected $fillable = [
        'compra_id',
        'insumo_id',
        'presentacion_id',
        'presentacion_nombre',
        'tipo_contenido',
        'cantidad_presentaciones',
        'cantidad_contenido',
        'unidad_medida_id',
        'unidad_medida_nombre',
        'unidad_medida_abreviatura',
        'unidades_por_presentacion',
        'gramos_por_unidad',
        'cantidad_base',
        'costo_presentacion',
        'costo_unitario_base',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_presentaciones' => 'decimal:4',
            'cantidad_contenido' => 'decimal:4',
            'unidades_por_presentacion' => 'decimal:4',
            'gramos_por_unidad' => 'decimal:4',
            'cantidad_base' => 'decimal:4',
            'costo_presentacion' => 'decimal:4',
            'costo_unitario_base' => 'decimal:4',
            'subtotal' => 'decimal:2',
        ];
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class);
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }

    public function presentacion(): BelongsTo
    {
        return $this->belongsTo(
            PresentacionInsumo::class,
            'presentacion_id'
        );
    }

    public function unidadMedida(): BelongsTo
    {
        return $this->belongsTo(
            UnidadMedida::class,
            'unidad_medida_id'
        );
    }
}