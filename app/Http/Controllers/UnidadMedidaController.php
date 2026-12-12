<?php

namespace App\Http\Controllers;

use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UnidadMedidaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $unidades = UnidadMedida::with('unidadBase')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {

                    $q->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('abreviatura', 'like', "%{$buscar}%")
                        ->orWhere('tipo', 'like', "%{$buscar}%")
                        ->orWhereHas('unidadBase', function ($base) use ($buscar) {
                            $base->where('nombre', 'like', "%{$buscar}%")
                                ->orWhere('abreviatura', 'like', "%{$buscar}%");
                        });
                });
            })
            ->orderBy('tipo')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('unidades-medida.index', compact(
            'unidades',
            'buscar'
        ));
    }

    public function create()
    {
        $unidadesBase = UnidadMedida::whereNull('unidad_base_id')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('unidades-medida.create', compact('unidadesBase'));
    }

    public function store(Request $request)
    {
        $datos = $this->validarUnidad($request);

        UnidadMedida::create($datos);

        return redirect()->route('unidades-medida.index')
            ->with('success', 'Unidad de medida registrada correctamente.');
    }

    public function show(UnidadMedida $unidades_medida)
    {
        $unidad = $unidades_medida->load('unidadBase');

        return view('unidades-medida.show', compact('unidad'));
    }  
      
    public function edit(UnidadMedida $unidades_medida)
    {
        $unidad = $unidades_medida;

        $unidadesBase = UnidadMedida::whereNull('unidad_base_id')
            ->where('activo', true)
            ->where('id', '!=', $unidad->id)
            ->orderBy('nombre')
            ->get();

        return view('unidades-medida.edit', compact('unidad', 'unidadesBase'));
    }

    public function update(Request $request, UnidadMedida $unidades_medida)
    {
        $unidad = $unidades_medida;
        $datos = $this->validarUnidad($request, $unidad);

        if ($unidad->derivadas()->exists()) {
            $datos['tipo'] = $unidad->tipo;
            $datos['unidad_base_id'] = null;
            $datos['factor_conversion'] = 1;
        }

        $unidad->update($datos);

        return redirect()->route('unidades-medida.index')
            ->with('success', 'Unidad de medida actualizada correctamente.');
    }

    public function destroy(UnidadMedida $unidades_medida)
    {
        $unidad = $unidades_medida;

        if ($unidad->derivadas()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: existen unidades que dependen de esta unidad base.'
            );
        }

        $unidad->delete();

        return redirect()->route('unidades-medida.index')
            ->with('success', 'Unidad de medida eliminada correctamente.');
    }

    private function validarUnidad(Request $request, ?UnidadMedida $unidad = null): array
    {
        $datos = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('unidades_medida', 'nombre')->ignore($unidad?->id),
            ],
            'abreviatura' => [
                'required', 'string', 'max:15',
                Rule::unique('unidades_medida', 'abreviatura')->ignore($unidad?->id),
            ],
            'tipo' => ['required', Rule::in(['peso', 'volumen', 'longitud', 'unidad'])],
            'factor_conversion' => ['required', 'numeric', 'gt:0'],
            'unidad_base_id' => ['nullable', 'exists:unidades_medida,id'],
            'activo' => ['required', 'boolean'],
        ], [
            'nombre.required' => 'Ingresa el nombre de la unidad.',
            'nombre.unique' => 'Ya existe una unidad con ese nombre.',
            'abreviatura.required' => 'Ingresa la abreviatura.',
            'abreviatura.unique' => 'Esta abreviatura ya está registrada.',
            'tipo.required' => 'Selecciona el tipo de unidad.',
            'factor_conversion.required' => 'Ingresa el factor de conversión.',
            'factor_conversion.gt' => 'El factor debe ser mayor que cero.',
            'unidad_base_id.exists' => 'La unidad base seleccionada no es válida.',
        ]);

        if ($unidad && ($datos['unidad_base_id'] ?? null) == $unidad->id) {
            throw ValidationException::withMessages([
                'unidad_base_id' => 'Una unidad no puede ser su propia unidad base.',
            ]);
        }

        if (!empty($datos['unidad_base_id'])) {
            $base = UnidadMedida::findOrFail($datos['unidad_base_id']);

            if ($base->tipo !== $datos['tipo'] || $base->unidad_base_id !== null) {
                throw ValidationException::withMessages([
                    'unidad_base_id' => 'Selecciona una unidad base del mismo tipo.',
                ]);
            }
        } else {
            $datos['factor_conversion'] = 1;
        }

        return $datos;
    }
}

