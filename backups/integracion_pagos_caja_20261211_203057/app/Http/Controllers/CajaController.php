<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use App\Models\Produccion;
use App\Models\Venta;
use App\Services\CajaService;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    public function index()
    {
        $cajaActual = Caja::whereDate('fecha', today())
            ->with(['usuarioApertura', 'usuarioCierre', 'movimientos'])
            ->first();

        $cajas = Caja::with(['usuarioApertura', 'usuarioCierre'])
            ->orderByDesc('fecha')
            ->paginate(15);

        $resumen = $cajaActual ? $this->resumenCaja($cajaActual) : null;

        return view('caja.index', compact('cajaActual', 'cajas', 'resumen'));
    }

    public function abrir(Request $request, CajaService $service)
    {
        $data = $request->validate([
            'monto_apertura' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $service->abrir(
            (float) $data['monto_apertura'],
            (int) $request->user()->id,
            $data['observaciones'] ?? null
        );

        return back()->with('success', 'Caja abierta correctamente.');
    }

    public function movimiento(Request $request, CajaService $service)
    {
        $data = $request->validate([
            'tipo' => 'required|in:ingreso,egreso',
            'concepto' => 'required|string|max:180',
            'monto' => 'required|numeric|gt:0',
            'observacion' => 'nullable|string|max:2000',
        ]);

        $caja = $service->abiertaActual();
        abort_unless($caja, 422, 'No hay una caja abierta.');

        $service->registrarMovimiento(
            $caja->id,
            (int) $request->user()->id,
            $data['tipo'],
            $data['concepto'],
            (float) $data['monto'],
            $data['observacion'] ?? null
        );

        return back()->with('success', 'Movimiento de caja registrado.');
    }

    public function cerrar(Request $request, CajaService $service)
    {
        $data = $request->validate([
            'monto_cierre' => 'required|numeric|min:0',
        ]);

        $caja = $service->abiertaActual();
        abort_unless($caja, 422, 'No hay una caja abierta para cerrar.');

        $service->cerrar(
            $caja->id,
            (int) $request->user()->id,
            (float) $data['monto_cierre']
        );

        return back()->with('success', 'Caja cerrada. Se registró la diferencia de caja.');
    }

    public function show(Caja $caja)
    {
        $caja->load([
            'movimientos.usuario',
            'ventas.detalles',
            'usuarioApertura',
            'usuarioCierre',
        ]);

        $resumen = $this->resumenCaja($caja);

        return view('caja.show', compact('caja', 'resumen'));
    }

    private function resumenCaja(Caja $caja): array
    {
        $ventas = Venta::with(['medioPago', 'detalles'])
            ->where('caja_id', $caja->id)
            ->where('estado', 'completada')
            ->get();

        $ventasPorMedio = $ventas
            ->groupBy(fn ($venta) => $venta->medioPago?->nombre ?? 'Sin medio')
            ->map(fn ($grupo, $medio) => [
                'medio' => $medio,
                'operaciones' => $grupo->count(),
                'total' => round((float) $grupo->sum('total'), 2),
            ])
            ->values();

        $productosVendidos = $ventas
            ->flatMap(fn ($venta) => $venta->detalles)
            ->groupBy(fn ($detalle) => $detalle->producto_nombre ?: 'Producto sin nombre')
            ->map(fn ($grupo, $nombre) => [
                'nombre' => $nombre,
                'cantidad' => round((float) $grupo->sum('cantidad'), 4),
                'total' => round((float) $grupo->sum('subtotal'), 2),
            ])
            ->sortByDesc('cantidad')
            ->values();

        $producciones = Produccion::with('producto')
            ->where('estado', 'finalizada')
            ->whereDate('fecha_produccion', $caja->fecha)
            ->get();

        $produccionPorProducto = $producciones
            ->groupBy(fn ($produccion) => $produccion->producto?->nombre ?? 'Producto eliminado')
            ->map(fn ($grupo, $nombre) => [
                'nombre' => $nombre,
                'cantidad' => round((float) $grupo->sum('cantidad_elaborada'), 4),
                'lotes' => $grupo->count(),
            ])
            ->sortByDesc('cantidad')
            ->values();

        $movimientosEfectivo = $caja->movimientos->filter(
            fn ($movimiento) => $movimiento->medio === null
                || $movimiento->medio === 'Efectivo'
        );

        return [
            'ventas_total' => round((float) $ventas->sum('total'), 2),
            'ventas_operaciones' => $ventas->count(),
            'ventas_por_medio' => $ventasPorMedio,
            'productos_vendidos' => $productosVendidos,
            'produccion_total' => round((float) $producciones->sum('cantidad_elaborada'), 4),
            'produccion_lotes' => $producciones->count(),
            'produccion_por_producto' => $produccionPorProducto,
            'ingresos_efectivo' => round((float) $movimientosEfectivo->where('tipo', 'ingreso')->sum('monto'), 2),
            'egresos_efectivo' => round((float) $movimientosEfectivo->where('tipo', 'egreso')->sum('monto'), 2),
        ];
    }
}