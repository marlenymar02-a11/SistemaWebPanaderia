<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Caja;
use App\Models\PagoPedido;
use App\Models\MovimientoCaja;
use App\Models\MedioPago;
use App\Models\ConfiguracionPedido;
use App\Models\User;
use App\Models\Producto;
use App\Notifications\NotificacionSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\CajaService;

class PedidoAdminController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('pagos')
            ->latest()
            ->paginate(15);

        return view('pedidos.index', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['detalles', 'pagos.medioPago', 'repartidor', 'entregadoPor']);

        $repartidores = collect();

        if ($pedido->tipo_entrega === 'delivery') {
            $repartidoresOcupados = Pedido::where('tipo_entrega', 'delivery')
                ->where('estado_entrega', 'en_camino')
                ->whereNotNull('repartidor_id')
                ->pluck('repartidor_id')
                ->all();

            $repartidores = User::role('repartidor')
                ->where('activo', true)
                ->orderBy('name')
                ->get();

            // Permitir que el administrador se asigne pedidos a su propia cuenta.
            $usuarioActual = auth()->user();

            if (
                $usuarioActual->hasRole('administrador')
                && $usuarioActual->activo
            ) {
                $repartidores->push($usuarioActual);
                $repartidores = $repartidores->sortBy('name')->values();
            }

            $repartidores->each(function ($repartidor) use ($repartidoresOcupados) {
                $repartidor->tiene_entrega_en_curso = in_array(
                    $repartidor->id,
                    $repartidoresOcupados
                );
            });
        }

        $configuracion = ConfiguracionPedido::first();

        $permitirEfectivo = $configuracion?->permitir_efectivo ?? true;
        $permitirYape = $configuracion?->permitir_yape ?? true;

        $mediosPago = MedioPago::where('activo', true)
            ->orderBy('nombre')
            ->get()
            ->filter(function ($medio) use ($permitirEfectivo, $permitirYape) {
                return ($medio->nombre === 'Efectivo' && $permitirEfectivo)
                    || ($medio->nombre === 'Yape' && $permitirYape);
            })
            ->values();

        $pagado = (float) $pedido->pagos()
            ->where('estado', 'confirmado')
            ->sum('monto');

        $yapePendiente = (float) $pedido->pagos()
            ->where('tipo_pago', 'Yape')
            ->where('estado', 'pendiente')
            ->whereNotNull('comprobante_archivo')
            ->sum('monto');

        $saldoDisponibleRegistro = round(
            max(0, (float) $pedido->total - $pagado - $yapePendiente),
            2
        );

        return view('pedidos.show', compact(
            'pedido',
            'mediosPago',
            'saldoDisponibleRegistro',
            'repartidores'
        ));
    }


    public function confirmarPedido(Pedido $pedido)
    {
        $confirmado = DB::transaction(function () use ($pedido) {
            $pedidoBloqueado = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pedidoBloqueado->estado_pedido !== 'pendiente') {
                return 'revisado';
            }

            $montoPagado = round(
                (float) $pedidoBloqueado->pagos()
                    ->where('estado', 'confirmado')
                    ->sum('monto'),
                2
            );

            $adelantoRequerido = round(
                (float) $pedidoBloqueado->adelanto_requerido,
                2
            );

            if ($montoPagado < $adelantoRequerido) {
                return 'adelanto_insuficiente';
            }

            $pedidoBloqueado->update([
                'estado_pedido' => 'confirmado',
            ]);

            return 'confirmado';
        });

        if ($confirmado === 'confirmado') {
            $pedidoNotificacion = $pedido->fresh(['cliente.user']);

            $pedidoNotificacion?->cliente?->user?->notify(
                new NotificacionSistema(
                    'Pedido confirmado',
                    'Tu pedido ' . $pedido->codigo . ' ha sido confirmado por la panadería.',
                    (int) $pedido->id,
                    $pedido->codigo,
                    'pedido_confirmado'
                )
            );
        }

        if ($confirmado === 'revisado') {
            return back()->with(
                'error',
                'Este pedido ya fue revisado o confirmado.'
            );
        }

        if ($confirmado === 'adelanto_insuficiente') {
            return back()->with(
                'error',
                'No se puede confirmar el pedido. El cliente todavía no ha completado el adelanto obligatorio.'
            );
        }

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with('success', 'Pedido confirmado correctamente.');
    }


    private function recalcularPago(Pedido $pedido): void
    {
        $montoPagado = round(
            (float) $pedido->pagos()
                ->where('estado', 'confirmado')
                ->sum('monto'),
            2
        );

        $total = round((float) $pedido->total, 2);
        if ($montoPagado > $total) {
            throw new \RuntimeException('Los pagos confirmados superan el total del pedido.');
        }
        $saldo = round(max(0, $total - $montoPagado), 2);

        if ($saldo <= 0) {
            $estado = 'pagado';
        } elseif ($montoPagado > 0) {
            $estado = 'parcial';
        } else {
            $hayRechazados = $pedido->pagos()
                ->where('estado', 'rechazado')
                ->exists();

            $estado = $hayRechazados ? 'rechazado' : 'pendiente';
        }

        $pedido->update([
            'monto_pagado' => $montoPagado,
            'saldo_pendiente' => $saldo,
            'estado_pago' => $estado,
        ]);
    }

    

public function comprobante(Pedido $pedido, PagoPedido $pago)
{
    abort_unless((int) $pago->pedido_id === (int) $pedido->id, 404);
    abort_unless($pago->comprobante_archivo, 404);

    $disco = Storage::disk('local');

    abort_unless(
        $disco->exists($pago->comprobante_archivo),
        404
    );

    $rutaArchivo = $disco->path($pago->comprobante_archivo);
    $mime = $disco->mimeType($pago->comprobante_archivo)
        ?: 'application/octet-stream';

    // Los PDF se entregan sin modificar.
    if ($mime === 'application/pdf') {
        return response()->file($rutaArchivo, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($rutaArchivo) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Normalizar las imágenes para mejorar su compatibilidad
    // con los navegadores.
    if (str_starts_with($mime, 'image/')) {
        $contenido = $disco->get($pago->comprobante_archivo);
        $imagen = @imagecreatefromstring($contenido);

        abort_unless($imagen !== false, 422, 'No se pudo procesar el comprobante.');

        ob_start();
        $generado = imagejpeg($imagen, null, 90);
        $jpeg = ob_get_clean();

        imagedestroy($imagen);

        abort_unless($generado && $jpeg !== false, 500);

        return response($jpeg, 200, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'inline; filename="' . pathinfo($rutaArchivo, PATHINFO_FILENAME) . '.jpg"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store',
        ]);
    }

    return response()->file($rutaArchivo, [
        'Content-Type' => $mime,
        'Content-Disposition' => 'inline; filename="' . basename($rutaArchivo) . '"',
        'X-Content-Type-Options' => 'nosniff',
    ]);
}



    public function confirmar(Pedido $pedido, PagoPedido $pago)
    {
        abort_unless((int) $pago->pedido_id === (int) $pedido->id, 404);
        abort_unless($pago->tipo_pago === 'Yape', 422);

        if (!$pago->comprobante_archivo) {
            return back()->with('error', 'Este pago no tiene comprobante adjunto.');
        }

        if (!Storage::disk('local')->exists($pago->comprobante_archivo)) {
            return back()->with('error', 'No se encuentra el archivo del comprobante.');
        }

        $resultado = DB::transaction(function () use ($pedido, $pago) {
            $pedidoBloqueado = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pagoBloqueado = PagoPedido::whereKey($pago->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $pagoBloqueado->pedido_id !== (int) $pedidoBloqueado->id) {
                abort(404);
            }

            if ($pagoBloqueado->estado !== 'pendiente') {
                abort(422, 'Este pago ya fue revisado.');
            }

            if ($pagoBloqueado->movimientoCaja()->exists()) {
                abort(422, 'Este pago ya tiene un movimiento registrado en caja.');
            }

            $totalConfirmado = (float) $pedidoBloqueado->pagos()
                ->where('estado', 'confirmado')
                ->sum('monto');

            $nuevoTotal = round(
                $totalConfirmado + (float) $pagoBloqueado->monto,
                2
            );

            if ($nuevoTotal > (float) $pedidoBloqueado->total) {
                return ['ok' => false, 'motivo' => 'saldo'];
            }

            $caja = Caja::whereDate('fecha', today())
                ->where('estado', 'abierta')
                ->lockForUpdate()
                ->first();

            if (!$caja) {
                return ['ok' => false, 'motivo' => 'caja'];
            }

            $pagoBloqueado->update([
                'estado' => 'confirmado',
                'pagado_en' => now(),
            ]);

            MovimientoCaja::create([
                'caja_id' => $caja->id,
                'venta_id' => null,
                'pago_pedido_id' => $pagoBloqueado->id,
                'usuario_id' => auth()->id(),
                'tipo' => 'ingreso',
                'concepto' => 'Pago de pedido ' . $pedidoBloqueado->codigo . ' - Yape',
                'monto' => $pagoBloqueado->monto,
                'medio' => 'Yape',
                'observacion' => 'Pago Yape verificado y confirmado por el administrador.',
            ]);

            app(CajaService::class)->recalcular($caja);

            $this->recalcularPago($pedidoBloqueado);

            return ['ok' => true];
        });

        if (!$resultado['ok']) {
            if ($resultado['motivo'] === 'caja') {
                return back()->with(
                    'error',
                    'No se puede confirmar el pago Yape porque no hay una caja abierta hoy. Abre la caja antes de confirmar el pago.'
                );
            }

            return back()->with(
                'error',
                'No se puede confirmar este pago porque supera el saldo del pedido.'
            );
        }

        $pedidoNotificacion = $pedido->fresh(['cliente.user']);

        $pedidoNotificacion?->cliente?->user?->notify(
            new NotificacionSistema(
                'Pago confirmado',
                'Tu pago de S/ ' . number_format((float) $pago->monto, 2) .
                    ' para el pedido ' . $pedido->codigo . ' fue confirmado.',
                (int) $pedido->id,
                $pedido->codigo,
                'pago_confirmado'
            )
        );

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with(
                'success',
                'Pago Yape confirmado y registrado en caja. El saldo del pedido fue actualizado.'
            );
    }
    public function rechazar(
        Request $request,
        Pedido $pedido,
        PagoPedido $pago
    ) {
        $datos = $request->validate([
            'observacion' => ['required', 'string', 'max:1000'],
        ]);

        abort_unless((int) $pago->pedido_id === (int) $pedido->id, 404);
        abort_unless($pago->tipo_pago === 'Yape', 422);

        DB::transaction(function () use ($pedido, $pago, $datos) {
            $pedidoBloqueado = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pagoBloqueado = PagoPedido::whereKey($pago->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $pagoBloqueado->pedido_id !== (int) $pedidoBloqueado->id) {
                abort(404);
            }

            if ($pagoBloqueado->estado !== 'pendiente') {
                abort(422, 'Este pago ya fue revisado.');
            }

            $pagoBloqueado->update([
                'estado' => 'rechazado',
                'observacion' => $datos['observacion'],
            ]);

            $this->recalcularPago($pedidoBloqueado);
        });

        $pedidoNotificacion = $pedido->fresh(['cliente.user']);

        $pedidoNotificacion?->cliente?->user?->notify(
            new NotificacionSistema(
                'Pago rechazado',
                'Tu pago para el pedido ' . $pedido->codigo .
                    ' fue rechazado. Motivo: ' . $datos['observacion'],
                (int) $pedido->id,
                $pedido->codigo,
                'pago_rechazado'
            )
        );

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with('success', 'El pago fue rechazado y el saldo fue recalculado.');
    }

    public function registrarPago(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'medio_pago_id' => ['required', 'integer', 'exists:medios_pago,id'],
            'monto' => ['required', 'numeric', 'gt:0'],
            'referencia' => ['nullable', 'string', 'max:100'],
            'comprobante' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $configuracion = ConfiguracionPedido::first();

        $permitirParciales = $configuracion?->permitir_pagos_parciales ?? true;
        $permitirEfectivo = $configuracion?->permitir_efectivo ?? true;
        $permitirYape = $configuracion?->permitir_yape ?? true;

        $medio = MedioPago::where('activo', true)
            ->findOrFail($datos['medio_pago_id']);

        if ($medio->nombre === 'Efectivo' && !$permitirEfectivo) {
            return back()->with('error', 'Los pagos en efectivo estan deshabilitados.');
        }

        if ($medio->nombre === 'Yape' && !$permitirYape) {
            return back()->with('error', 'Los pagos por Yape estan deshabilitados.');
        }

        if (!in_array($medio->nombre, ['Efectivo', 'Yape'], true)) {
            return back()->with('error', 'El medio de pago seleccionado no esta habilitado.');
        }

        if ($medio->nombre === 'Yape' && !$request->hasFile('comprobante')) {
            return back()->withErrors([
                'comprobante' => 'Adjunta el comprobante de Yape.',
            ])->withInput();
        }

        $rutaComprobante = $request->file('comprobante')
            ? $request->file('comprobante')->store('comprobantes-pedidos', 'local')
            : null;

        try {
            $resultado = DB::transaction(function () use (
                $pedido,
                $datos,
                $medio,
                $rutaComprobante,
                $permitirParciales
            ) {
                $pedidoBloqueado = Pedido::whereKey($pedido->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pagado = (float) $pedidoBloqueado->pagos()
                    ->where('estado', 'confirmado')
                    ->sum('monto');

                $pendienteVerificacion = (float) $pedidoBloqueado->pagos()
                    ->where('tipo_pago', 'Yape')
                    ->where('estado', 'pendiente')
                    ->whereNotNull('comprobante_archivo')
                    ->sum('monto');

                $saldoDisponible = round(
                    (float) $pedidoBloqueado->total
                    - $pagado
                    - $pendienteVerificacion,
                    2
                );

                $monto = round((float) $datos['monto'], 2);

                if ($saldoDisponible <= 0 || $monto > $saldoDisponible) {
                    return ['ok' => false, 'motivo' => 'saldo'];
                }

                if (!$permitirParciales && $monto < $saldoDisponible) {
                    return ['ok' => false, 'motivo' => 'parcial'];
                }

                $esEfectivo = $medio->nombre === 'Efectivo';
                $caja = null;

                if ($esEfectivo) {
                    $caja = Caja::whereDate('fecha', today())
                        ->where('estado', 'abierta')
                        ->lockForUpdate()
                        ->first();

                    if (!$caja) {
                        return ['ok' => false, 'motivo' => 'caja'];
                    }
                }

                $pagoCreado = PagoPedido::create([
                    'pedido_id' => $pedidoBloqueado->id,
                    'medio_pago_id' => $medio->id,
                    'tipo_pago' => $medio->nombre,
                    'monto' => $monto,
                    'estado' => $esEfectivo ? 'confirmado' : 'pendiente',
                    'comprobante_archivo' => $rutaComprobante,
                    'referencia' => $datos['referencia'] ?? null,
                    'pagado_en' => $esEfectivo ? now() : null,
                    'observacion' => $esEfectivo
                        ? 'Efectivo recibido y registrado por el administrador.'
                        : 'Pendiente de verificacion del comprobante Yape.',
                ]);

                if ($esEfectivo) {
                    MovimientoCaja::create([
                        'caja_id' => $caja->id,
                        'venta_id' => null,
                        'pago_pedido_id' => $pagoCreado->id,
                        'usuario_id' => auth()->id(),
                        'tipo' => 'ingreso',
                        'concepto' => 'Pago de pedido ' . $pedidoBloqueado->codigo . ' - Efectivo',
                        'monto' => $pagoCreado->monto,
                        'medio' => 'Efectivo',
                        'observacion' => 'Efectivo recibido y registrado por el administrador.',
                    ]);

                    app(CajaService::class)->recalcular($caja);
                }

                $this->recalcularPago($pedidoBloqueado);

                return ['ok' => true];
            });
        } catch (\Throwable $e) {
            if ($rutaComprobante) {
                Storage::disk('local')->delete($rutaComprobante);
            }

            throw $e;
        }

        if (!$resultado['ok']) {
            if ($rutaComprobante) {
                Storage::disk('local')->delete($rutaComprobante);
            }

            if ($resultado['motivo'] === 'caja') {
                return back()->with(
                    'error',
                    'No se puede registrar el cobro en efectivo porque no hay una caja abierta hoy. Abre la caja antes de registrar el pago.'
                )->withInput();
            }

            if ($resultado['motivo'] === 'parcial') {
                return back()->with(
                    'error',
                    'La configuracion exige cancelar todo el saldo disponible en un solo pago.'
                )->withInput();
            }

            return back()->with(
                'error',
                'El importe supera el saldo disponible, considerando los pagos pendientes.'
            )->withInput();
        }

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with(
                'success',
                $medio->nombre === 'Efectivo'
                    ? 'Efectivo recibido y registrado en caja. El saldo fue actualizado.'
                    : 'Abono Yape registrado. Falta verificar el comprobante.'
            );
    }
    public function asignarRepartidor(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'repartidor_id' => ['required', 'integer', 'exists:users,id'],
            'hora_entrega_acordada' => ['nullable', 'date_format:H:i'],
        ]);

        $resultado = DB::transaction(function () use ($datos, $pedido) {
            $pedidoBloqueado = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $pedidoBloqueado->tipo_entrega !== 'delivery' ||
                $pedidoBloqueado->estado_pedido !== 'confirmado'
            ) {
                return [
                    'error' => 'Solo se pueden asignar repartidores a pedidos delivery confirmados.',
                ];
            }

            $repartidor = User::where('activo', true)
                ->whereKey($datos['repartidor_id'])
                ->lockForUpdate()
                ->first();

            $esRepartidorValido = $repartidor
                && (
                    $repartidor->hasRole('repartidor')
                    || (
                        $repartidor->hasRole('administrador')
                        && (int) $repartidor->id === (int) auth()->id()
                    )
                );

            if (!$esRepartidorValido) {
                return [
                    'error' => 'Selecciona un repartidor activo o tu propia cuenta administradora.',
                ];
            }

            if (!$repartidor) {
                return [
                    'error' => 'El usuario seleccionado no es un repartidor activo.',
                ];
            }

            $esNuevoRepartidor =
                (int) $pedidoBloqueado->repartidor_id !== (int) $repartidor->id;

            $pedidoBloqueado->repartidor_id = $repartidor->id;

            if (!empty($datos['hora_entrega_acordada'])) {
                $pedidoBloqueado->hora_entrega_acordada =
                    $datos['hora_entrega_acordada'];
            }

            $pedidoBloqueado->save();

            return [
                'pedido' => $pedidoBloqueado->fresh(['repartidor']),
                'repartidor' => $esNuevoRepartidor ? $repartidor : null,
            ];
        });

        if (isset($resultado['error'])) {
            return back()->with('error', $resultado['error']);
        }

        if ($resultado['repartidor']) {
            $resultado['repartidor']->notify(
                new \App\Notifications\PedidoAsignadoNotification(
                    $resultado['pedido']
                )
            );
        }

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with('success', 'Repartidor asignado correctamente.');
    }

    public function actualizarEstadoEntrega(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'estado_entrega' => [
                'required',
                'in:listo_despacho,entregado',
            ],
        ]);

        $usuarioId = auth()->id();

        $resultado = DB::transaction(function () use ($datos, $pedido, $usuarioId) {
            $pedidoBloqueado = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !in_array($pedidoBloqueado->tipo_entrega, ['delivery', 'recojo'], true) ||
                $pedidoBloqueado->estado_pedido !== 'confirmado'
            ) {
                return [
                    'error' => 'Solo se puede actualizar un pedido de recojo o delivery que esté confirmado.',
                ];
            }

            $actual = $pedidoBloqueado->estado_entrega;
            $nuevo = $datos['estado_entrega'];

            if ($actual === $nuevo) {
                return ['error' => null];
            }

            if ($nuevo === 'entregado' && $pedidoBloqueado->tipo_entrega !== 'recojo') {
                return [
                    'error' => 'Los pedidos delivery deben confirmarse desde el flujo del repartidor.',
                ];
            }

            $transiciones = [
                'pendiente_preparacion' => ['listo_despacho'],
                'listo_despacho' => $pedidoBloqueado->tipo_entrega === 'recojo'
                    ? ['entregado']
                    : [],
                'en_camino' => [],
                'entregado' => [],
            ];

            if (!in_array($nuevo, $transiciones[$actual] ?? [], true)) {
                return [
                    'error' => 'La transición de estado solicitada no está permitida.',
                ];
            }

            // El stock se descuenta únicamente al preparar y dejar listo el pedido.
            if ($nuevo === 'listo_despacho') {
                $yaDescontado = DB::table('movimientos_inventario')
                    ->where('pedido_id', $pedidoBloqueado->id)
                    ->where('origen', 'pedido')
                    ->exists();

                if ($yaDescontado) {
                    return [
                        'error' => 'Este pedido ya tiene un descuento de inventario registrado.',
                    ];
                }

                // Agrupar productos repetidos y sumar sus cantidades.
                $detalles = DB::table('pedido_detalles')
                    ->select('producto_id')
                    ->selectRaw('SUM(cantidad) as cantidad')
                    ->where('pedido_id', $pedidoBloqueado->id)
                    ->groupBy('producto_id')
                    ->orderBy('producto_id')
                    ->get();

                if ($detalles->isEmpty()) {
                    return [
                        'error' => 'El pedido no tiene productos registrados.',
                    ];
                }

                // Bloquear los productos para evitar descuentos simultáneos incorrectos.
                $productos = Producto::whereIn('id', $detalles->pluck('producto_id'))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Primero comprobar TODO el stock. Todavía no se descuenta nada.
                foreach ($detalles as $detalle) {
                    $producto = $productos->get($detalle->producto_id);
                    $cantidad = (float) $detalle->cantidad;

                    if (!$producto) {
                        return [
                            'error' => 'No se encontró uno de los productos del pedido.',
                        ];
                    }

                    if ((float) $producto->stock_actual < $cantidad) {
                        return [
                            'error' => 'Stock insuficiente de ' . $producto->nombre .
                                '. Disponible: ' . $producto->stock_actual .
                                ', necesario: ' . $cantidad . '.',
                        ];
                    }
                }

                // Si todo alcanza, descontar y registrar cada movimiento.
                foreach ($detalles as $detalle) {
                    $producto = $productos->get($detalle->producto_id);
                    $cantidad = (float) $detalle->cantidad;
                    $stockAnterior = (float) $producto->stock_actual;
                    $stockNuevo = $stockAnterior - $cantidad;

                    $producto->stock_actual = $stockNuevo;
                    $producto->save();

                    DB::table('movimientos_inventario')->insert([
                        'pedido_id' => $pedidoBloqueado->id,
                        'producto_id' => $producto->id,
                        'usuario_id' => $usuarioId,
                        'tipo' => 'salida',
                        'origen' => 'pedido',
                        'cantidad' => $cantidad,
                        'stock_anterior' => $stockAnterior,
                        'stock_nuevo' => $stockNuevo,
                        'observacion' => 'Pedido ' . $pedidoBloqueado->codigo,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $pedidoBloqueado->estado_entrega = $nuevo;

            if ($nuevo === 'entregado') {
                $pedidoBloqueado->entregado_en = now();
                $pedidoBloqueado->entregado_por_id = $usuarioId;
            }

            $pedidoBloqueado->save();

            return ['error' => null];
        });

        if ($resultado['error']) {
            return back()->with('error', $resultado['error']);
        }

        if ($pedido->estado_entrega !== $datos['estado_entrega']) {
            $pedidoNotificacion = $pedido->fresh(['cliente.user']);

            $tituloEntrega = $datos['estado_entrega'] === 'entregado'
                ? 'Pedido entregado'
                : 'Pedido listo para despacho';

            $mensajeEntrega = $datos['estado_entrega'] === 'entregado'
                ? 'Tu pedido ' . $pedido->codigo . ' fue marcado como entregado.'
                : 'Tu pedido ' . $pedido->codigo . ' está listo para despacho o recojo.';

            $pedidoNotificacion?->cliente?->user?->notify(
                new NotificacionSistema(
                    $tituloEntrega,
                    $mensajeEntrega,
                    (int) $pedido->id,
                    $pedido->codigo,
                    'entrega'
                )
            );
        }

        $mensaje = $datos['estado_entrega'] === 'entregado'
            ? 'Pedido marcado como entregado correctamente.'
            : 'Pedido listo. El inventario se descontó correctamente.';

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with('success', $mensaje);
    }
}