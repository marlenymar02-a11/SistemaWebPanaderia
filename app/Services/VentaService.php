<?php

namespace App\Services;

use App\Models\Caja;
use App\Models\Comprobante;
use App\Models\MedioPago;
use App\Models\MovimientoCaja;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\Produccion;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VentaService
{
    public function registrar(array $datos, int $usuarioId): Venta
    {
        return DB::transaction(function () use ($datos,$usuarioId) {
            $caja = Caja::whereDate('fecha',today())->where('estado','abierta')->lockForUpdate()->first();
            if (!$caja) throw ValidationException::withMessages(['caja'=>'Debes abrir la caja del día antes de registrar ventas.']);

            $medio = MedioPago::whereKey($datos['medio_pago_id'])->where('activo',true)->first();
            if (!$medio) throw ValidationException::withMessages(['medio_pago_id'=>'El medio de pago no está disponible.']);

            // Agrupar productos repetidos para validar y descontar el stock una sola vez.
            $items = collect($datos['items'])
                ->filter(fn($i) => (float)$i['cantidad'] > 0)
                ->groupBy('producto_id')
                ->map(fn($grupo, $productoId) => [
                    'producto_id' => $productoId,
                    'cantidad' => $grupo->sum(fn($fila) => (float)$fila['cantidad']),
                    'precio_unitario' => $grupo->first()['precio_unitario'] ?? null,
                ])->values();
            if ($items->isEmpty()) throw ValidationException::withMessages(['items'=>'Agrega al menos un producto a la venta.']);

            $productos = [];
            $subtotal = 0;
            foreach ($items as $item) {
                $producto = Producto::whereKey($item['producto_id'])->lockForUpdate()->first();
                if (!$producto || !$producto->activo) throw ValidationException::withMessages(['items'=>'Uno de los productos no existe o está inactivo.']);
                $cantidad = round((float)$item['cantidad'],4);
                $stock = (float)$producto->stock_actual;

                if (($datos['exigir_stock'] ?? false) && $stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente de {$producto->nombre}. Disponible: {$stock}; solicitado: {$cantidad}.",
                    ]);
                }
                if ($cantidad <= 0) {
                    throw ValidationException::withMessages([
                        'items' => "La cantidad solicitada de {$producto->nombre} debe ser mayor que cero.",
                    ]);
                }

                if ($stock < $cantidad) {
                    $hayProduccionPendiente = Produccion::where('producto_id', $producto->id)
                        ->where('estado', 'pendiente')
                        ->exists();

                    if (!$hayProduccionPendiente) {
                        throw ValidationException::withMessages([
                            'items' => "Stock insuficiente de {$producto->nombre}. Disponible: {$stock}; solicitado: {$cantidad}. No existe una producción pendiente.",
                        ]);
                    }
                }                $precio = round((float)($item['precio_unitario'] ?? $producto->precio_por_unidad),4);
                if ($precio <= 0) throw ValidationException::withMessages(['items'=>"El producto {$producto->nombre} no tiene un precio válido."]);
                $linea = round($cantidad*$precio,2);
                $subtotal += $linea;
                $productos[] = compact('producto','cantidad','stock','precio','linea');
            }

            $descuento = (float)($datos['descuento'] ?? 0);
            if ($descuento < 0 || $descuento > $subtotal) throw ValidationException::withMessages(['descuento'=>'El descuento no puede ser negativo ni superar el subtotal.']);
            $total = round($subtotal-$descuento,2);
            if ($total <= 0) throw ValidationException::withMessages(['descuento'=>'El total de la venta debe ser mayor que cero.']);

            $venta = Venta::create([
                'codigo'=>'VTA-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'caja_id'=>$caja->id,'cliente_id'=>$datos['cliente_id'] ?: null,'usuario_id'=>$usuarioId,
                'medio_pago_id'=>$medio->id,'subtotal'=>round($subtotal,2),'descuento'=>$descuento,'total'=>$total,
                'estado'=>'completada','observaciones'=>$datos['observaciones'] ?? null,
            ]);

            foreach ($productos as $fila) {
                $producto = $fila['producto'];
                $nuevo = round($fila['stock']-$fila['cantidad'],4);
                $producto->update(['stock_actual'=>$nuevo]);
                $venta->detalles()->create([
                    'producto_id'=>$producto->id,'producto_nombre'=>$producto->nombre,
                    'cantidad'=>$fila['cantidad'],'precio_unitario'=>$fila['precio'],'subtotal'=>$fila['linea'],
                ]);
                MovimientoInventario::create([
                    'producto_id'=>$producto->id,'usuario_id'=>$usuarioId,'tipo'=>'salida','origen'=>'venta',
                    'cantidad'=>$fila['cantidad'],'stock_anterior'=>$fila['stock'],'stock_nuevo'=>$nuevo,
                    'observacion'=>'Venta '.$venta->codigo,
                ]);
            }

            MovimientoCaja::create([
                'caja_id'=>$caja->id,'venta_id'=>$venta->id,'usuario_id'=>$usuarioId,
                'tipo'=>'ingreso','concepto'=>'Venta '.$venta->codigo,'monto'=>$total,'medio'=>$medio->nombre,
            ]);
            app(CajaService::class)->recalcular($caja);

            $correlativo = ((int)Comprobante::max('correlativo'))+1;
            $comprobante = Comprobante::create([
                'venta_id'=>$venta->id,'serie'=>'T001','correlativo'=>$correlativo,
                'numero'=>'T001-'.str_pad((string)$correlativo,8,'0',STR_PAD_LEFT),'emitido_en'=>now(),
            ]);
            return $venta->load(['detalles','comprobante','cliente','medioPago','usuario']);
        });
    }

    public function anular(int $ventaId, int $usuarioId, string $motivo): Venta
    {
        return DB::transaction(function () use ($ventaId,$usuarioId,$motivo) {
            $venta = Venta::with('detalles')->lockForUpdate()->findOrFail($ventaId);
            if ($venta->estado !== 'completada') throw ValidationException::withMessages(['venta'=>'Solo se pueden anular ventas completadas.']);
            $caja = Caja::lockForUpdate()->findOrFail($venta->caja_id);
            if ($caja->estado !== 'abierta' || !$caja->fecha->isToday()) throw ValidationException::withMessages(['venta'=>'No se puede anular: la caja de esta venta está cerrada.']);

            foreach ($venta->detalles as $detalle) {
                $producto = Producto::whereKey($detalle->producto_id)->lockForUpdate()->first();
                if (!$producto) throw ValidationException::withMessages(['venta'=>"No se encontró el producto {$detalle->producto_nombre}; no se puede completar la reversión."]);
                $anterior = (float)$producto->stock_actual;
                $nuevo = round($anterior+(float)$detalle->cantidad,4);
                $producto->update(['stock_actual'=>$nuevo]);
                MovimientoInventario::create([
                    'producto_id'=>$producto->id,'usuario_id'=>$usuarioId,'tipo'=>'entrada','origen'=>'anulacion_venta',
                    'cantidad'=>$detalle->cantidad,'stock_anterior'=>$anterior,'stock_nuevo'=>$nuevo,
                    'observacion'=>'Reversión de venta '.$venta->codigo.'. Motivo: '.$motivo,
                ]);
            }

            MovimientoCaja::create([
                'caja_id'=>$caja->id,'venta_id'=>$venta->id,'usuario_id'=>$usuarioId,
                'tipo'=>'egreso','concepto'=>'Anulación '.$venta->codigo,'monto'=>$venta->total,
                'medio'=>$venta->medioPago?->nombre,'observacion'=>$motivo,
            ]);
            $venta->update(['estado'=>'anulada','motivo_anulacion'=>$motivo,'anulada_por'=>$usuarioId,'anulada_en'=>now()]);
            app(CajaService::class)->recalcular($caja);
            return $venta->fresh(['detalles','comprobante','anulador','medioPago']);
        });
    }
}