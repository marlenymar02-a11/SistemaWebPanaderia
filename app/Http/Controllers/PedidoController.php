<?php

namespace App\Http\Controllers;

use App\Models\MedioPago;
use App\Models\ConfiguracionPago;
use App\Models\ConfiguracionPedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Notifications\NotificacionSistema;
use App\Support\TelefonoInternacional;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PedidoController extends Controller
{
    /**
     * Guarda comprobantes de pago.
     * Normaliza imágenes a JPEG y conserva los PDF originales.
     */
    private function guardarComprobante(UploadedFile $archivo): string
    {
        $mime = $archivo->getMimeType();

        if ($mime === 'application/pdf') {
            $ruta = $archivo->store('comprobantes-pedidos', 'local');

            if (!$ruta) {
                throw new \RuntimeException('No se pudo guardar el PDF.');
            }

            return $ruta;
        }

        $contenidoOriginal = file_get_contents($archivo->getRealPath());

        if ($contenidoOriginal === false) {
            throw new \RuntimeException('No se pudo leer la imagen adjunta.');
        }

        $imagen = @imagecreatefromstring($contenidoOriginal);

        if ($imagen === false) {
            throw new \RuntimeException('No se pudo procesar la imagen adjunta.');
        }

        $ancho = imagesx($imagen);
        $alto = imagesy($imagen);

        $jpeg = imagecreatetruecolor($ancho, $alto);

        if ($jpeg === false) {
            imagedestroy($imagen);
            throw new \RuntimeException('No se pudo preparar la imagen.');
        }

        try {
            $blanco = imagecolorallocate($jpeg, 255, 255, 255);
            imagefill($jpeg, 0, 0, $blanco);

            imagecopy(
                $jpeg,
                $imagen,
                0,
                0,
                0,
                0,
                $ancho,
                $alto
            );

            ob_start();
            $resultado = imagejpeg($jpeg, null, 90);
            $contenidoJpeg = ob_get_contents();
            ob_end_clean();

        } finally {
            imagedestroy($imagen);
            imagedestroy($jpeg);
        }

        if (!$resultado || !$contenidoJpeg) {
            throw new \RuntimeException('No se pudo normalizar el comprobante.');
        }

        $ruta = 'comprobantes-pedidos/' . Str::uuid() . '.jpg';

        if (!Storage::disk('local')->put($ruta, $contenidoJpeg)) {
            throw new \RuntimeException('No se pudo guardar el comprobante normalizado.');
        }

        return $ruta;
    }

    private function obtenerItems()
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return [[], 0];
        }

        $productos = Producto::with('unidadMedida')
            ->whereIn('id', array_keys($carrito))
            ->where('activo', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($carrito as $id => $datos) {
            if (!isset($productos[$id])) {
                continue;
            }

            $producto = $productos[$id];

            if (!is_array($datos)) {
                $datos = ['cantidad' => (int) $datos];
            }

            $cantidad = max(1, (int) ($datos['cantidad'] ?? 1));
            $presentacion = (float) $producto->cantidad_presentacion;
            $precioPresentacion = (float) $producto->precio_presentacion;

            if ($presentacion <= 0 || $precioPresentacion <= 0) {
                continue;
            }

            $precioUnidad = round($precioPresentacion / $presentacion, 4);
            $subtotal = round($precioUnidad * $cantidad, 2);

            $items[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnidad,
                'subtotal' => $subtotal,
                'unidad' => $producto->unidadMedida?->abreviatura
                    ?? $producto->unidadMedida?->nombre
                    ?? 'unidad',
            ];

            $total += $subtotal;
        }

        return [$items, round($total, 2)];
    }

    public function checkout(Request $request)
    {
        $configuracionPedido = ConfiguracionPedido::first();

        if (!($configuracionPedido?->pedidos_activos ?? true)) {
            return redirect()->route('catalogo')
                ->with('error', 'Por el momento no estamos recibiendo nuevos pedidos.');
        }

        [$items, $total] = $this->obtenerItems();

        if (empty($items)) {
            return redirect()->route('carrito.index')
                ->with('error', 'Tu carrito está vacío o contiene productos no disponibles.');
        }

        $usuario = $request->user();
        $cliente = $usuario->cliente;

        if (!$cliente) {
            $cliente = $usuario->cliente()->create();
        }

        $configuracionPedido = ConfiguracionPedido::first();

        $deliveryActivo = (bool) ($configuracionPedido?->delivery_activo ?? true);
        $costoDelivery = (float) ($configuracionPedido?->costo_delivery ?? 3.00);

        $maximoSinAdelanto = (float) (
            $configuracionPedido?->maximo_sin_adelanto ?? 20
        );

        $porcentajeAdelanto = (float) (
            $configuracionPedido?->porcentaje_adelanto ?? 50
        );

        $configuracionYape = ConfiguracionPago::first();

        $yapeDisponible = (bool) (
            ($configuracionPedido?->permitir_yape ?? true) &&
            $configuracionYape &&
            $configuracionYape->activo &&
            (
                !empty($configuracionYape->numero_yape) ||
                !empty($configuracionYape->qr_path)
            ) &&
            MedioPago::where('nombre', 'Yape')
                ->where('activo', true)
                ->exists()
        );

        $efectivoDisponible = (bool) (
            ($configuracionPedido?->permitir_efectivo ?? true) &&
            MedioPago::where('nombre', 'Efectivo')
                ->where('activo', true)
                ->exists()
        );

        $horariosRecojo = $configuracionPedido?->horario_recojo ?? [];
        $horariosDelivery = $configuracionPedido?->horario_delivery ?? [];

        return view('publico.checkout', compact(
            'items',
            'total',
            'cliente',
            'usuario',
            'configuracionYape',
            'yapeDisponible',
            'efectivoDisponible',
            'deliveryActivo',
            'costoDelivery',
            'maximoSinAdelanto',
            'porcentajeAdelanto',
            'horariosRecojo',
            'horariosDelivery'
        ));
    }
    public function misPedidos(Request $request)
    {
        $cliente = $request->user()->cliente;

        if (!$cliente) {
            $pedidos = Pedido::whereRaw('1 = 0')->paginate(10);

            return view('publico.mis-pedidos', compact('pedidos'));
        }

        $pedidos = Pedido::where('cliente_id', $cliente->id)
            ->latest()
            ->paginate(10);

        return view('publico.mis-pedidos', compact('pedidos'));
    }

    public function detalleCliente(Request $request, Pedido $pedido)
    {
        $cliente = $request->user()->cliente;

        abort_unless(
            $cliente && (int) $pedido->cliente_id === (int) $cliente->id,
            404
        );

        $pedido->load('detalles', 'pagos.medioPago');

        $totalPagadoConfirmado = round(
            (float) $pedido->pagos
                ->where('estado', 'confirmado')
                ->sum('monto'),
            2
        );

        $saldoPendiente = round(
            max(0, (float) $pedido->total - $totalPagadoConfirmado),
            2
        );

        $configuracionPedido = ConfiguracionPedido::first();
        $configuracionYape = ConfiguracionPago::first();

        $medioYape = MedioPago::where('nombre', 'Yape')
            ->where('activo', true)
            ->first();

        $ultimoPagoYapeRechazado = $pedido->pagos
            ->where('tipo_pago', 'Yape')
            ->where('estado', 'rechazado')
            ->sortByDesc('id')
            ->first();

        $pagoYapePendiente = $pedido->pagos
            ->where('tipo_pago', 'Yape')
            ->where('estado', 'pendiente')
            ->whereNotNull('comprobante_archivo')
            ->isNotEmpty();

        $yapeDisponible = (bool) (
            ($configuracionPedido?->permitir_yape ?? true) &&
            $configuracionYape &&
            $configuracionYape->activo &&
            (
                !empty($configuracionYape->numero_yape) ||
                !empty($configuracionYape->qr_path)
            ) &&
            $medioYape
        );

        $puedeReintentarPago = (
            $saldoPendiente > 0 &&
            $ultimoPagoYapeRechazado !== null &&
            !$pagoYapePendiente &&
            $yapeDisponible
        );

        return view('publico.mi-pedido', compact(
            'pedido',
            'saldoPendiente',
            'totalPagadoConfirmado',
            'configuracionYape',
            'ultimoPagoYapeRechazado',
            'pagoYapePendiente',

            'puedeReintentarPago'
        ));
    }

    public function descargarComprobante(Request $request, Pedido $pedido)
    {
        $cliente = $request->user()->cliente;

        abort_unless(
            $cliente && (int) $pedido->cliente_id === (int) $cliente->id,
            404
        );

        $pedido->load(['detalles', 'pagos.medioPago']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'publico.comprobante-pedido',
            compact('pedido')
        )->setPaper('a4');

        return $pdf->download(
            'Comprobante-' . $pedido->codigo . '.pdf'
        );
    }
        public function store(Request $request)
    {
        $configuracionPedido = ConfiguracionPedido::first();

        if (!($configuracionPedido?->pedidos_activos ?? true)) {
            return redirect()->route('catalogo')
                ->with('error', 'Por el momento no estamos recibiendo nuevos pedidos.');
        }

        [$items, $subtotal] = $this->obtenerItems();

        if (empty($items)) {
            return redirect()->route('carrito.index')
                ->with('error', 'Tu carrito está vacío o contiene productos no disponibles.');
        }

        $usuario = $request->user();
        $cliente = $usuario->cliente;

        if (!$cliente) {
            $cliente = $usuario->cliente()->create();
        }

        $configuracionPedido = ConfiguracionPedido::first();

        $configuracionYape = ConfiguracionPago::first();

        $yapeDisponible = (bool) (
            ($configuracionPedido?->permitir_yape ?? true) &&
            $configuracionYape &&
            $configuracionYape->activo &&
            (
                !empty($configuracionYape->numero_yape) ||
                !empty($configuracionYape->qr_path)
            ) &&
            MedioPago::where('nombre', 'Yape')->where('activo', true)->exists()
        );

        $efectivoDisponible = (bool) (
            ($configuracionPedido?->permitir_efectivo ?? true) &&
            MedioPago::where('nombre', 'Efectivo')->where('activo', true)->exists()
        );

        $celularPendiente = empty(trim((string) $cliente->celular));

        $datos = $request->validate([
            'cliente_celular' => [
                $celularPendiente ? 'required' : 'nullable',
                'string',
                'max:30',
            ],
            'fecha_entrega' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'hora_entrega_solicitada' => [
                'required',
                'date_format:H:i',
            ],
            'tipo_entrega' => ['required', 'in:recojo,delivery'],
            'direccion_entrega' => ['nullable', 'string', 'max:500'],
            'modalidad_pago' => ['required', 'in:Yape,Efectivo'],
            'monto_pago' => ['nullable', 'numeric', 'gt:0'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
            'comprobante' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
        ]);

        $deliveryActivo = (bool) ($configuracionPedido?->delivery_activo ?? true);

        if ($datos['tipo_entrega'] === 'delivery' && !$deliveryActivo) {
            return back()->withErrors([
                'tipo_entrega' => 'El servicio de Delivery no está disponible actualmente. Selecciona recojo en panadería.',
            ])->withInput();
        }

        // Validar el horario de entrega según el día y modalidad.
        $fechaEntrega = Carbon::parse($datos['fecha_entrega']);
        $horaSolicitada = $datos['hora_entrega_solicitada'];

        $diasSemana = [
            1 => 'lunes',
            2 => 'martes',
            3 => 'miercoles',
            4 => 'jueves',
            5 => 'viernes',
            6 => 'sabado',
            7 => 'domingo',
        ];

        $diaSemana = $diasSemana[$fechaEntrega->dayOfWeekIso];

        $nombreHorario = $datos['tipo_entrega'] === 'delivery'
            ? 'horario_delivery'
            : 'horario_recojo';

        $horarios = $configuracionPedido?->{$nombreHorario} ?? [];
        $franja = $horarios[$diaSemana] ?? null;

        if (!$franja || !($franja['activo'] ?? false)) {
            return back()->withErrors([
                'fecha_entrega' => 'No hay entregas disponibles para la fecha seleccionada.',
            ])->withInput();
        }

        $minutos = (int) substr($horaSolicitada, 3, 2);

        if (!in_array($minutos, [0, 30], true)) {
            return back()->withErrors([
                'hora_entrega_solicitada' => 'Selecciona un horario disponible en intervalos de 30 minutos.',
            ])->withInput();
        }

        if (!($franja['todo_el_dia'] ?? false)) {
            $horaInicio = $franja['hora_inicio'] ?? null;
            $horaFin = $franja['hora_fin'] ?? null;

            if (
                !$horaInicio ||
                !$horaFin ||
                $horaSolicitada < $horaInicio ||
                $horaSolicitada > $horaFin
            ) {
                return back()->withErrors([
                    'hora_entrega_solicitada' => 'La hora seleccionada está fuera del horario de atención.',
                ])->withInput();
            }
        }

        $fechaHoraSolicitada = Carbon::parse(
            $fechaEntrega->toDateString() . ' ' . $horaSolicitada
        );

        if ($fechaHoraSolicitada->lessThanOrEqualTo(now())) {
            return back()->withErrors([
                'hora_entrega_solicitada' => 'Selecciona una hora futura para recibir tu pedido.',
            ])->withInput();
        }

        $costoEntrega = $datos['tipo_entrega'] === 'delivery'
            ? (float) ($configuracionPedido?->costo_delivery ?? 3.00)
            : 0.00;

        $costoEntrega = round($costoEntrega, 2);
        $totalFinal = round($subtotal + $costoEntrega, 2);

        $maximoSinAdelanto = (float) (
            $configuracionPedido?->maximo_sin_adelanto ?? 20
        );

        $porcentajeAdelanto = (float) (
            $configuracionPedido?->porcentaje_adelanto ?? 50
        );

        if ($porcentajeAdelanto < 0 || $porcentajeAdelanto > 100) {
            throw new \RuntimeException('El porcentaje de adelanto configurado no es válido.');
        }

        $adelantoRequerido = (
            $datos['tipo_entrega'] === 'delivery' ||
            $totalFinal > $maximoSinAdelanto
        )
            ? round($totalFinal * ($porcentajeAdelanto / 100), 2)
            : 0;
                
        $modalidadPago = $datos['modalidad_pago'];

        $montoPagoYape = 0;

        if ($modalidadPago === 'Yape') {
            $montoPagoYape = round((float) ($datos['monto_pago'] ?? 0), 2);

            if ($montoPagoYape <= 0) {
                return back()->withErrors([
                    'monto_pago' => 'El importe de Yape debe ser mayor que S/ 0.',
                ])->withInput();
            }            
            
            if ($montoPagoYape < $adelantoRequerido) {
                return back()->withErrors([
                    'monto_pago' => 'El importe debe ser como mínimo S/ ' .
                        number_format($adelantoRequerido, 2) .
                        ' para registrar este pedido.',
                ])->withInput();
            }

            if ($montoPagoYape > $totalFinal) {
                return back()->withErrors([
                    'monto_pago' => 'El importe no puede superar el total del pedido.',
                ])->withInput();
            }
        }        
        if ($modalidadPago === 'Yape' && !$yapeDisponible) {
            return back()->withErrors([
                'modalidad_pago' => 'Los pagos por Yape no están disponibles.',
            ])->withInput();
        }

        if ($modalidadPago === 'Efectivo' && !$efectivoDisponible) {
            return back()->withErrors([
                'modalidad_pago' => 'Los pagos en efectivo no están disponibles.',
            ])->withInput();
        }

        $celular = $cliente->celular;

        if ($celularPendiente) {
            if (!TelefonoInternacional::esValido($datos['cliente_celular'] ?? null)) {
                return back()->withErrors([
                    'cliente_celular' => 'Ingresa un número de celular válido.',
                ])->withInput();
            }

            $celular = TelefonoInternacional::normalizar(
                $datos['cliente_celular']
            );

            if (!$celular) {
                return back()->withErrors([
                    'cliente_celular' => 'No se pudo validar el número ingresado.',
                ])->withInput();
            }
        }

        if (
            $datos['tipo_entrega'] === 'delivery' &&
            empty(trim($datos['direccion_entrega'] ?? ''))
        ) {
            return back()->withErrors([
                'direccion_entrega' => 'Ingresa la dirección donde deseas recibir tu pedido.',
            ])->withInput();
        }

        if (
            $modalidadPago === 'Yape' &&
            !$request->hasFile('comprobante')
        ) {
            return back()->withErrors([
                'comprobante' => 'Adjunta tu comprobante de Yape.',
            ])->withInput();
        }

        if (
            $modalidadPago === 'Efectivo' &&
            $request->hasFile('comprobante')
        ) {
            return back()->withErrors([
                'comprobante' => 'No necesitas adjuntar comprobante para pagar en efectivo.',
            ])->withInput();
        }

        $medioPago = null;

        if ($modalidadPago === 'Yape') {
            $medioPago = MedioPago::where('nombre', 'Yape')
                ->where('activo', true)
                ->first();

            if (!$medioPago) {
                return back()->withErrors([
                    'modalidad_pago' => 'El medio de pago Yape no está disponible.',
                ])->withInput();
            }
        }

        $archivo = null;

        try {
            if ($request->hasFile('comprobante')) {
                $archivo = $this->guardarComprobante($request->file('comprobante'));

                if (!$archivo) {
                    throw new \RuntimeException('No se pudo guardar el comprobante.');
                }
            }

            $pedido = DB::transaction(function () use (
                $datos,
                $items,
                $subtotal,
                $costoEntrega,
                $totalFinal,
                $medioPago,
                $archivo,
                $cliente,
                $usuario,
                $celular,
                $adelantoRequerido,
                $montoPagoYape,
                $modalidadPago,
            ) {
                if (empty($cliente->celular)) {
                    $cliente->celular = $celular;
                    $cliente->save();
                }

                $pedido = Pedido::create([
                    'codigo' => 'PED-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                    'cliente_id' => $cliente->id,
                    'cliente_nombre' => $usuario->name,
                    'cliente_celular' => $celular,
                    'fecha_entrega' => $datos['fecha_entrega'],
                    'hora_entrega_solicitada' => $datos['hora_entrega_solicitada'],
                    'tipo_entrega' => $datos['tipo_entrega'],
                    'direccion_entrega' => $datos['tipo_entrega'] === 'delivery'
                        ? $datos['direccion_entrega']
                        : null,
                    'modalidad_pago' => $modalidadPago,
                    'subtotal' => $subtotal,
                    'costo_entrega' => $costoEntrega,
                    'total' => $totalFinal,
                    'adelanto_requerido' => $adelantoRequerido,
                    'monto_pagado' => 0,
                    'saldo_pendiente' => $totalFinal,
                    'estado_pedido' => 'pendiente',
                    'estado_pago' => 'pendiente',
                    'observaciones' => $datos['observaciones'] ?? null,
                ]);

                foreach ($items as $item) {
                    $producto = $item['producto'];

                    $pedido->detalles()->create([
                        'producto_id' => $producto->id,
                        'producto_nombre' => $producto->nombre,
                        'cantidad' => $item['cantidad'],
                        'cantidad_presentacion' => $producto->cantidad_presentacion,
                        'unidad_medida' => $item['unidad'],
                        'precio_unitario' => $item['precio_unitario'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                // Solo Yape genera un pago pendiente con comprobante.
                // El efectivo se registra cuando el administrador recibe el dinero.
                if ($modalidadPago === 'Yape') {
                    $pedido->pagos()->create([
                        'medio_pago_id' => $medioPago->id,
                        'tipo_pago' => 'Yape',
                        'monto' => $montoPagoYape,
                        'estado' => 'pendiente',
                        'comprobante_archivo' => $archivo,
                    ]);
                }

                return $pedido;
            });

            // Notificar a todos los administradores después de registrar el pedido.
            $administradores = User::role('administrador')
                ->where('activo', true)
                ->get();

            foreach ($administradores as $administrador) {
                $administrador->notify(new NotificacionSistema(
                    'Nuevo pedido registrado',
                    'Se registró el pedido ' . $pedido->codigo . '. Revisa sus detalles y el pago.',
                    (int) $pedido->id,
                    $pedido->codigo,
                    'pedido'
                ));

                if ($modalidadPago === 'Yape') {
                    $administrador->notify(new NotificacionSistema(
                        'Nuevo comprobante Yape',
                        'El pedido ' . $pedido->codigo . ' tiene un comprobante pendiente de verificación.',
                        (int) $pedido->id,
                        $pedido->codigo,
                        'comprobante'
                    ));
                }
            }

            session()->forget('carrito');

            return view('publico.pedido-confirmado', compact('pedido'));

        } catch (\Throwable $e) {
            if ($archivo && Storage::disk('local')->exists($archivo)) {
                Storage::disk('local')->delete($archivo);
            }

            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo registrar el pedido. Inténtalo nuevamente.');
        }
    }

    /**
     * Registra un nuevo intento de pago Yape.
     * Nunca modifica ni elimina el pago rechazado anterior.
     */
    public function reintentarPago(Request $request, Pedido $pedido)
    {
        $cliente = $request->user()->cliente;

        abort_unless(
            $cliente && (int) $pedido->cliente_id === (int) $cliente->id,
            404
        );

        $configuracionPedido = ConfiguracionPedido::first();
        $configuracionYape = ConfiguracionPago::first();

        if (
            !($configuracionPedido?->permitir_yape ?? true) ||
            !$configuracionYape ||
            !$configuracionYape->activo ||
            (
                empty($configuracionYape->numero_yape) &&
                empty($configuracionYape->qr_path)
            )
        ) {
            return back()->with(
                'error',
                'Los pagos por Yape no están disponibles actualmente.'
            );
        }

        $medioYape = MedioPago::where('nombre', 'Yape')
            ->where('activo', true)
            ->first();

        if (!$medioYape) {
            return back()->with(
                'error',
                'El medio de pago Yape no está disponible.'
            );
        }

        $datos = $request->validate([
            'monto' => ['required', 'numeric', 'gt:0'],
            'referencia' => ['nullable', 'string', 'max:100'],
            'comprobante' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
        ]);

        $monto = round((float) $datos['monto'], 2);

        $rutaComprobante = $this->guardarComprobante($request->file('comprobante'));

        if (!$rutaComprobante) {
            return back()->with(
                'error',
                'No se pudo guardar el nuevo comprobante.'
            );
        }

        try {
            $resultado = DB::transaction(function () use (
                $pedido,
                $cliente,
                $medioYape,
                $datos,
                $monto,
                $rutaComprobante
            ) {
                $pedidoBloqueado = Pedido::whereKey($pedido->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    (int) $pedidoBloqueado->cliente_id === (int) $cliente->id,
                    404
                );

                $pagos = $pedidoBloqueado->pagos()
                    ->lockForUpdate()
                    ->get();

                $hayPagoRechazado = $pagos->contains(
                    fn ($pago) =>
                        $pago->tipo_pago === 'Yape' &&
                        $pago->estado === 'rechazado'
                );

                $hayPagoPendiente = $pagos->contains(
                    fn ($pago) =>
                        $pago->tipo_pago === 'Yape' &&
                        $pago->estado === 'pendiente' &&
                        !empty($pago->comprobante_archivo)
                );

                if (!$hayPagoRechazado) {
                    return [
                        'ok' => false,
                        'mensaje' => 'No existe un pago Yape rechazado que permita realizar un reintento.',
                    ];
                }

                if ($hayPagoPendiente) {
                    return [
                        'ok' => false,
                        'mensaje' => 'Ya tienes un comprobante pendiente de revisión. Espera la respuesta de la panadería.',
                    ];
                }

                $totalConfirmado = round(
                    (float) $pagos
                        ->where('estado', 'confirmado')
                        ->sum('monto'),
                    2
                );

                $totalPendiente = round(
                    (float) $pagos
                        ->where('tipo_pago', 'Yape')
                        ->where('estado', 'pendiente')
                        ->whereNotNull('comprobante_archivo')
                        ->sum('monto'),
                    2
                );

                $saldoDisponible = round(
                    (float) $pedidoBloqueado->total
                    - $totalConfirmado
                    - $totalPendiente,
                    2
                );

                if ($saldoDisponible <= 0) {
                    return [
                        'ok' => false,
                        'mensaje' => 'El pedido no tiene saldo disponible para otro pago.',
                    ];
                }

                if ($monto > $saldoDisponible) {
                    return [
                        'ok' => false,
                        'mensaje' => 'El importe ingresado supera el saldo pendiente de S/ ' .
                            number_format($saldoDisponible, 2) . '.',
                    ];
                }


                $nuevoPago = $pedidoBloqueado->pagos()->create([
                    'medio_pago_id' => $medioYape->id,
                    'tipo_pago' => 'Yape',
                    'monto' => $monto,
                    'estado' => 'pendiente',
                    'comprobante_archivo' => $rutaComprobante,
                    'referencia' => $datos['referencia'] ?? null,
                    'pagado_en' => null,
                    'observacion' => 'Nuevo intento de pago Yape. Pendiente de verificación.',
                ]);

                return [
                    'ok' => true,
                    'pago_id' => $nuevoPago->id,
                ];
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($rutaComprobante);
            throw $e;
        }

        if (!$resultado['ok']) {
            Storage::disk('local')->delete($rutaComprobante);

            return back()
                ->withInput()
                ->with('error', $resultado['mensaje']);
        }

        $pedidoNotificacion = $pedido->fresh();

        $administradores = User::role('administrador')
            ->where('activo', true)
            ->get();

        foreach ($administradores as $administrador) {
            $administrador->notify(new NotificacionSistema(
                'Nuevo comprobante Yape',
                'El cliente envió un nuevo comprobante para el pedido ' .
                    $pedidoNotificacion->codigo . '. Importe: S/ ' .
                    number_format($monto, 2) . '.',
                (int) $pedidoNotificacion->id,
                $pedidoNotificacion->codigo,
                'comprobante'
            ));
        }

        return redirect()
            ->route('mis-pedidos.show', $pedido)
            ->with(
                'success',
                'Tu nuevo comprobante fue enviado correctamente. Está pendiente de verificación.'
            );
    }

    /**
     * Descarga un comprobante de pago del pedido del cliente autenticado.
     */
    public function descargarComprobantePago(
        Request $request,
        Pedido $pedido,
        \App\Models\PagoPedido $pago
    ) {
        $cliente = $request->user()->cliente;

        abort_unless(
            $cliente && (int) $pedido->cliente_id === (int) $cliente->id,
            404
        );

        abort_unless(
            (int) $pago->pedido_id === (int) $pedido->id,
            404
        );

        abort_unless($pago->comprobante_archivo, 404);

        abort_unless(
            Storage::disk('local')->exists($pago->comprobante_archivo),
            404
        );

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($pago->comprobante_archivo);
    }
}
