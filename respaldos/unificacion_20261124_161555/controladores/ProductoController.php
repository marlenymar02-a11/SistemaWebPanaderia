<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $productos = Producto::with(['categoria', 'unidadMedida'])
            ->when($request->filled('buscar'), fn($q) => $q->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->when($request->filled('estado'), fn($q) => $q->where('activo', $request->estado))
            ->orderBy('nombre')->paginate(12)->withQueryString();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('tipo', 'producto')->where('activo', true)->orderBy('nombre')->get();
        $unidades = UnidadMedida::where('activo', true)->orderBy('nombre')->get();
        return view('productos.create', compact('categorias', 'unidades'));
    }

    public function store(Request $request)
    {
        Producto::create($this->validar($request));
        return redirect()->route('productos.index')->with('success', 'Producto registrado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('tipo', 'producto')->where('activo', true)->orderBy('nombre')->get();
        $unidades = UnidadMedida::where('activo', true)->orWhere('id', $producto->unidad_medida_id)->orderBy('nombre')->get();
        return view('productos.edit', compact('producto', 'categorias', 'unidades'));
    }

    public function update(Request $request, Producto $producto)
    {
        $producto->update($this->validar($request));
        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->update(['activo' => false]);
        return back()->with('success', 'Producto desactivado correctamente. Se conserva su registro.');
    }

    public function activar(Producto $producto)
    {
        $producto->update(['activo' => true]);
        return back()->with('success', 'Producto activado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'unidad_medida_id' => ['required', 'exists:unidades_medida,id'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'cantidad_presentacion' => ['required', 'numeric', 'gt:0'],
            'precio_presentacion' => ['required', 'numeric', 'gte:0'],
            'activo' => ['required', 'boolean'],
        ], [
            'categoria_id.required' => 'Selecciona una categoría.',
            'unidad_medida_id.required' => 'Selecciona una unidad de medida.',
            'nombre.required' => 'Escribe el nombre del producto.',
            'cantidad_presentacion.gt' => 'La cantidad de la presentación debe ser mayor que cero.',
            'precio_presentacion.required' => 'Escribe el precio de venta de la presentación.',
        ]);
    }
}
