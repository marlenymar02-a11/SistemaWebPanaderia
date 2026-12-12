<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Insumo extends Model
{
    protected $fillable = [
        'categoria_id', 'unidad_medida_id', 'nombre', 'descripcion',
        'costo_unitario', 'activo', 'stock_actual', 'controla_stock',
    ];

    protected function casts(): array
    {
        return ['costo_unitario' => 'decimal:4', 'activo' => 'boolean', 'stock_actual' => 'decimal:4', 'controla_stock' => 'boolean'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function unidadMedida(): BelongsTo
    {
        return $this->belongsTo(UnidadMedida::class);
    }

    public function presentaciones(): HasMany
    {
        return $this->hasMany(PresentacionInsumo::class, 'insumo_id');
    }

    public function detallesCompra(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'insumo_id');
    }

    public function costos(): HasMany
    {
        return $this->hasMany(HistorialCostoInsumo::class, 'insumo_id');
    }    
}
