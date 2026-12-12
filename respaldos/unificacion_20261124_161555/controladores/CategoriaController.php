<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::query()
            ->when($request->filled('buscar'), fn($q) => $q->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->when($request->filled('tipo'), fn($q) => $q->where('tipo', $request->tipo))
            ->withCount(['productos', 'insumos'])
            ->orderBy('tipo')->orderBy('nombre')->paginate(12)->withQueryString();

        return view('categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('categorias')->where(fn($q) => $q->where('tipo', $request->tipo)),
            ],
            'tipo' => ['required', Rule::in(['producto', 'insumo'])],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ], [
            'nombre.required' => 'Escribe el nombre de la categoría.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre para este tipo.',
            'tipo.required' => 'Selecciona el tipo de categoría.',
        ]);

        $data['activo'] = true;
        $categoria = Categoria::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $categoria->id,
                'nombre' => $categoria->nombre,
                'tipo' => $categoria->tipo,
            ], 201);
        }

        return redirect()->route('categorias.index')->with('success', 'Categoría registrada correctamente.');
    }

    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('categorias')->where(fn($q) => $q->where('tipo', $categoria->tipo))->ignore($categoria->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'activo' => ['required', 'boolean'],
        ]);
        $categoria->update($data);

        return back()->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists() || $categoria->insumos()->exists()) {
            return back()->with('error', 'No se puede eliminar porque la categoría está siendo utilizada. Puedes desactivarla.');
        }

        $categoria->delete();
        return back()->with('success', 'Categoría eliminada correctamente.');
    }
}
