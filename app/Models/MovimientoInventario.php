<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';
    protected $fillable = [
        'producto_id',
        'insumo_id',
        'produccion_id',
        'pedido_id',
        'usuario_id',
        'tipo',
        'origen',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'observacion',
        'compra_id',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:4',
            'stock_anterior' => 'decimal:4',
            'stock_nuevo' => 'decimal:4',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }

    public function produccion(): BelongsTo
    {
        return $this->belongsTo(Produccion::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }
}