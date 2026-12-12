<?php

namespace App\Services;

use App\Models\Compra;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PagoCompraService
{
    public function registrar(Compra $compra, array $datos): void
    {
        DB::transaction(function () use ($compra, $datos) {
            $compra = Compra::whereKey($compra->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($compra->estado === 'anulada') {
                throw ValidationException::withMessages([
                    'monto' => 'No se pueden registrar pagos en una compra anulada.',
                ]);
            }

            $pagado = (float) $compra->pagos()->sum('monto');
            $total = (float) $compra->total;
            $saldo = max(0, round($total - $pagado, 2));
            $monto = round((float) $datos['monto'], 2);

            if ($saldo <= 0) {
                throw ValidationException::withMessages([
                    'monto' => 'Esta compra ya está pagada completamente.',
                ]);
            }

            if ($monto > $saldo) {
                throw ValidationException::withMessages([
                    'monto' => 'El pago supera el saldo pendiente de S/ ' .
                        number_format($saldo, 2),
                ]);
            }

            $compra->pagos()->create([
                'usuario_id' => Auth::id(),
                'fecha_pago' => $datos['fecha_pago'],
                'monto' => $monto,
                'medio_pago' => $datos['medio_pago'],
                'referencia' => $datos['referencia'] ?? null,
                'observacion' => $datos['observacion'] ?? null,
            ]);
        });
    }
}
