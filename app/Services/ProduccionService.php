<?php

namespace App\Services;

use App\Models\Insumo;
use App\Models\MovimientoInventario;
use App\Models\Produccion;
use App\Models\Producto;
use App\Models\Receta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProduccionService
{
    /**
     * Registrar una producción pendiente.
     * Calcula y guarda los ingredientes, pero no modifica inventarios.
     */
    public function registrar(array $datos, int $usuarioId): Produccion
    {
        return DB::transaction(function () use ($datos, $usuarioId) {

            $receta = Receta::with([
                'producto',
                'detalles.insumo.unidadMedida',
            ])
                ->lockForUpdate()
                ->findOrFail($datos['receta_id']);

            if (!$receta->activo) {
                throw ValidationException::withMessages([
                    'receta_id' => 'La receta seleccionada está inactiva.',
                ]);
            }

            if (!$receta->producto || !$receta->producto->activo) {
                throw ValidationException::withMessages([
                    'receta_id' => 'El producto de esta receta está inactivo.',
                ]);
            }

            if ($receta->detalles->isEmpty()) {
                throw ValidationException::withMessages([
                    'receta_id' => 'La receta no tiene ingredientes registrados.',
                ]);
            }

            $cantidad = round((float) $datos['cantidad_producir'], 4);
            $rendimiento = (float) $receta->rendimiento;

            if ($cantidad <= 0 || $rendimiento <= 0) {
                throw ValidationException::withMessages([
                    'cantidad_producir' => 'La cantidad y el rendimiento deben ser mayores que cero.',
                ]);
            }

            /*
             * Primero comprobamos TODOS los insumos.
             * Todavía no se registra ninguna producción.
             */
            $ingredientes = [];
            $insumosBloqueados = [];

            foreach ($receta->detalles->sortBy('insumo_id') as $detalle) {

                $insumoId = (int) $detalle->insumo_id;

                if (!isset($insumosBloqueados[$insumoId])) {
                    $insumo = Insumo::with('unidadMedida')
                        ->whereKey($insumoId)
                        ->lockForUpdate()
                        ->first();

                    if (!$insumo || !$insumo->activo) {
                        throw ValidationException::withMessages([
                            'receta_id' => 'La receta contiene un insumo inactivo o inexistente.',
                        ]);
                    }

                    $insumosBloqueados[$insumoId] = $insumo;
                }

                $insumo = $insumosBloqueados[$insumoId];

                $cantidadRequerida = round(
                    ($cantidad / $rendimiento) * (float) $detalle->cantidad,
                    4
                );

                if ($cantidadRequerida <= 0) {
                    throw ValidationException::withMessages([
                        'cantidad_producir' => 'Uno de los ingredientes tiene una cantidad calculada inválida.',
                    ]);
                }

                $ingredientes[] = [
                    'detalle' => $detalle,
                    'insumo' => $insumo,
                    'cantidad_requerida' => $cantidadRequerida,
                ];
            }

            /*
             * Agrupar cantidades cuando un insumo aparece
             * más de una vez en la misma receta.
             */
            $totales = [];

            foreach ($ingredientes as $item) {
                $id = $item['insumo']->id;

                if (!isset($totales[$id])) {
                    $totales[$id] = [
                        'insumo' => $item['insumo'],
                        'cantidad' => 0,
                    ];
                }

                $totales[$id]['cantidad'] = round(
                    $totales[$id]['cantidad'] + $item['cantidad_requerida'],
                    4
                );
            }

            $faltantes = [];

            foreach ($totales as $item) {
                $insumo = $item['insumo'];
                $requerido = $item['cantidad'];

                if (!$insumo->controla_stock) {
                    continue;
                }

                $disponible = (float) $insumo->stock_actual;

                if ($disponible < $requerido) {
                    $faltantes[] =
                        $insumo->nombre .
                        ': disponible ' . number_format($disponible, 4, '.', '') .
                        ', requerido ' . number_format($requerido, 4, '.', '') .
                        ', faltante ' . number_format($requerido - $disponible, 4, '.', '') .
                        ' ' . ($insumo->unidadMedida?->abreviatura ?? '');
                }
            }

            if (!empty($faltantes)) {
                throw ValidationException::withMessages([
                    'cantidad_producir' =>
                        'No se puede registrar la producción porque faltan insumos: ' .
                        implode(' | ', $faltantes),
                ]);
            }

            /*
             * Solamente cuando todos los insumos son suficientes
             * se crea la producción pendiente.
             */
            $produccion = Produccion::create([
                'codigo' => 'PROD-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(5)),
                'receta_id' => $receta->id,
                'producto_id' => $receta->producto_id,
                'usuario_id' => $usuarioId,
                'cantidad_producir' => $cantidad,
                'rendimiento_receta' => $rendimiento,
                'estado' => 'pendiente',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            foreach ($ingredientes as $item) {
                $detalle = $item['detalle'];
                $insumo = $item['insumo'];
                $cantidadRequerida = $item['cantidad_requerida'];

                $costoUnitario = (float) $insumo->costo_unitario;

                $produccion->detalles()->create([
                    'receta_detalle_id' => $detalle->id,
                    'insumo_id' => $insumo->id,
                    'unidad_medida' => $insumo->unidadMedida?->abreviatura ?? '',
                    'cantidad_requerida' => $cantidadRequerida,
                    'costo_unitario' => $costoUnitario,
                    'costo_total' => round($cantidadRequerida * $costoUnitario, 4),
                ]);
            }

            return $produccion->load([
                'receta',
                'producto',
                'detalles.insumo',
                'usuario',
            ]);
        });
    }

    /**
     * Finalizar producción y actualizar los inventarios.
     *
     * Los ingredientes se descuentan según las cantidades calculadas
     * al registrar la producción, independientemente del resultado real.
     *
     * Solo las unidades buenas ingresan al stock del producto.
     */

    /**
     * Actualizar una produccion pendiente sin afectar los inventarios.
     *
     * Si cambia la receta, se reconstruyen los detalles y sus costos.
     * No se generan movimientos ni se modifica el stock de productos
     * o insumos.
     */
    public function actualizar(int $produccionId, array $datos): Produccion
    {
        return DB::transaction(function () use ($produccionId, $datos) {

            $produccion = Produccion::whereKey($produccionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($produccion->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'produccion' => 'Solo se pueden editar producciones pendientes.',
                ]);
            }

            $cantidadMovimientos = $produccion
                ->movimientosInventario()
                ->count();

            if ($cantidadMovimientos > 0) {
                throw ValidationException::withMessages([
                    'produccion' => 'No se puede editar esta produccion porque ya tiene movimientos de inventario.',
                ]);
            }

            $receta = Receta::with([
                'producto',
                'detalles.insumo.unidadMedida',
            ])
                ->lockForUpdate()
                ->findOrFail($datos['receta_id']);

            if (!$receta->activo) {
                throw ValidationException::withMessages([
                    'receta_id' => 'La receta seleccionada esta inactiva.',
                ]);
            }

            if (!$receta->producto || !$receta->producto->activo) {
                throw ValidationException::withMessages([
                    'receta_id' => 'El producto de esta receta esta inactivo.',
                ]);
            }

            if ($receta->detalles->isEmpty()) {
                throw ValidationException::withMessages([
                    'receta_id' => 'La receta no tiene ingredientes registrados.',
                ]);
            }

            $cantidad = round((float) $datos['cantidad_producir'], 4);
            $rendimiento = (float) $receta->rendimiento;

            if ($cantidad <= 0 || $rendimiento <= 0) {
                throw ValidationException::withMessages([
                    'cantidad_producir' => 'La cantidad y el rendimiento deben ser mayores que cero.',
                ]);
            }

            /*
             * Si se cambia el producto de la produccion, verificamos
             * que el producto anterior no quede con stock negativo
             * y sin ninguna produccion pendiente que lo respalde.
             */
            if ((int) $produccion->producto_id !== (int) $receta->producto_id) {

                $productoAnterior = Producto::whereKey($produccion->producto_id)
                    ->lockForUpdate()
                    ->first();

                $otrasPendientes = Produccion::where('producto_id', $produccion->producto_id)
                    ->where('estado', 'pendiente')
                    ->where('id', '<>', $produccion->id)
                    ->exists();

                if (
                    !$otrasPendientes &&
                    $productoAnterior &&
                    (float) $productoAnterior->stock_actual < 0
                ) {
                    throw ValidationException::withMessages([
                        'receta_id' => 'No se puede cambiar la receta porque el producto anterior tiene stock negativo y esta es su ultima produccion pendiente. Primero debes finalizarla para regularizar el inventario.',
                    ]);
                }
            }

            /*
             * Bloquear y validar el producto de la nueva receta.
             */
            $productoNuevo = Producto::whereKey($receta->producto_id)
                ->lockForUpdate()
                ->first();

            if (!$productoNuevo || !$productoNuevo->activo) {
                throw ValidationException::withMessages([
                    'receta_id' => 'El producto de la receta seleccionada no esta disponible.',
                ]);
            }

            /*
             * Validar todos los ingredientes antes de reemplazar
             * los detalles actuales.
             */
            $ingredientes = [];

            foreach ($receta->detalles as $detalle) {
                $insumo = Insumo::whereKey($detalle->insumo_id)
                    ->lockForUpdate()
                    ->first();

                if (!$insumo || !$insumo->activo) {
                    throw ValidationException::withMessages([
                        'receta_id' => 'La receta contiene un insumo inactivo o inexistente.',
                    ]);
                }

                $cantidadRequerida = round(
                    ($cantidad / $rendimiento) * (float) $detalle->cantidad,
                    4
                );

                if ($cantidadRequerida <= 0) {
                    throw ValidationException::withMessages([
                        'cantidad_producir' => 'Uno de los ingredientes tiene una cantidad calculada invalida.',
                    ]);
                }

                $ingredientes[] = [
                    'detalle' => $detalle,
                    'insumo' => $insumo,
                    'cantidad_requerida' => $cantidadRequerida,
                    'costo_unitario' => (float) $insumo->costo_unitario,
                ];
            }

            /*
             * Actualizar solamente los datos de la produccion.
             * Se conserva codigo, usuario, estado y fecha original.
             */
            $produccion->update([
                'receta_id' => $receta->id,
                'producto_id' => $receta->producto_id,
                'cantidad_producir' => $cantidad,
                'rendimiento_receta' => $rendimiento,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            /*
             * Reconstruir los detalles con la receta actual.
             * Al estar pendiente, cantidad_consumida permanece null.
             */
            $produccion->detalles()->delete();

            foreach ($ingredientes as $item) {
                $detalle = $item['detalle'];
                $insumo = $item['insumo'];
                $cantidadRequerida = $item['cantidad_requerida'];
                $costoUnitario = $item['costo_unitario'];

                $produccion->detalles()->create([
                    'receta_detalle_id' => $detalle->id,
                    'insumo_id' => $insumo->id,
                    'unidad_medida' => $insumo->unidadMedida?->abreviatura ?? '',
                    'cantidad_requerida' => $cantidadRequerida,
                    'cantidad_consumida' => null,
                    'costo_unitario' => $costoUnitario,
                    'costo_total' => round(
                        $cantidadRequerida * $costoUnitario,
                        4
                    ),
                ]);
            }

            return $produccion->fresh([
                'receta',
                'producto',
                'detalles.insumo',
                'usuario',
            ]);
        });
    }
    public function finalizar(
        int $produccionId,
        int $usuarioId,
        array $datos
    ): Produccion {
        return DB::transaction(function () use ($produccionId, $usuarioId, $datos) {

            $produccion = Produccion::with('detalles')
                ->lockForUpdate()
                ->findOrFail($produccionId);

            if ($produccion->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'produccion' => 'Esta producción ya fue procesada o no está pendiente.',
                ]);
            }

            if ($produccion->detalles->isEmpty()) {
                throw ValidationException::withMessages([
                    'produccion' => 'La producción no tiene ingredientes registrados.',
                ]);
            }

            $cantidadElaborada = round((float) $datos['cantidad_elaborada'], 4);


            /*
             * Primero validamos todos los insumos.
             * Si falta alguno, no se modifica ningún stock.
             */
            $insumosBloqueados = [];

            foreach ($produccion->detalles as $detalle) {
                $insumo = Insumo::whereKey($detalle->insumo_id)
                    ->lockForUpdate()
                    ->first();

                if (!$insumo || !$insumo->activo) {
                    throw ValidationException::withMessages([
                        'produccion' => 'Uno de los insumos ya no está disponible.',
                    ]);
                }

                $insumosBloqueados[$detalle->id] = $insumo;

                if (!$insumo->controla_stock) {
                    continue;
                }

                $cantidad = (float) $detalle->cantidad_requerida;
                $stockAnterior = (float) $insumo->stock_actual;

                if ($stockAnterior < $cantidad) {
                    throw ValidationException::withMessages([
                        'produccion' => "Stock insuficiente de {$insumo->nombre}. Disponible: {$stockAnterior}; requerido: {$cantidad}.",
                    ]);
                }
            }

            /*
             * Bloquear el producto que recibirá las unidades buenas.
             */
            $producto = Producto::whereKey($produccion->producto_id)
                ->lockForUpdate()
                ->first();

            if (!$producto || !$producto->activo) {
                throw ValidationException::withMessages([
                    'produccion' => 'El producto de esta producción está inactivo o no existe.',
                ]);
            }

            /*
             * Si esta es la última producción pendiente del producto,
             * las unidades buenas deben cubrir las ventas acumuladas.
             */
            $otrasPendientes = Produccion::where('producto_id', $producto->id)
                ->where('estado', 'pendiente')
                ->where('id', '<>', $produccion->id)
                ->exists();

            $stockFinalPrevisto = round(
                (float) $producto->stock_actual + $cantidadElaborada,
                4
            );

            if (!$otrasPendientes && $stockFinalPrevisto < 0) {
                throw ValidationException::withMessages([
                    'cantidad_elaborada' => "No se puede finalizar esta producción. El stock quedaría en {$stockFinalPrevisto}. Registra la cantidad real correcta o verifica las ventas y los movimientos de inventario. Ya no quedaría otra producción pendiente para regularizar el inventario.",
                ]);
            }

            /*
             * Descontar los ingredientes calculados originalmente.
             * No se recalculan según las unidades realmente elaboradas.
             */
            foreach ($produccion->detalles as $detalle) {
                $insumo = $insumosBloqueados[$detalle->id];
                $cantidad = (float) $detalle->cantidad_requerida;

                $detalle->update([
                    'cantidad_consumida' => $cantidad,
                ]);

                if (!$insumo->controla_stock) {
                    continue;
                }

                $stockAnterior = (float) $insumo->stock_actual;
                $stockNuevo = round($stockAnterior - $cantidad, 4);

                $insumo->stock_actual = $stockNuevo;
                $insumo->save();

                MovimientoInventario::create([
                    'insumo_id' => $insumo->id,
                    'produccion_id' => $produccion->id,
                    'usuario_id' => $usuarioId,
                    'tipo' => 'salida',
                    'origen' => 'produccion',
                    'cantidad' => $cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'observacion' => 'Consumo de insumos para producción ' . $produccion->codigo,
                ]);
            }

            /*
             * Agregar toda la cantidad elaborada al producto.
             * Si todas resultaron defectuosas, no se genera una entrada cero.
             */
            if ($cantidadElaborada > 0) {
                $stockAnterior = (float) $producto->stock_actual;
                $stockNuevo = round($stockAnterior + $cantidadElaborada, 4);

                $producto->stock_actual = $stockNuevo;
                $producto->save();

                MovimientoInventario::create([
                    'producto_id' => $producto->id,
                    'produccion_id' => $produccion->id,
                    'usuario_id' => $usuarioId,
                    'tipo' => 'entrada',
                    'origen' => 'produccion',
                    'cantidad' => $cantidadElaborada,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'observacion' => 'Producto terminado de producción ' . $produccion->codigo,
                ]);
            }

            $produccion->update([
                'cantidad_elaborada' => $cantidadElaborada,
                'estado' => 'finalizada',
                'fecha_produccion' => now(),
            ]);

            return $produccion->fresh([
                'receta',
                'producto',
                'detalles.insumo',
                'usuario',
                'movimientosInventario',
            ]);
        });
    }

    /**
     * Eliminar una producción pendiente sin movimientos de inventario.
     */
    public function eliminar(int $produccionId): void
    {
        DB::transaction(function () use ($produccionId) {
            $produccion = Produccion::whereKey($produccionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($produccion->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'produccion' => 'No se puede eliminar la producción '
                        . $produccion->codigo
                        . ' porque está en estado '
                        . $produccion->estado
                        . '. Las producciones procesadas deben conservarse '
                        . 'para mantener el historial de inventario.',
                ]);
            }

            $cantidadMovimientos = $produccion
                ->movimientosInventario()
                ->count();

            if ($cantidadMovimientos > 0) {
                throw ValidationException::withMessages([
                    'produccion' => 'No se puede eliminar la producción '
                        . $produccion->codigo
                        . ' porque está vinculada a '
                        . $cantidadMovimientos
                        . ' movimiento(s) del módulo Inventario. '
                        . 'Debe conservarse para proteger la trazabilidad del stock.',
                ]);
            }

            $producto = Producto::whereKey($produccion->producto_id)
                ->lockForUpdate()
                ->first();

            $otrasPendientes = Produccion::where('producto_id', $produccion->producto_id)
                ->where('estado', 'pendiente')
                ->where('id', '<>', $produccion->id)
                ->exists();

            if (!$otrasPendientes && $producto && (float) $producto->stock_actual < 0) {
                throw ValidationException::withMessages([
                    'produccion' => 'No se puede eliminar esta producción porque es la última pendiente y existen ventas que dejaron el stock negativo. Primero debes finalizar la producción para regularizar el inventario.',
                ]);
            }

            $produccion->delete();
        });
    }
}