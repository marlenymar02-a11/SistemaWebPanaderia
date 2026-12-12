<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnidadMedida extends Model
{
    protected $table = 'unidades_medida';

    protected $fillable = [
        'nombre',
        'abreviatura',
        'tipo',
        'factor_conversion',
        'unidad_base_id',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'factor_conversion' => 'decimal:6',
            'activo' => 'boolean',
        ];
    }

    public function unidadBase(): BelongsTo
    {
        return $this->belongsTo(self::class, 'unidad_base_id');
    }

    public function derivadas(): HasMany
    {
        return $this->hasMany(self::class, 'unidad_base_id');
    }

    /**
     * Insumos que utilizan esta unidad de medida.
     */
    public function insumos(): HasMany
    {
        return $this->hasMany(Insumo::class, 'unidad_medida_id');
    }
}
