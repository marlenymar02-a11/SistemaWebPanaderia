<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produccion extends Model
{
    protected $table = 'producciones';

    protected $fillable = [
        'codigo',
        'receta_id',
        'producto_id',
        'usuario_id',
        'cantidad_producir',
        'cantidad_elaborada',
        'cantidad_defectuosa',
        'rendimiento_receta',
        'estado',
        'observaciones',
        'fecha_produccion',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_producir' => 'decimal:4',
            'cantidad_elaborada' => 'decimal:4',
            'cantidad_defectuosa' => 'decimal:4',
            'rendimiento_receta' => 'decimal:4',
            'fecha_produccion' => 'datetime',
        ];
    }

    public function receta(): BelongsTo
    {
        return $this->belongsTo(Receta::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(ProduccionDetalle::class);
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }
}