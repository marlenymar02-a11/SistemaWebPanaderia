<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Insumo;
use App\Models\MovimientoInventario;
use App\Models\PresentacionInsumo;
use App\Models\UnidadMedida;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class CompraService
{
    /**
     * Registrar una compra pendiente.
     * No modifica el inventario.
     */
    public function crear(array $datos, int $usuarioId): Compra
    {
        return DB::transaction(function () use ($datos, $usuarioId) {
            $compra = Compra::create([
                'codigo' => 'COMP-' . now()->format('YmdHis') . '-' .
                    strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                'proveedor_id' => $datos['proveedor_id'],
                'usuario_id' => $usuarioId,
                'fecha_compra' => $datos['fecha_compra'],
                'tipo_documento' => $datos['tipo_documento'] ?? null,
                'numero_documento' => $datos['numero_documento'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'estado' => 'pendiente',
                'subtotal' => 0,
                'total' => 0,
            ]);

            $this->guardarDetalles($compra, $datos['detalles']);

            return $compra->load(['proveedor', 'detalles.insumo']);
        });
    }

    /**
     * Modificar una compra pendiente.
     */
    public function actualizar(
        Compra $compra,
        array $datos
    ): Compra {
        return DB::transaction(function () use ($compra, $datos) {
            $compra = Compra::whereKey($compra->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($compra->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'compra' => 'Solo se pueden editar compras pendientes.',
                ]);
            }

            if ($compra->pagos()->exists()) {
                throw ValidationException::withMessages([
                    'compra' => 'No se puede editar una compra que tiene pagos registrados. Primero debe resolverse su situación financiera.',
                ]);
            }

            if ($compra->movimientos()->exists()) {
                throw ValidationException::withMessages([
                    'compra' => 'No se puede editar una compra que tiene movimientos de inventario asociados.',
                ]);
            }

            $compra->update([
                'proveedor_id' => $datos['proveedor_id'],
                'fecha_compra' => $datos['fecha_compra'],
                'tipo_documento' => $datos['tipo_documento'] ?? null,
                'numero_documento' => $datos['numero_documento'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $compra->detalles()->delete();

            $this->guardarDetalles($compra, $datos['detalles']);

            return $compra->load(['proveedor', 'detalles.insumo']);
        });
    }

    /**
     * Guardar los detalles y calcular los importes.
     */
    private function guardarDetalles(
        Compra $compra,
        array $detalles
    ): void {
        if (empty($detalles)) {
            throw ValidationException::withMessages([
                'detalles' => 'La compra debe contener al menos un insumo.',
            ]);
        }

        $total = 0;

        foreach ($detalles as $item) {
            $detalle = $this->construirDetalle($item);

            $compra->detalles()->create($detalle);

            $total += $detalle['subtotal'];
        }

        $total = round($total, 2);

        $compra->update([
            'subtotal' => $total,
            'total' => $total,
        ]);
    }

    /**
     * Convertir una presentación comercial a la unidad base del insumo.
     */

    /**
     * Convertir una presentación comercial a la unidad base del insumo.
     */
    private function construirDetalle(array $item): array
    {
        $presentacion = PresentacionInsumo::with([
            'insumo.unidadMedida',
            'unidadMedida',
        ])
            ->where('id', $item['presentacion_id'])
            ->where('insumo_id', $item['insumo_id'])
            ->where('activo', true)
            ->firstOrFail();

        $insumo = $presentacion->insumo;
        $unidadBase = $insumo->unidadMedida;

        if (!$insumo->activo || !$unidadBase) {
            throw ValidationException::withMessages([
                'detalles' => 'El insumo seleccionado no está disponible o no tiene unidad base.',
            ]);
        }

        $cantidad = (float) $item['cantidad_presentaciones'];
        $precio = (float) $item['costo_presentacion'];

        if ($cantidad <= 0 || $precio <= 0) {
            throw ValidationException::withMessages([
                'detalles' => 'La cantidad y el precio de cada presentación deben ser mayores que cero.',
            ]);
        }

        $cantidadBase = $this->convertirCantidad(
            $presentacion,
            $unidadBase,
            $cantidad
        );

        if ($cantidadBase <= 0) {
            throw ValidationException::withMessages([
                'detalles' => 'La conversión de la presentación produjo una cantidad inválida.',
            ]);
        }

        $subtotal = round($cantidad * $precio, 2);
        $costoBase = round($subtotal / $cantidadBase, 4);

        return [
            'insumo_id' => $insumo->id,
            'presentacion_id' => $presentacion->id,
            'presentacion_nombre' => $presentacion->nombre,
            'tipo_contenido' => $presentacion->tipo_contenido,
            'cantidad_presentaciones' => $cantidad,

            'cantidad_contenido' => $presentacion->cantidad_contenido,
            'unidad_medida_id' => $presentacion->unidad_medida_id,
            'unidad_medida_nombre' => $presentacion->unidadMedida?->nombre,
            'unidad_medida_abreviatura' => $presentacion->unidadMedida?->abreviatura,

            'unidades_por_presentacion' => $presentacion->unidades_por_presentacion,

            // Compatibilidad con presentaciones compuestas antiguas.
            'gramos_por_unidad' => $presentacion->gramos_por_unidad,

            'cantidad_base' => round($cantidadBase, 4),
            'costo_presentacion' => round($precio, 4),
            'costo_unitario_base' => $costoBase,
            'subtotal' => $subtotal,
        ];
    }

    /**
     * Realizar conversiones según el tipo de presentación.
     */
    private function convertirCantidad(
        PresentacionInsumo $presentacion,
        UnidadMedida $unidadBase,
        float $cantidadPresentaciones
    ): float {
        $tipo = $presentacion->tipo_contenido;

        if ($tipo === 'unidades') {
            if ($unidadBase->tipo !== 'unidad') {
                throw ValidationException::withMessages([
                    'detalles' => 'La presentación por unidades requiere una unidad base de tipo unidad.',
                ]);
            }

            $unidades = (float) $presentacion->unidades_por_presentacion;

            if ($unidades <= 0) {
                throw ValidationException::withMessages([
                    'detalles' => 'Indica cuántas unidades contiene cada presentación.',
                ]);
            }

            return $cantidadPresentaciones * $unidades;
        }

        if ($tipo === 'medida' || $tipo === 'compuesta') {
            $unidadContenido = $presentacion->unidadMedida;
            $cantidadContenido = (float) $presentacion->cantidad_contenido;

            // Compatibilidad con presentaciones compuestas antiguas
            // que guardaban gramos_por_unidad y no tenían unidad_medida_id.
            if (
                $tipo === 'compuesta' &&
                !$unidadContenido &&
                (float) $presentacion->gramos_por_unidad > 0
            ) {
                $unidadContenido = UnidadMedida::where('tipo', 'peso')
                    ->where('abreviatura', 'g')
                    ->first();

                $cantidadContenido = (float) $presentacion->gramos_por_unidad;
            }

            if (!$unidadContenido || $cantidadContenido <= 0) {
                throw ValidationException::withMessages([
                    'detalles' => 'La presentación debe tener una cantidad y unidad de contenido válidas.',
                ]);
            }

            if (
                $unidadContenido->tipo !== $unidadBase->tipo ||
                $this->unidadRaiz($unidadContenido) !== $this->unidadRaiz($unidadBase)
            ) {
                throw ValidationException::withMessages([
                    'detalles' => 'La unidad de contenido no es compatible con la unidad base del insumo.',
                ]);
            }

            $factorContenido = (float) $unidadContenido->factor_conversion;
            $factorBase = (float) $unidadBase->factor_conversion;

            if ($factorContenido <= 0 || $factorBase <= 0) {
                throw ValidationException::withMessages([
                    'detalles' => 'Los factores de conversión de las unidades deben ser mayores que cero.',
                ]);
            }

            $contenidoConvertido = $cantidadContenido
                * $factorContenido
                / $factorBase;

            if ($tipo === 'medida') {
                return $cantidadPresentaciones * $contenidoConvertido;
            }

            $unidades = (float) $presentacion->unidades_por_presentacion;

            if ($unidades <= 0) {
                throw ValidationException::withMessages([
                    'detalles' => 'Indica cuántas unidades contiene cada presentación compuesta.',
                ]);
            }

            return $cantidadPresentaciones
                * $unidades
                * $contenidoConvertido;
        }

        throw ValidationException::withMessages([
            'detalles' => 'El tipo de presentación seleccionado no es válido.',
        ]);
    }

    /**
     * Obtener el identificador de la unidad principal de conversión.
     */
    private function unidadRaiz(UnidadMedida $unidad): int
    {
        return $unidad->unidad_base_id
            ? (int) $unidad->unidad_base_id
            : (int) $unidad->id;
    }

    /**
     * Confirmar compra y registrar entradas de inventario.
     */
    public function confirmar(Compra $compra): Compra
    {
        return DB::transaction(function () use ($compra) {
            $compra = Compra::whereKey($compra->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($compra->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'compra' => 'Esta compra ya fue confirmada o anulada.',
                ]);
            }

            $detalles = $compra->detalles()->get();

            if ($detalles->isEmpty()) {
                throw ValidationException::withMessages([
                    'compra' => 'No se puede confirmar una compra sin detalles.',
                ]);
            }

            foreach ($detalles as $detalle) {
                $insumo = Insumo::whereKey($detalle->insumo_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$insumo->activo) {
                    throw ValidationException::withMessages([
                        'compra' => "El insumo {$insumo->nombre} está inactivo.",
                    ]);
                }

                $stockAnterior = (float) $insumo->stock_actual;
                $cantidadEntrada = (float) $detalle->cantidad_base;
                $costoAnterior = (float) $insumo->costo_unitario;
                $costoCompra = (float) $detalle->costo_unitario_base;

                $stockNuevo = round(
                    $stockAnterior + $cantidadEntrada,
                    4
                );

                // Cálculo del costo promedio ponderado.
                if ($stockAnterior <= 0) {
                    $nuevoCosto = $costoCompra;
                } else {
                    $nuevoCosto = (
                        ($stockAnterior * $costoAnterior) +
                        ($cantidadEntrada * $costoCompra)
                    ) / $stockNuevo;
                }

                $insumo->update([
                    'stock_actual' => $stockNuevo,
                    'costo_unitario' => round($nuevoCosto, 4),
                ]);

                MovimientoInventario::create([
                    'producto_id' => null,
                    'insumo_id' => $insumo->id,
                    'produccion_id' => null,
                    'compra_id' => $compra->id,
                    'usuario_id' => Auth::id(),
                    'tipo' => 'entrada',
                    'origen' => 'compra',
                    'cantidad' => $cantidadEntrada,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'observacion' => 'Entrada por compra ' . $compra->codigo,
                ]);
            }

            $compra->update([
                'estado' => 'confirmada',
                'confirmada_en' => now(),
            ]);

            return $compra->load([
                'proveedor',
                'detalles.insumo',
                'usuario',
            ]);
        });
    }

    /**
     * Anular una compra pendiente o revertir una confirmada
     * cuando exista stock suficiente.
     */
    public function anular(
        Compra $compra,
        ?string $motivo = null
    ): Compra {
        return DB::transaction(function () use ($compra, $motivo) {
            $compra = Compra::whereKey($compra->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($compra->estado === 'anulada') {
                throw ValidationException::withMessages([
                    'compra' => 'Esta compra ya está anulada.',
                ]);
            }

            if ($compra->pagos()->exists()) {
                throw ValidationException::withMessages([
                    'compra' => 'No se puede anular esta compra porque tiene pagos registrados. Primero debe resolverse su situación financiera.',
                ]);
            }

            if (!in_array($compra->estado, ['pendiente', 'confirmada'], true)) {
                throw ValidationException::withMessages([
                    'compra' => 'El estado actual de la compra no permite anularla.',
                ]);
            }

            // Una compra pendiente no ha afectado el inventario.
            if ($compra->estado === 'confirmada') {
                foreach ($compra->detalles as $detalle) {
                    $insumo = Insumo::whereKey($detalle->insumo_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $stockAnterior = (float) $insumo->stock_actual;
                    $cantidadSalida = (float) $detalle->cantidad_base;

                    if ($stockAnterior < $cantidadSalida) {
                        throw ValidationException::withMessages([
                            'compra' => "No se puede anular la compra. El stock disponible de {$insumo->nombre} es insuficiente para revertir esta entrada.",
                        ]);
                    }

                    $stockNuevo = round(
                        $stockAnterior - $cantidadSalida,
                        4
                    );

                    $insumo->update([
                        'stock_actual' => $stockNuevo,
                    ]);

                    MovimientoInventario::create([
                        'producto_id' => null,
                        'insumo_id' => $insumo->id,
                        'produccion_id' => null,
                        'compra_id' => $compra->id,
                        'usuario_id' => Auth::id(),
                        'tipo' => 'salida',
                        'origen' => 'anulacion_compra',
                        'cantidad' => $cantidadSalida,
                        'stock_anterior' => $stockAnterior,
                        'stock_nuevo' => $stockNuevo,
                        'observacion' => 'Reversión de compra ' . $compra->codigo,
                    ]);
                }
            }

            $compra->update([
                'estado' => 'anulada',
                'anulada_en' => now(),
                'motivo_anulacion' => $motivo,
            ]);

            return $compra->load([
                'proveedor',
                'detalles.insumo',
                'usuario',
            ]);
        });
    }
}
