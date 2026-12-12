<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Insumo;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\UnidadMedida;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $resumen = [
            'productos' => Producto::count(),
            'productos_activos' => Producto::where('activo', true)->count(),
            'insumos' => Insumo::count(),
            'insumos_activos' => Insumo::where('activo', true)->count(),
            'proveedores' => Proveedor::count(),
            'proveedores_activos' => Proveedor::where('activo', true)->count(),
            'categorias' => Categoria::where('activo', true)->count(),
            'unidades' => UnidadMedida::where('activo', true)->count(),
        ];

        $categoriasProductos = Categoria::query()
            ->where('tipo', 'producto')
            ->where('activo', true)
            ->withCount(['productos' => fn ($query) => $query->where('activo', true)])
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $categoriasInsumos = Categoria::query()
            ->where('tipo', 'insumo')
            ->where('activo', true)
            ->withCount(['insumos' => fn ($query) => $query->where('activo', true)])
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $productosRecientes = Producto::query()
            ->with(['categoria', 'unidadMedida'])
            ->latest()
            ->take(5)
            ->get();

        $insumosRecientes = Insumo::query()
            ->with(['categoria', 'unidadMedida'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'resumen',
            'categoriasProductos',
            'categoriasInsumos',
            'productosRecientes',
            'insumosRecientes'
        ));
    }
}
