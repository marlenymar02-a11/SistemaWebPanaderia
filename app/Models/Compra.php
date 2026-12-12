<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends Model
{
    protected $table = 'compras';

    protected $fillable = [
        'codigo',
        'proveedor_id',
        'usuario_id',
        'fecha_compra',
        'tipo_documento',
        'numero_documento',
        'observaciones',
        'subtotal',
        'total',
        'estado',
        'confirmada_en',
        'anulada_en',
        'motivo_anulacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_compra' => 'date',
            'confirmada_en' => 'datetime',
            'anulada_en' => 'datetime',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'compra_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(
            MovimientoInventario::class,
            'compra_id'
        );
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoCompra::class, 'compra_id');
    }    
}