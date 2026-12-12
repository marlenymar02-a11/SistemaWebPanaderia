<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PresentacionInsumo extends Model
{
    protected $table = 'presentaciones_insumo';

    protected $fillable = [
        'insumo_id',
        'nombre',
        'tipo_contenido',
        'cantidad_contenido',
        'unidad_medida_id',
        'unidades_por_presentacion',
        'gramos_por_unidad',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_contenido' => 'decimal:4',
            'unidades_por_presentacion' => 'decimal:4',
            'gramos_por_unidad' => 'decimal:4',
            'activo' => 'boolean',
        ];
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }

    public function unidadMedida(): BelongsTo
    {
        return $this->belongsTo(UnidadMedida::class);
    }

    public function detallesCompra(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'presentacion_id');
    }
}