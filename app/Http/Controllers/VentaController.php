<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\MedioPago;
use App\Models\Producto;
use App\Models\Produccion;
use App\Models\Venta;
use App\Services\VentaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Services\CajaService;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));

        $consulta = Venta::with([
            'cliente.user',
            'usuario',
            'medioPago',
            'comprobante'
        ]);

        if ($buscar !== '') {
            $consulta->where(function ($query) use ($buscar) {
                $query->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('estado', 'like', "%{$buscar}%")
                    ->orWhereHas('cliente.user', function ($q) use ($buscar) {
                        $q->where('name', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('medioPago', function ($q) use ($buscar) {
                        $q->where('nombre', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('comprobante', function ($q) use ($buscar) {
                        $q->where('numero', 'like', "%{$buscar}%");
                    });
            });
        }

        $ventas = $consulta->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $buscarActual = $buscar;

        return view('ventas.index', compact('ventas', 'buscarActual'));
    }


    public function create(CajaService $cajaService)
    {
        $productos = Producto::where('activo', true)
            ->where(function ($query) {
                $query->where('stock_actual', '>', 0)
                    ->orWhereIn('id', Produccion::select('producto_id')
                        ->where('estado', 'pendiente'));
            })
            ->with('unidadMedida')
            ->orderBy('nombre')
            ->get();

        $clientes = Cliente::with('user')
            ->whereHas('user')
            ->get();

        $medios = MedioPago::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact(
            'productos',
            'clientes',
            'medios'
        ));
    }


    public function store(Request $request, VentaService $service)
    {
        $data = $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'medio_pago_id' => 'required|exists:medios_pago,id',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.modo' => 'required|in:unidad,soles',
            'items.*.cantidad' => 'nullable|numeric|gt:0',
            'items.*.monto' => 'nullable|numeric|gt:0',
        ]);

        $itemsNormalizados = [];

        foreach ($data['items'] as $indice => $item) {
            if ($item['modo'] === 'unidad') {
                if (!isset($item['cantidad']) || (float) $item['cantidad'] <= 0) {
                    throw ValidationException::withMessages([
                        "items.$indice.cantidad" =>
                            'Ingresa una cantidad válida de unidades.',
                    ]);
                }

                $cantidad = round((float) $item['cantidad'], 4);
            } else {
                if (!isset($item['monto']) || (float) $item['monto'] <= 0) {
                    throw ValidationException::withMessages([
                        "items.$indice.monto" =>
                            'Ingresa un importe válido en soles.',
                    ]);
                }

                $producto = Producto::findOrFail($item['producto_id']);
                $precio = (float) $producto->precio_por_unidad;

                if ($precio <= 0) {
                    throw ValidationException::withMessages([
                        "items.$indice.monto" =>
                            "El producto {$producto->nombre} no tiene un precio válido.",
                    ]);
                }

                $monto = round((float) $item['monto'], 2);

                // Calcula hasta cuatro decimales sin superar el importe indicado.
                $cantidad = floor(($monto / $precio) * 10000 + 0.0000001) / 10000;
                $cantidad = round($cantidad, 4);

                if ($cantidad <= 0) {
                    throw ValidationException::withMessages([
                        "items.$indice.monto" =>
                            "El importe no alcanza para comprar una unidad de {$producto->nombre}.",
                    ]);
                }
            }

            $itemsNormalizados[] = [
                'producto_id' => $item['producto_id'],
                'cantidad' => $cantidad,
            ];
        }

        $data['items'] = $itemsNormalizados;

        $venta = $service->registrar(
            $data,
            (int) $request->user()->id
        );

        return redirect()
            ->route('ventas.index', $venta)
            ->with('success', 'Venta registrada correctamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load([
            'detalles.producto',
            'cliente.user',
            'usuario',
            'medioPago',
            'comprobante',
            'anulador'
        ]);

        return view('ventas.show', compact('venta'));
    }

    public function descargarComprobante(Venta $venta)
    {
        $pdf = $this->generarComprobantePdf($venta);

        $nombre = 'Comprobante-' .
            str_replace(['/', '\\'], '-', $venta->comprobante->numero) .
            '.pdf';

        return $pdf->download($nombre);
    }

    public function imprimirComprobante(Venta $venta)
    {
        $pdf = $this->generarComprobantePdf($venta);

        $nombre = 'Comprobante-' .
            str_replace(['/', '\\'], '-', $venta->comprobante->numero) .
            '.pdf';

        return $pdf->stream($nombre);
    }

    private function generarComprobantePdf(Venta $venta)
    {
        $venta->load([
            'detalles',
            'cliente.user',
            'usuario',
            'medioPago',
            'comprobante',
            'anulador'
        ]);

        if (!$venta->comprobante) {
            abort(404, 'Esta venta no tiene un comprobante registrado.');
        }

        return Pdf::loadView('ventas.comprobante-pdf', compact('venta'))
            ->setPaper('a5', 'portrait');
    }
    public function anular(
        Request $request,
        Venta $venta,
        VentaService $service
    ) {
        $data = $request->validate([
            'motivo_anulacion' => 'required|string|min:5|max:1000'
        ]);

        $service->anular(
            $venta->id,
            (int) $request->user()->id,
            $data['motivo_anulacion']
        );

        return redirect()
            ->route('ventas.index', $venta)
            ->with('success', 'Venta anulada. El stock y la caja fueron compensados.');
    }
    public function verificarCaja()
    {
        $cajaAbierta = \App\Models\Caja::whereDate('fecha', today())
            ->where('estado', 'abierta')
            ->exists();

        return response()->json([
            'abierta' => $cajaAbierta
        ]);
    }
}
