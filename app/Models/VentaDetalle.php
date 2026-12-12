<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VentaDetalle extends Model
{
    protected $fillable = ['venta_id','producto_id','producto_nombre','cantidad','precio_unitario','subtotal'];
    protected function casts(): array { return ['cantidad'=>'decimal:4','precio_unitario'=>'decimal:4','subtotal'=>'decimal:2']; }
    public function venta(): BelongsTo { return $this->belongsTo(Venta::class); }
    public function producto(): BelongsTo { return $this->belongsTo(Producto::class); }
}