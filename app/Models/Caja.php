<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caja extends Model
{
    protected $fillable = ['fecha','usuario_apertura_id','usuario_cierre_id','monto_apertura','monto_esperado','monto_cierre','diferencia','estado','abierta_en','cerrada_en','observaciones'];
    protected function casts(): array { return ['fecha'=>'date','monto_apertura'=>'decimal:2','monto_esperado'=>'decimal:2','monto_cierre'=>'decimal:2','diferencia'=>'decimal:2','abierta_en'=>'datetime','cerrada_en'=>'datetime']; }
    public function usuarioApertura(): BelongsTo { return $this->belongsTo(User::class,'usuario_apertura_id'); }
    public function usuarioCierre(): BelongsTo { return $this->belongsTo(User::class,'usuario_cierre_id'); }
    public function movimientos(): HasMany { return $this->hasMany(MovimientoCaja::class); }
    public function ventas(): HasMany { return $this->hasMany(Venta::class); }
}