<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));

        $tipo = $request->input('tipo', '');
        $tipo = in_array($tipo, ['producto', 'insumo'], true) ? $tipo : '';

        $estado = $request->input('estado', '');
        $estado = in_array($estado, ['activo', 'inactivo'], true) ? $estado : '';

        $categorias = Categoria::query()
            ->withCount(['productos', 'insumos'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('descripcion', 'like', "%{$buscar}%");
                });
            })
            ->when($tipo !== '', function ($query) use ($tipo) {
                $query->where('tipo', $tipo);
            })
            ->when($estado !== '', function ($query) use ($estado) {
                $query->where('activo', $estado === 'activo');
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('categorias.index', compact(
            'categorias',
            'buscar',
            'tipo',
            'estado'
        ));
    }

    public function create()
    {
        $categoria = new Categoria();

        return view('categorias.create', compact('categoria'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->where(fn ($query) => $query->where(
                        'tipo',
                        $request->input('tipo')
                    )),
            ],
            'tipo' => [
                'required',
                Rule::in(['producto', 'insumo']),
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre para este tipo.',
            'tipo.required' => 'Selecciona el tipo de categoría.',
            'tipo.in' => 'El tipo de categoría seleccionado no es válido.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
        ]);

        $datos['descripcion'] = $datos['descripcion'] ?: null;
        $datos['activo'] = true;

        Categoria::create($datos);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function show(Categoria $categoria)
    {
        $categoria->loadCount(['productos', 'insumos']);

        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        $categoria->loadCount(['productos', 'insumos']);

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->where(fn ($query) => $query->where(
                        'tipo',
                        $request->input('tipo')
                    ))
                    ->ignore($categoria->id),
            ],
            'tipo' => [
                'required',
                Rule::in(['producto', 'insumo']),
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre para este tipo.',
            'tipo.required' => 'Selecciona el tipo de categoría.',
            'tipo.in' => 'El tipo de categoría seleccionado no es válido.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
        ]);

        // Proteger la clasificación de registros relacionados.
        if ($datos['tipo'] !== $categoria->tipo) {
            if (
                $categoria->productos()->exists() ||
                $categoria->insumos()->exists()
            ) {
                return redirect()
                    ->route('categorias.edit', $categoria)
                    ->withInput()
                    ->with(
                        'error',
                        'No se puede cambiar el tipo porque esta categoría tiene productos o insumos relacionados.'
                    );
            }
        }

        $datos['descripcion'] = $datos['descripcion'] ?: null;

        $categoria->update($datos);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function cambiarEstado(Categoria $categoria)
    {
        $categoria->update([
            'activo' => !$categoria->activo,
        ]);

        $mensaje = $categoria->activo
            ? 'Categoría activada correctamente.'
            : 'Categoría desactivada correctamente.';

        return redirect()
            ->route('categorias.index')
            ->with('success', $mensaje);
    }

    public function destroy(Categoria $categoria)
    {
        if (
            $categoria->productos()->exists() ||
            $categoria->insumos()->exists()
        ) {
            return redirect()
                ->route('categorias.index')
                ->with(
                    'error',
                    'No se puede eliminar esta categoría porque tiene productos o insumos relacionados. Puedes desactivarla para conservar su historial.'
                );
        }

        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
