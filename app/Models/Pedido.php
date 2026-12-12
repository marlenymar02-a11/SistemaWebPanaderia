<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $fillable = [
        'codigo',
        'cliente_id',
        'cliente_nombre',
        'cliente_celular',
        'fecha_entrega',
        'hora_entrega_solicitada',
        'hora_entrega_acordada',
        'repartidor_id',
        'estado_entrega',
        'constancia_entrega_archivo',
        'recibido_por',
        'observacion_entrega',
        'entregado_en',
        'entregado_por_id',
        'tipo_entrega',
        'direccion_entrega',
        'modalidad_pago',
        'subtotal',
        'costo_entrega',
        'total',
        'adelanto_requerido',
        'monto_pagado',
        'saldo_pendiente',
        'estado_pedido',
        'estado_pago',
        'observaciones',
        'venta_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date',
            'entregado_en' => 'datetime',
            'subtotal' => 'decimal:2',
            'costo_entrega' => 'decimal:2',
            'total' => 'decimal:2',
            'adelanto_requerido' => 'decimal:2',
            'monto_pagado' => 'decimal:2',
            'saldo_pendiente' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function repartidor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repartidor_id');
    }

    public function entregadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entregado_por_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoPedido::class);
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }
}