<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Insumo;
use App\Models\UnidadMedida;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class InsumoController extends Controller
{


    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado') ?? '';
        $categoriaId = $request->input('categoria_id') ?? '';

        $insumos = Insumo::with(['categoria', 'unidadMedida'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($subquery) use ($buscar) {
                    $subquery->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('descripcion', 'like', "%{$buscar}%");
                });
            })
            ->when($estado !== '', function ($query) use ($estado) {
                $query->where('activo', (int) $estado);
            })
            ->when($categoriaId !== '', function ($query) use ($categoriaId) {
                $query->where('categoria_id', $categoriaId);
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::where('tipo', 'insumo')
            ->orderBy('nombre')
            ->get();

        $buscarActual = $buscar;
        $estadoActual = $estado;
        $categoriaActual = $categoriaId;

        return view('insumos.index', compact(
            'insumos',
            'categorias',
            'buscarActual',
            'estadoActual',
            'categoriaActual'
        ));
    }

    public function create()
    {
        $categorias = Categoria::where('tipo', 'insumo')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $unidades = UnidadMedida::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('insumos.create', compact('categorias', 'unidades'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        $datos['costo_unitario'] = 0;

        Insumo::create($datos);

        return redirect()
            ->route('insumos.index')
            ->with('success', 'Insumo registrado correctamente. El costo se actualizará mediante las compras.');
    }

    public function show(Insumo $insumo)
    {
        $insumo->load(['categoria', 'unidadMedida']);

        return view('insumos.show', compact('insumo'));
    }

    public function edit(Insumo $insumo)
    {
        $categorias = Categoria::where('tipo', 'insumo')
            ->where(function ($query) use ($insumo) {
                $query->where('activo', true)
                    ->orWhere('id', $insumo->categoria_id);
            })
            ->orderBy('nombre')
            ->get();

        $unidades = UnidadMedida::where('activo', true)
            ->orWhere('id', $insumo->unidad_medida_id)
            ->orderBy('nombre')
            ->get();

        return view('insumos.edit', compact('insumo', 'categorias', 'unidades'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $datos = $this->validar($request);

        // El costo se actualiza mediante las compras, no desde este formulario.
        unset($datos['costo_unitario']);

        $insumo->update($datos);

        return redirect()
            ->route('insumos.index')
            ->with('success', 'Insumo actualizado correctamente.');
    }

    public function destroy(Insumo $insumo)
    {
        try {
            $nombre = $insumo->nombre;

            $insumo->delete();

            return redirect()
                ->route('insumos.index')
                ->with('success', "El insumo «{$nombre}» fue eliminado correctamente.");

        } catch (QueryException $e) {
            return redirect()
                ->route('insumos.index')
                ->with(
                    'warning',
                    'No se puede eliminar este insumo porque está relacionado con otros registros. Verifica si algún producto lo utiliza.'
                );
        }
    }

    public function activar(Insumo $insumo)
    {
        $insumo->update(['activo' => true]);

        return back()->with('success', 'Insumo activado correctamente.');
    }

    public function desactivar(Insumo $insumo)
    {
        $insumo->update(['activo' => false]);

        return back()->with('success', 'Insumo desactivado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'unidad_medida_id' => ['required', 'exists:unidades_medida,id'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'activo' => ['required', 'boolean'],
            'controla_stock' => ['required', 'boolean'],
        ], [
            'categoria_id.required' => 'Selecciona una categoría.',
            'unidad_medida_id.required' => 'Selecciona una unidad de medida.',
            'nombre.required' => 'Escribe el nombre del insumo.',
        ]);
    }
}

