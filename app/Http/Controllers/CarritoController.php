<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);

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
                $datos = [
                    'tipo_venta' => 'cantidad',
                    'cantidad' => (int) $datos,
                    'importe_solicitado' => 0,
                ];
            }

            $cantidadPresentacion = (float) $producto->cantidad_presentacion;
            $precioPresentacion = (float) $producto->precio_presentacion;

            if ($cantidadPresentacion <= 0 || $precioPresentacion <= 0) {
                continue;
            }

            $precioUnidadExacto = $precioPresentacion / $cantidadPresentacion;
            $tipo = $datos['tipo_venta'] ?? 'cantidad';
            $cantidad = (int) ($datos['cantidad'] ?? 1);

            // Compatibilidad con productos que ya estaban guardados
            if ($tipo === 'presentacion') {
                $cantidad = (int) round($cantidad * $cantidadPresentacion);
                $tipo = 'cantidad';
            } elseif ($tipo === 'unidad') {
                $tipo = 'cantidad';
            } elseif ($tipo === 'importe') {
                $tipo = 'soles';
            }

            $cantidad = max(1, $cantidad);

            $subtotal = round($precioUnidadExacto * $cantidad, 2);
            $total += $subtotal;

            $items[] = [
                'producto' => $producto,
                'tipo_venta' => $tipo,
                'cantidad' => $cantidad,
                'unidades' => $cantidad,
                'precio_unidad' => round($precioUnidadExacto, 4),
                'subtotal' => $subtotal,
                'descripcion' => $cantidad . ' unidades',
                'importe_solicitado' => (float) ($datos['importe_solicitado'] ?? 0),
            ];
        }

        $total = round($total, 2);

        return view('publico.carrito', compact('items', 'total'));
    }

    public function agregar(Request $request, Producto $producto)
    {
        if (!$producto->activo) {
            return back()->with('error', 'Este producto no está disponible.');
        }

        $cantidadPresentacion = (float) $producto->cantidad_presentacion;
        $precioPresentacion = (float) $producto->precio_presentacion;

        if ($cantidadPresentacion <= 0 || $precioPresentacion <= 0) {
            return back()->with('error', 'El precio o la cantidad de presentación no son válidos.');
        }

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$producto->id])) {
            return redirect()
                ->route('carrito.index')
                ->with('success', 'Este producto ya está en tu carrito. Puedes cambiar su cantidad allí.');
        }

        $carrito[$producto->id] = [
            'tipo_venta' => 'cantidad',
            'cantidad' => 1,
            'importe_solicitado' => 0,
        ];

        session()->put('carrito', $carrito);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    public function actualizar(Request $request, Producto $producto)
    {
        $carrito = session()->get('carrito', []);

        if (!isset($carrito[$producto->id])) {
            return response()->json(['error' => 'Producto no encontrado.'], 404);
        }

        $request->validate([
            'tipo_venta' => ['required', 'in:cantidad,soles'],
        ]);

        $cantidadPresentacion = (float) $producto->cantidad_presentacion;
        $precioPresentacion = (float) $producto->precio_presentacion;

        if ($cantidadPresentacion <= 0 || $precioPresentacion <= 0) {
            return response()->json(['error' => 'Precio no valido.'], 422);
        }

        $precioUnidad = $precioPresentacion / $cantidadPresentacion;
        $tipo = $request->input('tipo_venta');
        $importeSolicitado = 0;

        if ($tipo === 'soles') {
            $request->validate([
                'importe' => ['required', 'numeric', 'gt:0', 'max:100000'],
            ]);

            $importeSolicitado = (float) $request->input('importe');
            $cantidad = (int) floor(($importeSolicitado + 0.000001) / $precioUnidad);

            if ($cantidad < 1) {
                return response()->json([
                    'error' => 'El importe no alcanza para comprar una unidad.'
                ], 422);
            }
        } else {
            $request->validate([
                'cantidad' => ['required', 'integer', 'min:1', 'max:10000'],
            ]);

            $cantidad = (int) $request->input('cantidad');
        }

        $carrito[$producto->id] = [
            'tipo_venta' => $tipo,
            'cantidad' => $cantidad,
            'importe_solicitado' => $importeSolicitado,
        ];

        session()->put('carrito', $carrito);

        $subtotal = round($precioUnidad * $cantidad, 2);
        $total = 0;

        $productos = Producto::whereIn('id', array_keys($carrito))
            ->where('activo', true)
            ->get();

        foreach ($productos as $productoCarrito) {
            $datos = $carrito[$productoCarrito->id];

            if (!is_array($datos)) {
                $datos = ['cantidad' => (int) $datos];
            }

            $cantidadActual = max(1, (int) ($datos['cantidad'] ?? 1));
            $presentacion = (float) $productoCarrito->cantidad_presentacion;
            $precio = (float) $productoCarrito->precio_presentacion;

            if ($presentacion > 0 && $precio > 0) {
                $total += ($precio / $presentacion) * $cantidadActual;
            }
        }

        return response()->json([
            'ok' => true,
            'cantidad' => $cantidad,
            'subtotal' => $subtotal,
            'importe_solicitado' => $importeSolicitado,
            'saldo' => round(max(0, $importeSolicitado - $subtotal), 2),
            'total' => round($total, 2),
        ]);
    }
    public function eliminar(Producto $producto)
    {
        $carrito = session()->get('carrito', []);

        unset($carrito[$producto->id]);

        session()->put('carrito', $carrito);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto retirado del carrito.');
    }
}