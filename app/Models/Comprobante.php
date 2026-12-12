<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comprobante extends Model
{
    protected $fillable = ['venta_id','serie','correlativo','numero','emitido_en'];
    protected function casts(): array { return ['emitido_en'=>'datetime']; }
    public function venta(): BelongsTo { return $this->belongsTo(Venta::class); }
}