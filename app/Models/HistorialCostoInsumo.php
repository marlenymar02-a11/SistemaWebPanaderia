<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialCostoInsumo extends Model
{
    protected $table = 'historial_costos_insumos';

    protected $fillable = [
        'insumo_id',
        'usuario_id',
        'costo_anterior',
        'costo_nuevo',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'costo_anterior' => 'decimal:4',
            'costo_nuevo' => 'decimal:4',
        ];
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
