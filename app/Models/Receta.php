<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Receta extends Model
{
    protected $fillable = [
        'producto_id',
        'nombre',
        'rendimiento',
        'descripcion',
        'preparacion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'rendimiento' => 'decimal:4',
            'activo' => 'boolean',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(RecetaDetalle::class);
    }

    public function producciones(): HasMany
    {
        return $this->hasMany(Produccion::class);
    }
}