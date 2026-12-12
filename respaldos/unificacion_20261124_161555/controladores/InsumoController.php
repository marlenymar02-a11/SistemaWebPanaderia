<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Insumo;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    public function index(Request $request)
    {
        $insumos = Insumo::with(['categoria', 'unidadMedida'])
            ->when($request->filled('buscar'), fn($q) => $q->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->when($request->filled('estado'), fn($q) => $q->where('activo', $request->estado))
            ->orderBy('nombre')->paginate(12)->withQueryString();

        return view('insumos.index', compact('insumos'));
    }

    public function create()
    {
        $categorias = Categoria::where('tipo', 'insumo')->where('activo', true)->orderBy('nombre')->get();
        $unidades = UnidadMedida::where('activo', true)->orderBy('nombre')->get();
        return view('insumos.create', compact('categorias', 'unidades'));
    }

    public function store(Request $request)
    {
        Insumo::create($this->validar($request));
        return redirect()->route('insumos.index')->with('success', 'Insumo registrado correctamente.');
    }

    public function edit(Insumo $insumo)
    {
        $categorias = Categoria::where('tipo', 'insumo')->where('activo', true)->orderBy('nombre')->get();
        $unidades = UnidadMedida::where('activo', true)->orWhere('id', $insumo->unidad_medida_id)->orderBy('nombre')->get();
        return view('insumos.edit', compact('insumo', 'categorias', 'unidades'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $insumo->update($this->validar($request));
        return redirect()->route('insumos.index')->with('success', 'Insumo actualizado correctamente.');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->update(['activo' => false]);
        return back()->with('success', 'Insumo desactivado correctamente. Se conserva su registro.');
    }

    public function activar(Insumo $insumo)
    {
        $insumo->update(['activo' => true]);
        return back()->with('success', 'Insumo activado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'unidad_medida_id' => ['required', 'exists:unidades_medida,id'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'costo_unitario' => ['required', 'numeric', 'gte:0'],
            'activo' => ['required', 'boolean'],
        ], [
            'categoria_id.required' => 'Selecciona una categoría.',
            'unidad_medida_id.required' => 'Selecciona una unidad de medida.',
            'nombre.required' => 'Escribe el nombre del insumo.',
            'costo_unitario.required' => 'Escribe el costo por unidad de medida.',
        ]);
    }
}
