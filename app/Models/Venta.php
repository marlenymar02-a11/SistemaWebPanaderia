<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Venta extends Model
{
    protected $fillable = ['codigo','caja_id','cliente_id','usuario_id','medio_pago_id','subtotal','descuento','total','estado','observaciones','motivo_anulacion','anulada_por','anulada_en'];
    protected function casts(): array { return ['subtotal'=>'decimal:2','descuento'=>'decimal:2','total'=>'decimal:2','anulada_en'=>'datetime']; }
    public function caja(): BelongsTo { return $this->belongsTo(Caja::class); }
    public function cliente(): BelongsTo { return $this->belongsTo(Cliente::class); }
    public function usuario(): BelongsTo { return $this->belongsTo(User::class,'usuario_id'); }
    public function anulador(): BelongsTo { return $this->belongsTo(User::class,'anulada_por'); }
    public function medioPago(): BelongsTo { return $this->belongsTo(MedioPago::class); }
    public function detalles(): HasMany { return $this->hasMany(VentaDetalle::class); }
    public function comprobante(): HasOne { return $this->hasOne(Comprobante::class); }
}