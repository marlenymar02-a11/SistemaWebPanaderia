<?php

namespace App\Http\Controllers;

use App\Models\MedioPago;
use App\Models\Pedido;
use App\Models\Producto;
use App\Support\TelefonoInternacional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PedidoController extends Controller
{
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

            $precioUnidad = round($precioPresentacion / $presentacion, 2);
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

        return view('publico.checkout', compact(
            'items',
            'total',
            'cliente',
            'usuario'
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

        $pedido->load('detalles', 'pagos');

        return view('publico.mi-pedido', compact('pedido'));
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
            'tipo_entrega' => ['required', 'in:recojo,delivery'],
            'direccion_entrega' => ['nullable', 'string', 'max:500'],
            'modalidad_pago' => ['required', 'in:Yape,Efectivo'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
            'comprobante' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
        ]);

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
            $datos['modalidad_pago'] === 'Yape' &&
            !$request->hasFile('comprobante')
        ) {
            return back()->withErrors([
                'comprobante' => 'Adjunta tu comprobante de Yape.',
            ])->withInput();
        }

        if (
            $datos['modalidad_pago'] === 'Efectivo' &&
            $request->hasFile('comprobante')
        ) {
            return back()->withErrors([
                'comprobante' => 'No necesitas adjuntar comprobante para pagar en efectivo.',
            ])->withInput();
        }

        $medioPago = MedioPago::where('nombre', $datos['modalidad_pago'])
            ->where('activo', true)
            ->first();

        if (!$medioPago) {
            return back()->withErrors([
                'modalidad_pago' => 'Este medio de pago no está disponible.',
            ])->withInput();
        }

        $archivo = null;

        try {
            if ($request->hasFile('comprobante')) {
                $archivo = $request->file('comprobante')
                    ->store('comprobantes-pedidos', 'local');

                if (!$archivo) {
                    throw new \RuntimeException('No se pudo guardar el comprobante.');
                }
            }

            $pedido = DB::transaction(function () use (
                $datos,
                $items,
                $subtotal,
                $medioPago,
                $archivo,
                $cliente,
                $usuario,
                $celular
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
                    'tipo_entrega' => $datos['tipo_entrega'],
                    'direccion_entrega' => $datos['tipo_entrega'] === 'delivery'
                        ? $datos['direccion_entrega']
                        : null,
                    'modalidad_pago' => $datos['modalidad_pago'],
                    'subtotal' => $subtotal,
                    'costo_entrega' => 0,
                    'total' => $subtotal,
                    'adelanto_requerido' => 0,
                    'monto_pagado' => 0,
                    'saldo_pendiente' => $subtotal,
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

                $pedido->pagos()->create([
                    'medio_pago_id' => $medioPago->id,
                    'tipo_pago' => $datos['modalidad_pago'],
                    'monto' => $subtotal,
                    'estado' => 'pendiente',
                    'comprobante_archivo' => $archivo,
                ]);

                return $pedido;
            });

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
}