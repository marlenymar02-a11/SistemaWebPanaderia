<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Producto;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class InventarioController extends Controller
{
    /**
     * Consultar existencias de insumos y productos.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $tipo = $request->input('tipo', 'todos');
        $estado = $request->input('estado', 'todos');

        if (!in_array($tipo, ['todos', 'insumo', 'producto'], true)) {
            $tipo = 'todos';
        }

        if (!in_array($estado, ['todos', 'activo', 'inactivo'], true)) {
            $estado = 'todos';
        }

        $insumos = collect();
        $productos = collect();

        if (in_array($tipo, ['todos', 'insumo'], true)) {
            $insumos = Insumo::with(['categoria', 'unidadMedida'])
                ->when($buscar !== '', function ($query) use ($buscar) {
                    $query->where(function ($subquery) use ($buscar) {
                        $subquery->where('nombre', 'like', "%{$buscar}%")
                            ->orWhere('descripcion', 'like', "%{$buscar}%");
                    });
                })
                ->when($estado !== 'todos', function ($query) use ($estado) {
                    $query->where('activo', $estado === 'activo');
                })
                ->get()
                ->each(function ($item) {
                    $item->setAttribute('tipo_inventario', 'Insumo');
                });
        }

        if (in_array($tipo, ['todos', 'producto'], true)) {
            $productos = Producto::with(['categoria', 'unidadMedida'])
                ->when($buscar !== '', function ($query) use ($buscar) {
                    $query->where(function ($subquery) use ($buscar) {
                        $subquery->where('nombre', 'like', "%{$buscar}%")
                            ->orWhere('descripcion', 'like', "%{$buscar}%");
                    });
                })
                ->when($estado !== 'todos', function ($query) use ($estado) {
                    $query->where('activo', $estado === 'activo');
                })
                ->get()
                ->each(function ($item) {
                    $item->setAttribute('tipo_inventario', 'Producto');
                });
        }

        $articulos = $insumos
            ->concat($productos)
            ->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $porPagina = 15;
        $paginaActual = LengthAwarePaginator::resolveCurrentPage();
        $articulosPaginados = new LengthAwarePaginator(
            $articulos->forPage($paginaActual, $porPagina)->values(),
            $articulos->count(),
            $porPagina,
            $paginaActual,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $resumen = [
            'insumos' => Insumo::count(),
            'productos' => Producto::count(),
            'sin_stock_insumos' => Insumo::where('stock_actual', '<=', 0)->count(),
            'sin_stock_productos' => Producto::where('stock_actual', '<=', 0)->count(),
        ];

        return view('inventario.index', compact(
            'articulosPaginados',
            'resumen',
            'buscar',
            'tipo',
            'estado'
        ));
    }

    /**
     * Consultar historial de movimientos.
     */
    public function movimientos(Request $request)
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:150'],
            'tipo' => ['nullable', 'in:entrada,salida'],
            'origen' => ['nullable', 'in:compra,produccion,anulacion_compra,inventario_inicial'],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $buscar = trim($datos['buscar'] ?? '');

        $movimientos = MovimientoInventario::with([
                'insumo.unidadMedida',
                'producto.unidadMedida',
                'usuario',
                'compra',
                'produccion',
            ])
            ->when(!empty($datos['tipo']), function ($query) use ($datos) {
                $query->where('tipo', $datos['tipo']);
            })
            ->when(!empty($datos['origen']), function ($query) use ($datos) {
                $query->where('origen', $datos['origen']);
            })
            ->when(!empty($datos['desde']), function ($query) use ($datos) {
                $query->whereDate('created_at', '>=', $datos['desde']);
            })
            ->when(!empty($datos['hasta']), function ($query) use ($datos) {
                $query->whereDate('created_at', '<=', $datos['hasta']);
            })
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($subquery) use ($buscar) {
                    $subquery->where('observacion', 'like', "%{$buscar}%")
                        ->orWhereHas('insumo', function ($q) use ($buscar) {
                            $q->where('nombre', 'like', "%{$buscar}%");
                        })
                        ->orWhereHas('producto', function ($q) use ($buscar) {
                            $q->where('nombre', 'like', "%{$buscar}%");
                        })
                        ->orWhereHas('compra', function ($q) use ($buscar) {
                            $q->where('codigo', 'like', "%{$buscar}%");
                        })
                        ->orWhereHas('produccion', function ($q) use ($buscar) {
                            $q->where('codigo', 'like', "%{$buscar}%");
                        });
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $resumen = [
            'total' => MovimientoInventario::count(),
            'entradas' => MovimientoInventario::where('tipo', 'entrada')->count(),
            'salidas' => MovimientoInventario::where('tipo', 'salida')->count(),
        ];

        return view('inventario.movimientos', compact(
            'movimientos',
            'resumen',
            'buscar'
        ));
    }
}
