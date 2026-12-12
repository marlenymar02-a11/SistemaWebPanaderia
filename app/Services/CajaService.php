<?php

namespace App\Services;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CajaService
{
    public function abiertaActual(): ?Caja
    {
        return Caja::whereDate('fecha', today())->where('estado','abierta')->first();
    }

    public function abrir(float $monto, int $usuarioId, ?string $observaciones = null): Caja
    {
        return DB::transaction(function () use ($monto,$usuarioId,$observaciones) {
            if (Caja::whereDate('fecha',today())->exists()) {
                throw ValidationException::withMessages(['caja'=>'Ya existe una caja registrada para hoy. No se permite abrir una segunda caja en la misma fecha.']);
            }
            return Caja::create([
                'fecha'=>today(),'usuario_apertura_id'=>$usuarioId,'monto_apertura'=>$monto,
                'monto_esperado'=>$monto,'estado'=>'abierta','abierta_en'=>now(),'observaciones'=>$observaciones,
            ]);
        });
    }

    public function registrarMovimiento(int $cajaId, int $usuarioId, string $tipo, string $concepto, float $monto, ?string $observacion = null): MovimientoCaja
    {
        if (!in_array($tipo,['ingreso','egreso'],true) || $monto <= 0) {
            throw ValidationException::withMessages(['monto'=>'Indica un monto mayor que cero y un tipo válido.']);
        }
        return DB::transaction(function () use ($cajaId,$usuarioId,$tipo,$concepto,$monto,$observacion) {
            $caja = Caja::lockForUpdate()->findOrFail($cajaId);
            if ($caja->estado !== 'abierta' || !$caja->fecha->isToday()) {
                throw ValidationException::withMessages(['caja'=>'La caja no está abierta para registrar movimientos.']);
            }
            $mov = MovimientoCaja::create(['caja_id'=>$caja->id,'usuario_id'=>$usuarioId,'tipo'=>$tipo,'concepto'=>$concepto,'monto'=>$monto,'observacion'=>$observacion]);
            $this->recalcular($caja);
            return $mov;
        });
    }

    public function recalcular(Caja $caja): void
    {
        // El efectivo esperado no debe incluir cobros Yape; los movimientos manuales
        // sin medio especificado se consideran efectivo.
        $movimientosEfectivo = $caja->movimientos()->where(function ($query) {
            $query->whereNull('medio')->orWhere('medio', 'Efectivo');
        });
        $ingresos = (float) (clone $movimientosEfectivo)->where('tipo','ingreso')->sum('monto');
        $egresos = (float) (clone $movimientosEfectivo)->where('tipo','egreso')->sum('monto');
        $caja->update(['monto_esperado'=>round((float)$caja->monto_apertura + $ingresos - $egresos,2)]);
    }

    public function cerrar(int $cajaId, int $usuarioId, float $montoContado): Caja
    {
        return DB::transaction(function () use ($cajaId,$usuarioId,$montoContado) {
            $caja = Caja::lockForUpdate()->findOrFail($cajaId);
            if ($caja->estado !== 'abierta' || !$caja->fecha->isToday()) {
                throw ValidationException::withMessages([
                    'caja' => 'Solo se puede cerrar la caja abierta de hoy.',
                ]);
            }
            $this->recalcular($caja);
            $esperado = (float)$caja->fresh()->monto_esperado;
            $caja->update(['monto_cierre'=>$montoContado,'diferencia'=>round($montoContado-$esperado,2),'usuario_cierre_id'=>$usuarioId,'estado'=>'cerrada','cerrada_en'=>now()]);
            return $caja->fresh(['movimientos.usuario','usuarioApertura','usuarioCierre']);
        });
    }
}