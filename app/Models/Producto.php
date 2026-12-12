<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id',
        'unidad_medida_id',
        'nombre',
        'descripcion',
        'imagen',
        'cantidad_presentacion',
        'precio_presentacion',
        'modalidad_venta',
        'activo',
        'stock_actual',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_presentacion' => 'decimal:3',
            'precio_presentacion' => 'decimal:2',
            'activo' => 'boolean',
            'stock_actual' => 'decimal:4',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function unidadMedida(): BelongsTo
    {
        return $this->belongsTo(UnidadMedida::class);
    }

    public function getPrecioPorUnidadAttribute(): float
    {
        return (float) $this->precio_presentacion
            / max((float) $this->cantidad_presentacion, 0.001);
    }
}